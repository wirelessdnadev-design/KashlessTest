<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceSale;
use App\Models\ServiceSaleItem;
use App\Models\BusinessUnit;
use App\Models\Service;
use App\Models\User;
use App\Models\Device;
use App\Models\Discount;
use Carbon\Carbon;

class ServiceSaleSeeder extends Seeder
{
    public function run(): void
    {
        $businessUnits = BusinessUnit::with(['businessType', 'complex'])->where('is_active', true)->get();
        $users = User::all();
        $devices = Device::all();
        $discounts = Discount::all();

        if ($businessUnits->isEmpty() || $users->isEmpty()) {
            $this->command->error('Se necesitan Unidades de Negocio y Usuarios para generar ventas.');
            return;
        }

        $this->command->info('Generando ventas de servicios...');

        $startDate = now()->subMonths(6);
        $endDate = now();

        $saleNumber = 1000;
        $totalSales = 0;

        $numberOfSales = rand(200, 500);

        for ($i = 0; $i < $numberOfSales; $i++) {
            $occurredAt = Carbon::instance(fake()->dateTimeBetween($startDate, $endDate));

            $businessUnit = $businessUnits->random();

            $taxRate = (float) ($businessUnit->complex->tax ?? 0);

            if ($taxRate > 1) {
                $taxRate = $taxRate / 100;
            }

            $services = Service::whereHas('category', function ($query) use ($businessUnit) {
                $query->where('business_type_id', $businessUnit->business_type_id)
                    ->where('is_active', true);
            })
                ->where('is_active', true)
                ->get();

            if ($services->isEmpty()) {
                $this->command->warn("No hay servicios para {$businessUnit->name} (BusinessType: {$businessUnit->business_type_id}), saltando...");
                continue;
            }

            $seller = $users->random();

            $device = $devices->isNotEmpty() ? $devices->random() : null;

            $unitDiscounts = $discounts->where('business_unit_id', $businessUnit->id);
            $discount = (rand(1, 100) <= 30 && $unitDiscounts->isNotEmpty())
                ? $unitDiscounts->random()
                : null;

            $numberOfServices = rand(1, min(5, $services->count()));
            $quantitySold = 0;
            $subtotal = 0.0;
            $tax = 0.0;

            $saleItems = [];
            $selectedServices = $services->random($numberOfServices);

            foreach ($selectedServices as $service) {
                $quantity = rand(1, 3);

                $unitGross = (float) ($service->price ?? rand(100, 1000));

                $unitNet = $taxRate > 0 ? round($unitGross / (1 + $taxRate), 2) : $unitGross;
                $unitTax = round($unitGross - $unitNet, 2);

                $lineSubtotal = round($unitNet * $quantity, 2);
                $lineTax      = round($unitTax * $quantity, 2);
                $lineTotal    = round($unitGross * $quantity, 2);

                $quantitySold += $quantity;
                $subtotal += $lineSubtotal;
                $tax      += $lineTax;

                $saleItems[] = [
                    'service_id' => $service->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitGross,

                    'line_subtotal' => $lineSubtotal,
                    'line_tax' => $lineTax,
                    'line_total' => $lineTotal,
                ];
            }

            $discountAmount = 0;
            $discountPercent = 0;
            $discountType = null;

            if ($discount) {
                if ($discount->type === 'percentage') {
                    $discountPercent = $discount->value;
                    $discountAmount = round($subtotal * ($discountPercent / 100), 2);
                    $discountType = 'percentage';
                } else {
                    $discountAmount = min($discount->value, $subtotal);
                    $discountType = 'fixed';
                }
            }

            $tip = (rand(1, 100) <= 20) ? rand(10, 100) : 0;

            $total = round($subtotal + $tax - $discountAmount + $tip, 2);

            $code = 'SRV-' . str_pad($saleNumber, 6, '0', STR_PAD_LEFT);

            $sale = ServiceSale::create([
                'code' => $code,
                'number_sale' => $saleNumber,
                'business_unit_id' => $businessUnit->id,
                'seller_id' => $seller->id,
                'device_id' => $device?->id,
                'quantity_sold' => $quantitySold,
                'price' => $subtotal,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'tip' => $tip,
                'discount_id' => $discount?->id,
                'discount_type' => $discountType,
                'discount_amount' => $discountAmount,
                'discount_percent' => $discountPercent,
                'tax_rate_snapshot' => $taxRate,
                'occurred_at' => $occurredAt,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);

            foreach ($saleItems as $item) {
                ServiceSaleItem::create([
                    'sale_id' => $sale->id,
                    'service_id' => $item['service_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_subtotal' => $item['line_subtotal'],
                    'line_tax' => $item['line_tax'],
                    'line_total' => $item['line_total'],
                    'created_at' => $occurredAt,
                    'updated_at' => $occurredAt,
                ]);
            }

            $saleNumber++;
            $totalSales++;

            if ($totalSales % 50 === 0) {
                $this->command->info("Generadas {$totalSales} ventas...");
            }
        }

        $this->command->info("Se generaron {$totalSales} ventas de servicios exitosamente!");

        $this->showStatistics();
    }

    protected function showStatistics(): void
    {
        $this->command->info("\nEstadísticas de ventas generadas:");

        $totalSales = ServiceSale::count();
        $totalRevenue = ServiceSale::sum('total');
        $totalTax = ServiceSale::sum('tax');
        $totalItems = ServiceSaleItem::count();
        $avgTicket = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        $this->command->table(
            ['Métrica', 'Valor'],
            [
                ['Total Ventas', number_format($totalSales)],
                ['Total Items', number_format($totalItems)],
                ['Ingresos Totales', '$' . number_format($totalRevenue, 2)],
                ['Total Impuestos', '$' . number_format($totalTax, 2)],
                ['Ticket Promedio', '$' . number_format($avgTicket, 2)],
            ]
        );

        $this->command->info("\nVentas por Complejo:");

        $salesByComplex = ServiceSale::selectRaw('
                business_units.complex_id,
                COUNT(service_sales.id) as total_ventas,
                SUM(service_sales.total) as ingresos,
                SUM(service_sales.tax) as impuestos
            ')
            ->join('business_units', 'service_sales.business_unit_id', '=', 'business_units.id')
            ->groupBy('business_units.complex_id')
            ->get();

        $complexData = $salesByComplex->map(function ($item) {
            $complex = \App\Models\Complex::find($item->complex_id);
            $rate = (float) ($complex->tax ?? 0);
            if ($rate > 1) {
                $rate = $rate / 100;
            }

            return [
                $complex->name ?? 'N/A',
                number_format($item->total_ventas),
                '$' . number_format($item->ingresos, 2),
                '$' . number_format($item->impuestos, 2),
                ($rate * 100) . '%',
            ];
        });

        $this->command->table(
            ['Complejo', 'Ventas', 'Ingresos', 'Impuestos', 'IVA'],
            $complexData
        );

        $this->command->info("\nVentas por Unidad de Negocio:");

        $salesByUnit = ServiceSale::selectRaw('business_unit_id, COUNT(*) as total_ventas, SUM(total) as ingresos, SUM(tax) as impuestos')
            ->with('business_unit.complex')
            ->groupBy('business_unit_id')
            ->orderByDesc('total_ventas')
            ->limit(10)
            ->get();

        $unitData = $salesByUnit->map(function ($item) {
            return [
                $item->business_unit->name ?? 'N/A',
                $item->business_unit->complex->name ?? 'N/A',
                $item->business_unit->businessType->name ?? 'N/A',
                number_format($item->total_ventas),
                '$' . number_format($item->ingresos, 2),
            ];
        });

        $this->command->table(
            ['Unidad', 'Complejo', 'Tipo', 'Ventas', 'Ingresos'],
            $unitData
        );

        $this->command->info("\nTop 10 Servicios Más Vendidos:");

        $topServices = ServiceSaleItem::selectRaw('service_id, SUM(quantity) as total_quantity, SUM(line_total) as total_revenue')
            ->with('service.category')
            ->groupBy('service_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        $serviceData = $topServices->map(function ($item) {
            return [
                $item->service->name ?? 'N/A',
                $item->service->category->name ?? 'N/A',
                number_format($item->total_quantity),
                '$' . number_format($item->total_revenue, 2),
            ];
        });

        $this->command->table(
            ['Servicio', 'Categoría', 'Cantidad', 'Ingresos'],
            $serviceData
        );
    }
}
