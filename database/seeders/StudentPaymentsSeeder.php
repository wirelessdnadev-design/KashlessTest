<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceSale;
use App\Models\ServiceSaleItem;
use App\Models\StudentInscription;
use App\Models\StudentMonthly;
use App\Models\StudentReinscription;
use App\Models\TournamentRegistration;
use App\Models\TeamFine;
use App\Models\Kid;
use App\Models\Group;
use App\Models\BusinessUnit;
use App\Models\User;
use App\Models\Teams;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Carbon\Carbon;
use App\Models\Device;
use App\Models\PlayingField;

class StudentPaymentsSeeder extends Seeder
{
    protected $saleNumber = 3000;

    public function run(): void
    {
        $businessUnits = BusinessUnit::with('complex')->where('is_active', true,'CIX Hipodromo')->get();
        $users = User::all();
        $kids = Kid::where('type', 'ALUMNO')->with('customer')->get();
        $groups = Group::where('is_active', true)->get();
        $teams = Teams::where('is_active', true)->get();
        $tournaments = Tournament::where('status', 'ACTIVO')->get();

        if ($businessUnits->isEmpty() || $users->isEmpty()) {
            $this->command->error('Faltan BusinessUnits o Users');
            return;
        }

        if ($kids->isEmpty()) {
            $this->command->error('No hay Kids. Ejecuta primero: php artisan db:seed --class=KidsAndCustomersSeeder');
            return;
        }

        $inscriptionService = system_config('generate_records.inscription_service');
        $monthlyService = system_config('generate_records.monthly_service');
        $reinscriptionService = system_config('generate_records.reinscription_service');
        $tournamentService = system_config('generate_records.inscription_tournament_service_school');
        $fineService = system_config('generate_records.team_fine_service_school');

        if (!$inscriptionService || !$monthlyService) {
            $this->command->error('Faltan servicios configurados en system_config');
            $this->command->info('Necesitas:');
            $this->command->info('- generate_records.inscription_service');
            $this->command->info('- generate_records.monthly_service');
            return;
        }

        $this->command->info('Generando pagos de alumnos...');

        $totalCreated = 0;

        $this->command->info('Creando inscripciones...');
        foreach ($kids->random(min(30, $kids->count())) as $kid) {
            $businessUnit = $businessUnits->random();
            $seller = $users->random();
            $taxRate = $this->normalizeTaxRate((float) ($businessUnit->complex->tax ?? 0));
            $occurredAt = $this->randomDate();
            $status = rand(1, 10) <= 8 ? 'PAGADO' : 'PENDIENTE';

            if ($status === 'PAGADO') {
                $sale = $this->createSaleWithItems(
                    service: $inscriptionService,
                    businessUnit: $businessUnit,
                    seller: $seller,
                    occurredAt: $occurredAt,
                    taxRate: $taxRate
                );

                StudentInscription::create([
                    'kid_id' => $kid->id,
                    'enrolled_at' => $occurredAt,
                    'amount' => (float) $inscriptionService->price,
                    'status' => $status,
                    'service_sale_id' => $sale->id,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $totalCreated++;
            }
        }

        $this->command->info('Creando mensualidades...');
        $periods = ['2024-09', '2024-10', '2024-11', '2024-12', '2025-01'];

        foreach ($kids->random(min(20, $kids->count())) as $kid) {
            foreach ($periods as $period) {
                $businessUnit = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate((float) ($businessUnit->complex->tax ?? 0));
                $occurredAt = Carbon::parse($period . '-05');
                $status = rand(1, 10) <= 7 ? 'PAGADO' : 'PENDIENTE';

                if ($status === 'PAGADO') {
                    $sale = $this->createSaleWithItems(
                        service: $monthlyService,
                        businessUnit: $businessUnit,
                        seller: $seller,
                        occurredAt: $occurredAt,
                        taxRate: $taxRate
                    );

                    StudentMonthly::create([
                        'kid_id' => $kid->id,
                        'group_id' => $groups->isNotEmpty() ? $groups->random()->id : null,
                        'amount' => (float) $monthlyService->price,
                        'period' => $period,
                        'status' => $status,
                        'expires_at' => Carbon::parse($period . '-10'),
                        'paid_at' => $occurredAt,
                        'service_sale_id' => $sale->id,
                        'created_by' => $seller->id,
                        'updated_by' => $seller->id,
                        'created_at' => $occurredAt,
                        'updated_at' => $occurredAt,
                    ]);

                    $totalCreated++;
                }
            }
        }

        if ($reinscriptionService) {
            $this->command->info('Creando reinscripciones...');
            foreach ($kids->random(min(15, $kids->count())) as $kid) {
                $businessUnit = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate((float) ($businessUnit->complex->tax ?? 0));
                $occurredAt = $this->randomDate();
                $status = rand(1, 10) <= 6 ? 'PAGADO' : 'PENDIENTE';

                if ($status === 'PAGADO') {
                    $sale = $this->createSaleWithItems(
                        service: $reinscriptionService,
                        businessUnit: $businessUnit,
                        seller: $seller,
                        occurredAt: $occurredAt,
                        taxRate: $taxRate
                    );

                    StudentReinscription::create([
                        'kid_id' => $kid->id,
                        'amount' => (float) $reinscriptionService->price,
                        'year' => 2025,
                        'status' => $status,
                        'expires_at' => now()->addYear(),
                        'paid_at' => $occurredAt,
                        'service_sale_id' => $sale->id,
                        'created_by' => $seller->id,
                        'updated_by' => $seller->id,
                        'created_at' => $occurredAt,
                        'updated_at' => $occurredAt,
                    ]);

                    $totalCreated++;
                }
            }
        }

        if ($tournamentService && $teams->isNotEmpty() && $tournaments->isNotEmpty()) {
            $this->command->info('Creando inscripciones a torneos...');

            $created = 0;
            $attempts = 0;
            $maxAttempts = 50;

            while ($created < 15 && $attempts < $maxAttempts) {
                $attempts++;

                $tournament = $tournaments->random();
                $team = $teams->random();

                $exists = TournamentRegistration::where('tournament_id', $tournament->id)
                    ->where('team_id', $team->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $businessUnit = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate((float) ($businessUnit->complex->tax ?? 0));
                $occurredAt = $this->randomDate();

                $sale = $this->createSaleWithItems(
                    service: $tournamentService,
                    businessUnit: $businessUnit,
                    seller: $seller,
                    occurredAt: $occurredAt,
                    taxRate: $taxRate
                );

                TournamentRegistration::create([
                    'tournament_id' => $tournament->id,
                    'team_id' => $team->id,
                    'registration_date' => $occurredAt,
                    'service_sale_id' => $sale->id,
                    'fixed_weekday' => rand(1, 7),
                    'fixed_time' => now()->setTime(rand(10, 20), 0),
                    'had_rest' => false,
                    'group_id' => null,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);

                $created++;
                $totalCreated++;
            }

            $this->command->info("{$created} inscripciones a torneos creadas");
        }

        if ($fineService && $teams->isNotEmpty()) {
            $this->command->info('Creando multas...');

            $matches = TournamentMatch::limit(10)->get();

            if ($matches->isEmpty() && $tournaments->isNotEmpty()) {
                $this->command->warn('⚠No hay partidos, creando algunos...');

                $playingField = PlayingField::first();

                foreach ($tournaments->take(2) as $tournament) {
                    for ($j = 0; $j < 5; $j++) {
                        $homeTeam = $teams->random();
                        $awayTeam = $teams->where('id', '!=', $homeTeam->id)->random();

                        TournamentMatch::create([
                            'tournament_id' => $tournament->id,
                            'home_team_id' => $homeTeam->id,
                            'away_team_id' => $awayTeam->id,
                            'home_group_id' => null,
                            'away_group_id' => null,
                            'playing_field_id' => $playingField?->id,
                            'matchday' => $j + 1,
                            'group' => 'A',
                            'phase' => 'FASE_GRUPOS',
                            'match_date' => now()->addDays($j),
                            'start_time' => '18:00:00',
                            'end_time' => '19:30:00',
                            'scheduled_at' => now()->addDays($j)->setTime(18, 0),
                            'home_score' => null,
                            'away_score' => null,
                            'status' => 'PROGRAMADO',
                            'created_by' => $users->first()->id,
                            'updated_by' => $users->first()->id,
                        ]);
                    }
                }
                $matches = TournamentMatch::limit(10)->get();
            }

            if ($matches->isNotEmpty()) {
                for ($i = 0; $i < min(10, $teams->count()); $i++) {
                    $businessUnit = $businessUnits->random();
                    $seller = $users->random();
                    $taxRate = $this->normalizeTaxRate((float) ($businessUnit->complex->tax ?? 0));
                    $occurredAt = $this->randomDate();
                    $status = rand(1, 10) <= 5 ? 'PAGADO' : 'PENDIENTE';

                    if ($status === 'PAGADO') {
                        $sale = $this->createSaleWithItems(
                            service: $fineService,
                            businessUnit: $businessUnit,
                            seller: $seller,
                            occurredAt: $occurredAt,
                            taxRate: $taxRate
                        );

                        TeamFine::create([
                            'tournament_match_id' => $matches->random()->id,
                            'team_id' => $teams->random()->id,
                            'amount' => (float) $fineService->price,
                            'status' => $status,
                            'service_sale_id' => $sale->id,
                            'created_by' => $seller->id,
                            'updated_by' => $seller->id,
                            'created_at' => $occurredAt,
                            'updated_at' => $occurredAt,
                        ]);

                        $totalCreated++;
                    }
                }
            }
        }

        $this->command->info("\nSeeder completado: {$totalCreated} registros creados");
        $this->showStatistics();
    }

    protected function createSaleWithItems($service, $businessUnit, $seller, $occurredAt, float $taxRate): ServiceSale
    {
        $priceWithTax = (float) $service->price;
        $unitPrice = $taxRate > 0 ? round($priceWithTax / (1 + $taxRate), 2) : $priceWithTax;
        $tax = round($priceWithTax - $unitPrice, 2);

        $code = 'SRV-' . strtoupper(uniqid());
        $devices = Device::all();
        $device = $devices->isNotEmpty() ? $devices->random() : null;

        $sale = ServiceSale::create([
            'code' => $code,
            'number_sale' => $this->saleNumber,
            'business_unit_id' => $businessUnit->id,
            'seller_id' => $seller->id,
            'device_id' => $device?->id,
            'quantity_sold' => 1,
            'price' => $unitPrice,
            'subtotal' => $unitPrice,
            'tax' => $tax,
            'total' => $priceWithTax,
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

        ServiceSaleItem::create([
            'sale_id' => $sale->id,
            'service_id' => $service->id,
            'quantity' => 1,
            'unit_price' => $unitPrice,
            'line_subtotal' => $unitPrice,
            'line_tax' => $tax,
            'line_total' => $priceWithTax,
            'created_at' => $occurredAt,
            'updated_at' => $occurredAt,
        ]);

        $this->saleNumber++;

        return $sale;
    }

    protected function normalizeTaxRate(float $taxRate): float
    {
        if ($taxRate > 1) $taxRate = $taxRate / 100;
        return max(0, min($taxRate, 1));
    }

    protected function randomDate(): Carbon
    {
        return Carbon::now()->subDays(rand(1, 120))->setTime(rand(8, 20), rand(0, 59), 0);
    }

    protected function showStatistics(): void
    {
        $this->command->info("\nEstadísticas:");

        $inscriptions = StudentInscription::count();
        $inscriptionsPaid = StudentInscription::where('status', 'PAGADO')->count();

        $monthlies = StudentMonthly::count();
        $monthliesPaid = StudentMonthly::where('status', 'PAGADO')->count();

        $reinscriptions = StudentReinscription::count();
        $reinscriptionsPaid = StudentReinscription::where('status', 'PAGADO')->count();

        $tournaments = TournamentRegistration::whereNotNull('service_sale_id')->count();

        $fines = TeamFine::count();
        $finesPaid = TeamFine::where('status', 'PAGADO')->count();

        $this->command->table(
            ['Tipo', 'Total', 'Pagados', 'Pendientes'],
            [
                ['Inscripciones', $inscriptions, $inscriptionsPaid, $inscriptions - $inscriptionsPaid],
                ['Mensualidades', $monthlies, $monthliesPaid, $monthlies - $monthliesPaid],
                ['Reinscripciones', $reinscriptions, $reinscriptionsPaid, $reinscriptions - $reinscriptionsPaid],
                ['Torneos', $tournaments, $tournaments, 0],
                ['Multas', $fines, $finesPaid, $fines - $finesPaid],
            ]
        );
    }
}

