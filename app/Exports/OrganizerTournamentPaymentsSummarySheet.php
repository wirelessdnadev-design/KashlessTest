<?php

namespace App\Exports;

use App\Models\TournamentRegistration;
use App\Models\TeamFine;
use App\Models\TeamMatchRefereeFee;
use App\Models\FieldRental;
use App\Models\ServiceSaleItem;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Clase para exportar el resumen de pagos de torneos organizados a una hoja de Excel.
 * Esta clase implementa varias interfaces para definir la colección de datos,
 * los encabezados, el título, los eventos, los estilos y las anchuras de las columnas.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-15
 */

class OrganizerTournamentPaymentsSummarySheet implements
    FromCollection,
    WithHeadings,
    WithTitle,
    WithEvents,
    WithStyles,
    WithColumnWidths
{
    public function __construct(
        protected ?string $businessUnitId = null,
        protected ?string $businessUnitName = null,
        protected ?string $tournamentId = null,
        protected ?string $tournamentName = null,
        protected ?string $startDate = null,
        protected ?string $endDate = null,
        protected ?string $weekday = null,
    ) {}

    public function title(): string
    {
        return 'Resumen';
    }

    public function headings(): array
    {
        return [
            'Concepto',
            'Cantidad',
            'Monto Total',
        ];
    }

    public function collection()
    {
        $services = $this->getServiceIds();

        $buId = ($this->businessUnitId && $this->businessUnitId !== 'all') ? $this->businessUnitId : null;

        $saleIds = $this->getAllSaleIds($buId);

        $items = ServiceSaleItem::query()
            ->whereIn('sale_id', $saleIds)
            ->get(['service_id', 'quantity', 'line_total'])
            ->groupBy('service_id');

        $rows = [];

        $pushRow = function (string $label, Collection $svcItems) use (&$rows) {
            $rows[] = [
                $label,
                (int) $svcItems->sum('quantity'),
                (float) $svcItems->sum('line_total'),
            ];
        };

        if ($services['inscription'])
            $pushRow('Inscripciones Torneo', $items->get($services['inscription'], collect()));

        if ($services['referee'])
            $pushRow('Cuotas Arbitraje', $items->get($services['referee'], collect()));

        if ($services['fine'])
            $pushRow('Multas', $items->get($services['fine'], collect()));

        if ($services['tournament_ext'])
            $pushRow('Torneos Externos', $items->get($services['tournament_ext'], collect()));

        if ($services['credential'])
            $pushRow('Credenciales', $items->get($services['credential'], collect()));

        if ($services['schedule'])
            $pushRow('Compra de Horario', $items->get($services['schedule'], collect()));

        $rentalTotal = 0.0;
        $rentalQty = 0;

        if ($services['rental_30']) {
            $r30 = $items->get($services['rental_30'], collect());
            $rentalTotal += (float) $r30->sum('line_total');
            $rentalQty += (int) $r30->sum('quantity');
        }

        if ($services['rental_60']) {
            $r60 = $items->get($services['rental_60'], collect());
            $rentalTotal += (float) $r60->sum('line_total');
            $rentalQty += (int) $r60->sum('quantity');
        }

        if ($rentalTotal > 0)
            $rows[] = ['Renta de Canchas', $rentalQty, (float) $rentalTotal];

        $parkingTotal = $this->sumParkingTotal($services['parking'] ?? null, $buId);

        if ($parkingTotal > 0)
            $rows[] = ['Estacionamiento', '', (float) $parkingTotal];

        $totalAmount = collect($rows)->sum(fn ($r) => (float) ($r[2] ?? 0));

        $rows[] = ['TOTAL GENERAL', '', (float) $totalAmount];

        return collect($rows);
    }

    protected function getServiceIds(): array
    {
        return [
            'fine'           => system_config('generate_records.team_fine_service_organizer_tournament')?->id,
            'tournament_ext' => system_config('generate_records.tournament_externo_service_organizer_tournament')?->id,
            'inscription'    => system_config('generate_records.inscription_tournament_service_organizer')?->id,
            'credential'     => system_config('generate_records.credential_service_organizer_tournament')?->id,
            'rental_30'      => system_config('generate_records.field_rentals_half_hour_service_organizer_tournament')?->id,
            'rental_60'      => system_config('generate_records.field_rentals_one_hour_service_organizer_tournament')?->id,
            'schedule'       => system_config('generate_records.schedule_service_organizer_tournament')?->id,
            'parking'        => system_config('generate_records.parking_service_organizer_tournament')?->id,
            'referee'        => system_config('referee_fee.fut7_service')?->id,
        ];
    }

    protected function getAllSaleIds(?string $buId): Collection
    {
        $saleIds = collect();

        $regQuery = TournamentRegistration::query()
            ->whereNotNull('service_sale_id')
            ->whereNotNull('team_id');

        if ($buId)
            $regQuery->whereHas('serviceSale', fn($q) => $q->where('business_unit_id', $buId));
        if ($this->tournamentId)
            $regQuery->where('tournament_id', $this->tournamentId);
        if ($this->weekday)
            $regQuery->where('fixed_weekday', (int) $this->weekday);
        if ($this->startDate)
            $regQuery->whereDate('registration_date', '>=', $this->startDate);
        if ($this->endDate)
            $regQuery->whereDate('registration_date', '<=', $this->endDate);

        $saleIds = $saleIds->merge($regQuery->pluck('service_sale_id'));

        $finesQuery = TeamFine::query()
            ->whereNotNull('service_sale_id');

        if ($buId)
            $finesQuery->whereHas('serviceSale', fn($q) => $q->where('business_unit_id', $buId));
        if ($this->tournamentId)
            $finesQuery->whereHas('tournamentMatch', fn($m) => $m->where('tournament_id', $this->tournamentId));
        if ($this->startDate)
            $finesQuery->whereDate('created_at', '>=', $this->startDate);
        if ($this->endDate)
            $finesQuery->whereDate('created_at', '<=', $this->endDate);

        $saleIds = $saleIds->merge($finesQuery->pluck('service_sale_id'));

        $refQuery = TeamMatchRefereeFee::query()
            ->whereNotNull('service_sale_id');

        if ($buId)
            $refQuery->whereHas('serviceSale', fn($q) => $q->where('business_unit_id', $buId));
        if ($this->tournamentId)
            $refQuery->whereHas('tournamentMatch', fn($m) => $m->where('tournament_id', $this->tournamentId));
        if ($this->startDate)
            $refQuery->whereDate('created_at', '>=', $this->startDate);
        if ($this->endDate)
            $refQuery->whereDate('created_at', '<=', $this->endDate);

        $saleIds = $saleIds->merge($refQuery->pluck('service_sale_id'));

        $rentalsQuery = FieldRental::query()
            ->whereNotNull('service_sale_id');

        if ($buId)
            $rentalsQuery->whereHas('serviceSale', fn($q) => $q->where('business_unit_id', $buId));
        if ($this->startDate)
            $rentalsQuery->whereDate('date', '>=', $this->startDate);
        if ($this->endDate)
            $rentalsQuery->whereDate('date', '<=', $this->endDate);

        $saleIds = $saleIds->merge($rentalsQuery->pluck('service_sale_id'));

        return $saleIds->unique()->filter()->values();
    }

    protected function sumParkingTotal(?string $parkingServiceId, ?string $buId): float
    {
        if (!$parkingServiceId) return 0.0;

        $q = ServiceSaleItem::query()
            ->join('service_sales', 'service_sales.id', '=', 'service_sale_items.sale_id')
            ->where('service_sale_items.service_id', $parkingServiceId);

        if ($buId)
            $q->where('service_sales.business_unit_id', $buId);

        if ($this->startDate)
            $q->whereDate('service_sales.occurred_at', '>=', $this->startDate);

        if ($this->endDate)
            $q->whereDate('service_sales.occurred_at', '<=', $this->endDate);

        return (float) $q->sum('service_sale_items.line_total');
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:C{$highestRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 15,
            'C' => 18,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1, 2);

                $sheet->setCellValue('A1', 'REPORTE ORGANIZADORA DE TORNEOS - RESUMEN');
                $sheet->mergeCells('A1:C1');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold'  => true,
                        'size'  => 16,
                        'color' => ['rgb' => '1F4E78'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $subtitle = 'Unidad: ' . ($this->businessUnitName ?: 'Todas');
                if ($this->tournamentName)
                    $subtitle .= ' | Torneo: ' . $this->tournamentName;
                if ($this->weekday)
                    $subtitle .= ' | Día: ' . $this->weekdayName((int) $this->weekday);
                if ($this->startDate && $this->endDate) {
                    $subtitle .= ' | Período: ' . date('d-m-Y', strtotime($this->startDate)) . ' al ' . date('d-m-Y', strtotime($this->endDate));
                } elseif ($this->startDate) {
                    $subtitle .= ' | Desde: ' . date('d-m-Y', strtotime($this->startDate));
                } elseif ($this->endDate) {
                    $subtitle .= ' | Hasta: ' . date('d-m-Y', strtotime($this->endDate));
                }
                $subtitle .= ' | Generado: ' . now()->format('d-m-Y H:i');

                $sheet->setCellValue('A2', $subtitle);
                $sheet->mergeCells('A2:C2');

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size' => 11,
                        'color' => ['rgb' => '666666'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(20);

                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("C4:C{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('$#,##0.00');

                $sheet->getStyle("A{$highestRow}:C{$highestRow}")
                    ->getFont()->setBold(true);
            },
        ];
    }

    protected function weekdayName(?int $weekday): string
    {
        $days = [
            1 => 'LUNES',
            2 => 'MARTES',
            3 => 'MIÉRCOLES',
            4 => 'JUEVES',
            5 => 'VIERNES',
            6 => 'SÁBADO',
            7 => 'DOMINGO',
        ];

        return $days[$weekday] ?? 'N/A';
    }
}
