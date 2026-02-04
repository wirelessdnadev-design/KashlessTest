<?php

namespace Database\Seeders;

use App\Models\Device;
use Illuminate\Database\Seeder;
use App\Models\ServiceSale;
use App\Models\ServiceSaleItem;
use App\Models\Credential;
use App\Models\TeamMatchRefereeFee;
use App\Models\Kid;
use App\Models\BusinessUnit;
use App\Models\User;
use App\Models\Teams;
use App\Models\TournamentMatch;
use Carbon\Carbon;

class CredentialAndRefereeSeeder extends Seeder
{
    public function run(): void
    {
        $businessUnits = BusinessUnit::with('complex')->where('is_active', true)->get();
        $users   = User::all();
        $kids    = Kid::with('customer')->get();
        $teams   = Teams::where('is_active', true)->get();
        $matches = TournamentMatch::all();

        if ($businessUnits->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Faltan datos base.');
            return;
        }

        $credentialService = system_config('generate_records.credential_service');
        $refereeService    = system_config('generate_records.team_match_referee_fee_service_school');

        $this->command->info('Generando Credenciales y Arbitrajes...');

        if ($credentialService && $kids->isNotEmpty()) {
            foreach ($kids->random(min(30, $kids->count())) as $kid) {
                $businessUnit = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($businessUnit->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $sale = $this->createSale(
                    service: $credentialService,
                    businessUnit: $businessUnit,
                    seller: $seller,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                Credential::create([
                    'kid_id' => $kid->id,
                    'customer_id' => $kid->customer_id,
                    'amount' => $credentialService->price,
                    'year' => now()->year,
                    'status' => 'PAGADO',
                    'expires_at' => now()->addYear(),
                    'paid_at' => $occurredAt,
                    'service_sale_id' => $sale->id,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);
            }
        }

        if ($refereeService && $teams->isNotEmpty() && $matches->isNotEmpty()) {
            for ($i = 0; $i < 30; $i++) {
                $businessUnit = $businessUnits->random();
                $seller = $users->random();
                $taxRate = $this->normalizeTaxRate($businessUnit->complex->tax ?? 0);
                $occurredAt = $this->randomDate();

                $team = $teams->random();
                $match = $matches->random();

                $sale = $this->createSale(
                    service: $refereeService,
                    businessUnit: $businessUnit,
                    seller: $seller,
                    taxRate: $taxRate,
                    occurredAt: $occurredAt
                );

                TeamMatchRefereeFee::create([
                    'tournament_match_id' => $match->id,
                    'team_id' => $team->id,
                    'amount' => $refereeService->price,
                    'status' => 'PAGADO',
                    'service_sale_id' => $sale->id,
                    'service_id' => $refereeService->id,
                    'paid_at' => $occurredAt,
                    'created_by' => $seller->id,
                    'updated_by' => $seller->id,
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);
            }
        }

        $this->command->info('Seeder de Credenciales y Arbitrajes finalizado ✅');
    }

    protected function createSale($service, $businessUnit, $seller, float $taxRate, Carbon $occurredAt): ServiceSale
    {
        $gross = (float) $service->price;

        $net = $taxRate > 0 ? round($gross / (1 + $taxRate), 2) : $gross;
        $tax = round($gross - $net, 2);
        $devices = Device::all();
        $device = $devices->isNotEmpty() ? $devices->random() : null;

        $sale = ServiceSale::create([
            'code' => 'SRV-' . strtoupper(uniqid()),
            'number_sale' => rand(1000, 9999),
            'business_unit_id' => $businessUnit->id,
            'seller_id' => $seller->id,
            'device_id' => $device?->id,
            'quantity_sold' => 1,
            'price' => $net,
            'subtotal' => $net,
            'tax' => $tax,
            'total' => $gross,
            'tax_rate_snapshot' => $taxRate,
            'occurred_at' => $occurredAt,
            'created_at' => $occurredAt,
            'updated_at' => $occurredAt,
        ]);

        ServiceSaleItem::create([
            'sale_id' => $sale->id,
            'service_id' => $service->id,
            'quantity' => 1,
            'unit_price' => $gross,
            'line_subtotal' => $net,
            'line_tax' => $tax,
            'line_total' => $gross,
            'created_at' => $occurredAt,
            'updated_at' => $occurredAt,
        ]);

        return $sale;
    }

    protected function normalizeTaxRate($rate): float
    {
        $rate = (float) $rate;
        if ($rate > 1) $rate /= 100;
        return max(0, min($rate, 1));
    }

    protected function randomDate(): Carbon
    {
        return now()
            ->subDays(rand(1, 120))
            ->setTime(rand(8, 20), rand(0, 59));
    }
}
