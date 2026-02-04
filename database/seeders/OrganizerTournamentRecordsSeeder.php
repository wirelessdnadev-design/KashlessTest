<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Device;
use App\Models\User;
use App\Models\BusinessUnit;
use App\Models\Teams;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\TournamentMatch;
use App\Models\TeamFine;
use App\Models\TeamMatchRefereeFee;
use App\Models\FieldRental;
use App\Models\ServiceSale;
use App\Models\ServiceSaleItem;
use App\Models\PlayingField;
use App\Models\TeamPlayer;
use App\Models\Credential;
use App\Models\Kid;
use App\Models\Customer;

/**
 * Seeder para generar registros relacionados con la organizadora de torneos
 * @package Database\Seeders
 * @author Ian Labrada
 * @version 1.1.0
 * @date 2026-01-28
 */
class OrganizerTournamentRecordsSeeder extends Seeder
{
    protected int $saleNumber = 9000;

    public function run(): void
    {
        $businessUnits = BusinessUnit::with('complex')->where('is_active', true)->get();
        $users = User::all();
        $teams = Teams::where('is_active', true)->get();
        $devices = Device::all();
        $kids = Kid::where('type', 'JUGADOR')->get();
        $customers = Customer::all();

        if ($businessUnits->isEmpty() || $users->isEmpty() || $teams->isEmpty()) {
            $this->command->warn('Faltan BusinessUnits, Users o Teams para generar registros.');
            return;
        }

        $svcFine = system_config('generate_records.team_fine_service_organizer_tournament');
        $svcCredentialFut = system_config('generate_records.credential_service_organizer_tournament');
        $svcTorneoExt = system_config('generate_records.tournament_externo_service_organizer_tournament');
        $svcInsTorneo = system_config('generate_records.inscription_tournament_service_organizer');
        $svcCredentialCix = system_config('generate_records.credential_service');

        $svcRental60 = system_config('generate_records.field_rentals_one_hour_service_organizer_tournament');

        $svcHorario = system_config('generate_records.schedule_service_organizer_tournament');
        $svcParking = system_config('generate_records.parking_service_organizer_tournament');

        $svcReferee = system_config('referee_fee.fut7_service');

        $businessUnitCix  = BusinessUnit::where('name', 'CIX Hipodromo')->first();
        $businessUnitFut7 = BusinessUnit::where('name', 'FUT 7 Hipodromo')->first();

        if (!$svcInsTorneo) {
            $this->command->error('Falta configuración: generate_records.inscription_tournament_service_organizer');
            return;
        }

        if (!$businessUnitCix || !$businessUnitFut7) {
            $this->command->error('Faltan configuraciones: business_unit_cix o business_unit_fut7');
            return;
        }

        $this->command->info('Generando registros ORGANIZADORA DE TORNEOS...');

        $this->command->info('Creando equipos FUT7 y CIX...');

        $newTeamsFut7 = collect();
        $newTeamsCix = collect();

        for ($i = 1; $i <= 10; $i++) {
            $user = $users->random();
            $representative = $customers->random();

            $team = Teams::create([
                'name' => "Equipo FUT7 #{$i}",
                'representative_id' => $representative->id,
                'sub_representative_id' => $customers->where('id', '!=', $representative->id)->random()->id ?? null,
                'business_unit_id' => $businessUnitFut7->id,
                'is_active' => true,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (method_exists($team, 'categories'))
                $team->categories()->attach(1);

            $newTeamsFut7->push($team);
        }

        for ($i = 1; $i <= 10; $i++) {
            $user = $users->random();
            $representative = $customers->random();

            $team = Teams::create([
                'name' => "Equipo CIX #{$i}",
                'representative_id' => $representative->id,
                'sub_representative_id' => $customers->where('id', '!=', $representative->id)->random()->id ?? null,
                'business_unit_id' => $businessUnitCix->id,
                'is_active' => true,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (method_exists($team, 'categories'))
                $team->categories()->attach(2);

            $newTeamsCix->push($team);
        }
        $allTeams = $teams->concat($newTeamsFut7)->concat($newTeamsCix);

        $this->command->info("Equipos FUT7 creados: {$newTeamsFut7->count()}");
        $this->command->info("Equipos CIX creados: {$newTeamsCix->count()}");

        $tournaments = collect();
        $tournamentsToCreate = 50;

        for ($i = 1; $i <= $tournamentsToCreate; $i++) {
            $bu = $businessUnits->random();
            $user = $users->random();
            $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
            $occurredAt = $this->randomDate();

            $type = rand(1, 100) <= 50 ? 'INTERNO' : 'EXTERNO';

            $tournamentSaleId = null;

            if ($type === 'EXTERNO' && $svcTorneoExt) {
                $sale = $this->createSaleWithItems(
                    items: [
                        ['service' => $svcTorneoExt, 'qty' => 1],
                    ],
                    businessUnit: $bu,
                    seller: $user,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );
                $tournamentSaleId = $sale->id;
            }

            $tournament = Tournament::create([
                'name' => "Torneo {$type} {$i}",
                'customer_id' => null,
                'category_id' => null,
                'business_unit_id' => $bu->id,
                'service_sale_id' => $tournamentSaleId,
                'type' => $type,
                'start_date' => now()->subWeeks(rand(1, 10))->toDateString(),
                'end_date' => now()->addWeeks(rand(2, 10))->toDateString(),
                'status' => 'ACTIVO',
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);

            $tournaments->push($tournament);
        }

        $playingFieldId = null;
        if (class_exists(PlayingField::class)) {
            $playingFieldId = PlayingField::query()->value('id');
        }

        $matches = collect();
        foreach ($tournaments as $tournament) {
            for ($m = 1; $m <= 8; $m++) {
                $home = $allTeams->random();
                $away = $allTeams->where('id', '!=', $home->id)->random();

                $matchDate = now()->subDays(rand(1, 40))->toDateString();
                $start = Carbon::parse($matchDate)->setTime(rand(16, 20), 0);
                $end = (clone $start)->addMinutes(60);

                $match = TournamentMatch::create([
                    'tournament_id' => $tournament->id,
                    'home_team_id' => $home->id,
                    'away_team_id' => $away->id,
                    'home_group_id' => null,
                    'away_group_id' => null,
                    'playing_field_id' => $playingFieldId,
                    'matchday' => $m,
                    'group' => 'A',
                    'phase' => 'FASE_GRUPOS',
                    'match_date' => $matchDate,
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $end->format('H:i:s'),
                    'scheduled_at' => $start,
                    'home_score' => null,
                    'away_score' => null,
                    'home_penalties' => null,
                    'away_penalties' => null,
                    'status' => 'ACTIVO',
                    'created_by' => $users->random()->id,
                    'updated_by' => $users->random()->id,
                    'created_at' => $start->copy()->subDays(2),
                    'updated_at' => $start->copy()->subDays(1),
                ]);

                $matches->push($match);
            }
        }

        $registrationsCreated = 0;
        $weekdays = [1, 2, 3, 4, 5, 6, 7];

        $targetRegs = min(50, $allTeams->count() * 10);
        $attempts = 0;

        while ($registrationsCreated < $targetRegs && $attempts < $targetRegs * 500) {
            $attempts++;

            $tournament = $tournaments->random();
            $team = $allTeams->random();

            $exists = TournamentRegistration::where('tournament_id', $tournament->id)
                ->where('team_id', $team->id)
                ->exists();
            if ($exists) continue;

            $bu = $businessUnits->random();
            $seller = $users->random();
            $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
            $occurredAt = $this->randomDate();

            $weekday = $weekdays[array_rand($weekdays)];
            $fixedTime = now()->setTime(rand(17, 21), 0);

            $saleId = null;

            if ($tournament->type === 'INTERNO') {
                $items = [
                    ['service' => $svcInsTorneo, 'qty' => 1],
                ];

                if ($svcHorario && rand(1, 100) <= 55) {
                    $items[] = ['service' => $svcHorario, 'qty' => 1];
                }

                if ($svcCredentialFut && rand(1, 100) <= 25) {
                    $items[] = ['service' => $svcCredentialFut, 'qty' => 1];
                }

                $sale = $this->createSaleWithItems(
                    items: $items,
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                $saleId = $sale->id;
            }

            TournamentRegistration::create([
                'tournament_id' => $tournament->id,
                'team_id' => $team->id,
                'registration_date' => $occurredAt,
                'service_sale_id' => $saleId,
                'fixed_weekday' => $weekday,
                'fixed_time' => $fixedTime,
                'had_rest' => false,
                'group_id' => null,
                'created_by' => $seller->id,
                'updated_by' => $seller->id,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);

            $registrationsCreated++;
        }

        $this->command->info('Creando jugadores en equipos...');
        $teamPlayersCreated = 0;

        // Asignar jugadores a equipos FUT7 (usar Customer)
        foreach ($newTeamsFut7 as $team) {
            $playersToAdd = rand(8, 15); // Entre 8 y 15 jugadores por equipo
            $availableCustomers = $customers->shuffle();

            for ($j = 0; $j < min($playersToAdd, $availableCustomers->count()); $j++) {
                $customer = $availableCustomers[$j];

                // Verificar que el jugador no esté ya en el equipo
                $exists = TeamPlayer::where('team_id', $team->id)
                    ->where('player_fut_id', $customer->id)
                    ->exists();

                if ($exists) continue;

                TeamPlayer::create([
                    'team_id' => $team->id,
                    'player_cix_id' => null,
                    'player_fut_id' => $customer->id,
                    'created_by' => $users->random()->id,
                    'updated_by' => $users->random()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $teamPlayersCreated++;
            }
        }

        foreach ($newTeamsCix as $team) {
            $playersToAdd = rand(8, 15);
            $availableKids = $kids->shuffle();

            for ($j = 0; $j < min($playersToAdd, $availableKids->count()); $j++) {
                $kid = $availableKids[$j];

                // Verificar que el jugador no esté ya en el equipo
                $exists = TeamPlayer::where('team_id', $team->id)
                    ->where('player_cix_id', $kid->id)
                    ->exists();

                if ($exists) continue;

                TeamPlayer::create([
                    'team_id' => $team->id,
                    'player_cix_id' => $kid->id,
                    'player_fut_id' => null,
                    'created_by' => $users->random()->id,
                    'updated_by' => $users->random()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $teamPlayersCreated++;
            }
        }

        $this->command->info("Jugadores asignados a equipos: {$teamPlayersCreated}");

        $this->command->info('Creando credenciales...');
        $credentialsCreated = 0;
        $credentials2025 = 0;
        $credentials2026 = 0;

        $currentYear = now()->year;
        $lastYear = $currentYear - 1;
        $lastMonth = now()->subMonth();
        $currentMonth = now();

        $credentialsGenerated = collect();

        if ($svcCredentialFut) {
            foreach ($customers->random(min(100, $customers->count())) as $customer) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);

                $isLastYear = rand(0, 1);

                if ($isLastYear) {
                    $year = $lastYear;
                    $occurredAt = $lastMonth->copy()->setDay(rand(1, 28))->setTime(rand(8, 20), 0);
                    $expiresAt = Carbon::create($lastYear, 12, 31, 23, 59, 59);
                } else {
                    $year = $currentYear;
                    $occurredAt = $currentMonth->copy()->setDay(rand(1, min(28, now()->day)))->setTime(rand(8, 20), 0);
                    $expiresAt = Carbon::create($currentYear, 12, 31, 23, 59, 59);
                }

                $key = "customer_{$customer->id}_{$year}";
                if ($credentialsGenerated->has($key)) continue;

                $exists = Credential::where('customer_id', $customer->id)
                    ->where('year', $year)
                    ->exists();

                if ($exists) continue;

                $sale = $this->createSaleWithItems(
                    items: [
                        ['service' => $svcCredentialFut, 'qty' => 1],
                    ],
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                Credential::create([
                    'kid_id' => null,
                    'customer_id' => $customer->id,
                    'amount' => (float)$svcCredentialFut->price,
                    'year' => $year,
                    'status' => 'PAGADO',
                    'expires_at' => $expiresAt,
                    'paid_at' => $occurredAt,
                    'service_sale_id' => $sale->id,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $credentialsGenerated->put($key, true);
                $credentialsCreated++;

                if ($year == $lastYear) {
                    $credentials2025++;
                } else {
                    $credentials2026++;
                }
            }
        }

        if ($svcCredentialCix) {
            foreach ($kids->random(min(100, $kids->count())) as $kid) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
                $isLastYear = rand(0, 1);

                if ($isLastYear) {
                    $year = $lastYear;
                    $occurredAt = $lastMonth->copy()->setDay(rand(1, 28))->setTime(rand(8, 20), 0);
                    $expiresAt = Carbon::create($lastYear, 12, 31, 23, 59, 59);
                } else {
                    $year = $currentYear;
                    $occurredAt = $currentMonth->copy()->setDay(rand(1, min(28, now()->day)))->setTime(rand(8, 20), 0);
                    $expiresAt = Carbon::create($currentYear, 12, 31, 23, 59, 59);
                }

                $key = "kid_{$kid->id}_{$year}";
                if ($credentialsGenerated->has($key)) continue;

                $exists = Credential::where('kid_id', $kid->id)
                    ->where('year', $year)
                    ->exists();

                if ($exists) continue;

                $sale = $this->createSaleWithItems(
                    items: [
                        ['service' => $svcCredentialCix, 'qty' => 1],
                    ],
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                Credential::create([
                    'kid_id' => $kid->id,
                    'customer_id' => null,
                    'amount' => (float)$svcCredentialCix->price,
                    'year' => $year,
                    'status' => 'PAGADO',
                    'expires_at' => $expiresAt,
                    'paid_at' => $occurredAt,
                    'service_sale_id' => $sale->id,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $credentialsGenerated->put($key, true);
                $credentialsCreated++;

                if ($year == $lastYear) {
                    $credentials2025++;
                } else {
                    $credentials2026++;
                }
            }
        }

        $this->command->info("Credenciales creadas: {$credentialsCreated} (2025: {$credentials2025} expiradas, 2026: {$credentials2026} vigentes)");

        $finesCreated = 0;
        if ($svcFine && $matches->isNotEmpty()) {
            for ($i = 0; $i < 100; $i++) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $match = $matches->random();
                $teamId = rand(0, 1) ? $match->home_team_id : $match->away_team_id;

                $sale = $this->createSaleWithItems(
                    items: [
                        ['service' => $svcFine, 'qty' => 1]
                    ],
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                TeamFine::create([
                    'tournament_match_id' => $match->id,
                    'team_id' => $teamId,
                    'amount' => (float)$svcFine->price,
                    'status' => 'PAGADO',
                    'service_sale_id' => $sale->id,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $finesCreated++;
            }
        }

        $refCreated = 0;
        if ($svcReferee && $matches->isNotEmpty()) {
            for ($i = 0; $i < 100; $i++) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $match = $matches->random();
                $teamId = rand(0, 1) ? $match->home_team_id : $match->away_team_id;

                $sale = $this->createSaleWithItems(
                    items: [
                        ['service' => $svcReferee, 'qty' => 1]
                    ],
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                TeamMatchRefereeFee::create([
                    'tournament_match_id' => $match->id,
                    'team_id' => $teamId,
                    'amount' => (float)$svcReferee->price,
                    'status' => 'PAGADO',
                    'service_sale_id' => $sale->id,
                    'service_id' => $svcReferee->id,
                    'paid_at' => $occurredAt,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $refCreated++;
            }
        }

        $rentalsCreated = 0;
        if ($svcRental60 && $allTeams->isNotEmpty()) {
            for ($i = 0; $i < 100; $i++) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $team = $allTeams->random();
                $customerId = $team->representative_id;
                if (!$customerId) continue;

                $serviceRental = $svcRental60;
                if (!$serviceRental) continue;

                $items = [
                    ['service' => $serviceRental, 'qty' => 1],
                ];

                if ($svcHorario && rand(1, 100) <= 50) {
                    $items[] = ['service' => $svcHorario, 'qty' => 1];
                }

                $sale = $this->createSaleWithItems(
                    items: $items,
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                $date = $occurredAt->toDateString();
                $start = $occurredAt->copy()->setTime(rand(8, 20), 0);
                $mins = 60;
                $end = $start->copy()->addMinutes($mins);

                FieldRental::create([
                    'customer_id' => $customerId,
                    'playing_field_id' => $playingFieldId,
                    'date' => $date,
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $end->format('H:i:s'),
                    'service_sale_id' => $sale->id,
                    'status' => 'COMPLETADO',
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $rentalsCreated++;
            }
        }

        $parkingSalesCreated = 0;
        if ($svcParking) {
            for ($i = 0; $i < 30; $i++) {
                $bu = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($bu->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $this->createSaleWithItems(
                    items: [
                        ['service' => $svcParking, 'qty' => 1],
                    ],
                    businessUnit: $bu,
                    seller: $seller,
                    deviceId: $devices->isNotEmpty() ? $devices->random()->id : null,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                $parkingSalesCreated++;
            }
        }

        $this->command->info('==================== RESUMEN ====================');
        $this->command->info("Torneos creados: {$tournaments->count()}");
        $this->command->info("Partidos creados: {$matches->count()}");
        $this->command->info("Inscripciones creadas: {$registrationsCreated}");
        $this->command->info("Equipos FUT7 creados: {$newTeamsFut7->count()}");
        $this->command->info("Equipos CIX creados: {$newTeamsCix->count()}");
        $this->command->info("Jugadores asignados: {$teamPlayersCreated}");
        $this->command->info("Credenciales creadas: {$credentialsCreated}");
        $this->command->info("Multas creadas: {$finesCreated}");
        $this->command->info("Arbitrajes creados: {$refCreated}");
        $this->command->info("Rentas cancha creadas: {$rentalsCreated}");
        $this->command->info("Estacionamientos (sales) creados: {$parkingSalesCreated}");
        $this->command->info('=================================================');
        $this->command->info('Seeder OrganizerTournamentRecordsSeeder finalizado');
    }

    protected function createSaleWithItems(array $items, $businessUnit, $seller, ?string $deviceId, float $taxRate, Carbon $occurredAt): ServiceSale
    {
        $code = 'SRV-' . strtoupper(Str::random(10));

        $quantitySold = 0;
        $subtotalNet = 0.0;
        $taxTotal = 0.0;
        $grandTotal = 0.0;

        $sale = ServiceSale::create([
            'code' => $code,
            'number_sale' => $this->saleNumber++,
            'business_unit_id' => $businessUnit->id,
            'seller_id' => $seller->id,
            'device_id' => $deviceId,
            'quantity_sold' => 0,
            'price' => 0,
            'subtotal' => 0,
            'tax' => 0,
            'total' => 0,
            'tip' => 0,
            'discount_id' => null,
            'discount_type' => null,
            'discount_amount' => 0,
            'discount_percent' => 0,
            'tax_rate_snapshot' => $taxRate,
            'occurred_at' => $occurredAt,
            'created_at' => $occurredAt,
            'updated_at' => $occurredAt,
        ]);

        foreach ($items as $row) {
            $service = $row['service'] ?? null;
            $qty = (int)($row['qty'] ?? 1);

            if (!$service || $qty < 1) continue;

            $gross = round(((float)$service->price) * $qty, 2);
            $net = $taxRate > 0 ? round($gross / (1 + $taxRate), 2) : $gross;
            $tax = round($gross - $net, 2);

            $quantitySold += $qty;
            $subtotalNet += $net;
            $taxTotal += $tax;
            $grandTotal += $gross;

            ServiceSaleItem::create([
                'sale_id' => $sale->id,
                'service_id' => $service->id,
                'quantity' => $qty,
                'unit_price' => (float)$service->price,
                'line_subtotal' => $net,
                'line_tax' => $tax,
                'line_total' => $gross,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);
        }

        $sale->update([
            'quantity_sold' => $quantitySold,
            'price' => round($subtotalNet, 2),
            'subtotal' => round($subtotalNet, 2),
            'tax' => round($taxTotal, 2),
            'total' => round($grandTotal, 2),
        ]);

        return $sale;
    }

    protected function normalizeTaxRate($rate): float
    {
        $rate = (float)$rate;
        if ($rate > 1) $rate = $rate / 100;
        return max(0, min($rate, 1));
    }

    protected function randomDate(): Carbon
    {
        $start = now()->subMonth()->startOfMonth();
        $end = now()->endOfDay();

        $daysDiff = $start->diffInDays($end);
        $randomDays = rand(0, $daysDiff);

        return $start->copy()
            ->addDays($randomDays)
            ->setTime(rand(8, 20), [0, 15, 30, 45][array_rand([0, 15, 30, 45])]);
    }
}
