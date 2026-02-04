<?php

namespace App\Exports;

use App\Models\TournamentRegistration;
use App\Models\TeamFine;
use App\Models\TeamMatchRefereeFee;
use App\Models\FieldRental;
use App\Models\ServiceSaleItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Clase para exportar el detalle de pagos de la organizadora de torneos a una hoja de Excel.
 * Esta clase implementa varias interfaces para definir la colección de datos,
 * los encabezados, el título, los eventos, los estilos y las anchuras de las columnas.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-15
 */

class OrganizerTournamentPaymentsDetailSheet implements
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
        return 'Detalle';
    }

    public function headings(): array
    {
        return [
            'FOLIO',
            'EQUIPO/CLIENTE',
            'DIA',
            'INS.',
            'ARBITRAJE',
            'MULTA',
            'TORNEO',
            'CREDENCIAL',
            'C. HORARIO',
            'ESTACIONAM.',
            'RENTA CANCHA',
            'TOTAL',
        ];
    }

    public function collection()
    {
        $svcFine       = system_config('generate_records.team_fine_service_organizer_tournament')?->id;
        $svcTorneoExt  = system_config('generate_records.tournament_externo_service_organizer_tournament')?->id;
        $svcInsTorneo  = system_config('generate_records.inscription_tournament_service_organizer')?->id;
        $svcCredential = system_config('generate_records.credential_service_organizer_tournament')?->id;
        $svcRental30   = system_config('generate_records.field_rentals_half_hour_service_organizer_tournament')?->id;
        $svcRental60   = system_config('generate_records.field_rentals_one_hour_service_organizer_tournament')?->id;
        $svcHorario    = system_config('generate_records.schedule_service_organizer_tournament')?->id;
        $svcParking    = system_config('generate_records.parking_service_organizer_tournament')?->id;
        $svcRefereeCfg = system_config('referee_fee.fut7_service')?->id;

        $buId = ($this->businessUnitId && $this->businessUnitId !== 'all') ? $this->businessUnitId : null;

        $regQ = TournamentRegistration::query()
            ->with(['team:id,name,representative_id'])
            ->whereNotNull('team_id');

        if ($buId)
            $regQ->whereHas('serviceSale', fn($q) => $q->where('business_unit_id', $buId));

        if ($this->tournamentId)
            $regQ->where('tournament_id', $this->tournamentId);

        if ($this->weekday)
            $regQ->where('fixed_weekday', (int) $this->weekday);

        if ($this->startDate)
            $regQ->whereDate('registration_date', '>=', $this->startDate);

        if ($this->endDate)
            $regQ->whereDate('registration_date', '<=', $this->endDate);

        $registrations = $regQ->get();

        $teamIds = $registrations->pluck('team_id')->filter()->unique()->values();

        $finesQ = TeamFine::query()
            ->whereIn('team_id', $teamIds)
            ->whereNotNull('service_sale_id');

        if ($buId)
            $finesQ->whereHas('serviceSale', fn($s) => $s->where('business_unit_id', $buId));

        if ($this->tournamentId)
            $finesQ->whereHas('tournamentMatch', fn($m) => $m->where('tournament_id', $this->tournamentId));

        if ($this->startDate)
            $finesQ->whereDate('created_at', '>=', $this->startDate);

        if ($this->endDate)
            $finesQ->whereDate('created_at', '<=', $this->endDate);

        $fines = $finesQ->get(['id', 'team_id', 'service_sale_id']);

        $refQ = TeamMatchRefereeFee::query()
            ->whereIn('team_id', $teamIds)
            ->whereNotNull('service_sale_id');

        if ($buId)
            $refQ->whereHas('serviceSale', fn($s) => $s->where('business_unit_id', $buId));

        if ($this->tournamentId)
            $refQ->whereHas('tournamentMatch', fn($m) => $m->where('tournament_id', $this->tournamentId));

        if ($this->startDate)
            $refQ->whereDate('created_at', '>=', $this->startDate);

        if ($this->endDate)
            $refQ->whereDate('created_at', '<=', $this->endDate);


        $refFees = $refQ->get(['id', 'team_id', 'service_sale_id', 'service_id']);

        $repIds = $registrations
            ->pluck('team.representative_id')
            ->filter()
            ->unique()
            ->values();

        $rentalsQ = FieldRental::query()
            ->whereIn('customer_id', $repIds)
            ->whereNotNull('service_sale_id');

        if ($buId)
            $rentalsQ->whereHas('serviceSale', fn($s) => $s->where('business_unit_id', $buId));

        if ($this->startDate)
            $rentalsQ->whereDate('date', '>=', $this->startDate);

        if ($this->endDate)
            $rentalsQ->whereDate('date', '<=', $this->endDate);

        $rentals = $rentalsQ->get(['id', 'customer_id', 'service_sale_id']);

        $saleIds = collect()
            ->merge($registrations->pluck('service_sale_id'))
            ->merge($fines->pluck('service_sale_id'))
            ->merge($refFees->pluck('service_sale_id'))
            ->merge($rentals->pluck('service_sale_id'))
            ->filter()
            ->unique()
            ->values();

        $itemsBySale = ServiceSaleItem::query()
            ->whereIn('sale_id', $saleIds)
            ->get(['sale_id', 'service_id', 'line_total'])
            ->groupBy('sale_id');

        $sumSaleService = function (?string $saleId, ?string $serviceId) use ($itemsBySale): float {
            if (!$saleId || !$serviceId) return 0.0;
            $items = $itemsBySale->get($saleId, collect());
            return (float) $items->where('service_id', $serviceId)->sum('line_total');
        };

        $rows = [];
        $folio = 1;

        foreach ($registrations as $reg) {
            $team = $reg->team;
            if (!$team) continue;

            $wk = (int) ($reg->fixed_weekday ?? 0);
            $key = $reg->team_id . '|' . $wk;

            if (!isset($rows[$key])) {
                $rows[$key] = [
                    'folio'      => $folio++,
                    'team_id'    => $reg->team_id,
                    'team_name'  => $team->name,
                    'weekday'    => $this->weekdayName($wk),
                    'ins'        => 0.0,
                    'arbitraje'  => 0.0,
                    'multa'      => 0.0,
                    'torneo'     => 0.0,
                    'credencial' => 0.0,
                    'c_horario'  => 0.0,
                    'estacionam' => 0.0,
                ];
            }

            $rows[$key]['ins']        += $sumSaleService($reg->service_sale_id, $svcInsTorneo);
            $rows[$key]['torneo']     += $sumSaleService($reg->service_sale_id, $svcTorneoExt);
            $rows[$key]['credencial'] += $sumSaleService($reg->service_sale_id, $svcCredential);

            if ($svcHorario)
                $rows[$key]['c_horario'] += $sumSaleService($reg->service_sale_id, $svcHorario);
        }

        foreach ($fines as $fine) {
            foreach ($rows as &$row) {
                if ($row['team_id'] === $fine->team_id)
                    $row['multa'] += $sumSaleService($fine->service_sale_id, $svcFine);
            }
            unset($row);
        }

        foreach ($refFees as $fee) {
            foreach ($rows as &$row) {
                if ($row['team_id'] === $fee->team_id) {
                    $svc = $svcRefereeCfg ?: $fee->service_id;
                    $row['arbitraje'] += $sumSaleService($fee->service_sale_id, $svc);
                }
            }
            unset($row);
        }

        $final = collect(array_values($rows))->map(function ($r) {
            $total = (float) (
                  $r['ins']
                + $r['arbitraje']
                + $r['multa']
                + $r['torneo']
                + $r['credencial']
                + $r['c_horario']
                + $r['estacionam']
            );

            return [
                        $r['folio'],
                        $r['team_name'],
                        $r['weekday'],
                (float) $r['ins'],
                (float) $r['arbitraje'],
                (float) $r['multa'],
                (float) $r['torneo'],
                (float) $r['credencial'],
                (float) $r['c_horario'],
                (float) $r['estacionam'],
                0.0,
                $total,
            ];
        });

        $rentalByCustomer = [];

        foreach ($rentals as $rental) {
            $saleId = $rental->service_sale_id;

            $amount = 0.0;
            if ($svcRental30) $amount += $sumSaleService($saleId, $svcRental30);
            if ($svcRental60) $amount += $sumSaleService($saleId, $svcRental60);

            if ($amount <= 0) continue;

            $cid = (string) $rental->customer_id;
            if (!isset($rentalByCustomer[$cid])) {
                $rentalByCustomer[$cid] = 0.0;
            }
            $rentalByCustomer[$cid] += (float) $amount;
        }

        if (!empty($rentalByCustomer)) {
            $customerNames = \App\Models\Customer::query()
                ->whereIn('id', array_keys($rentalByCustomer))
                ->pluck('full_name', 'id');

            foreach ($rentalByCustomer as $customerId => $amount) {
                $name = $customerNames[$customerId] ?? ('CLIENTE #' . $customerId);

                $final->push([
                    '',
                    $name,
                    '',
                    0.0,
                    0.0,
                    0.0,
                    0.0,
                    0.0,
                    0.0,
                    0.0,
                    (float) $amount,
                    (float) $amount,
                ]);
            }
        }

        $parkingTotal = 0.0;

        if ($svcParking) {
            $parkingQ = ServiceSaleItem::query()
                ->join('service_sales', 'service_sales.id', '=', 'service_sale_items.sale_id')
                ->where('service_sale_items.service_id', $svcParking);

            if ($buId) {
                $parkingQ->where('service_sales.business_unit_id', $buId);
            }

            if ($this->startDate) {
                $parkingQ->whereDate('service_sales.occurred_at', '>=', $this->startDate);
            }
            if ($this->endDate) {
                $parkingQ->whereDate('service_sales.occurred_at', '<=', $this->endDate);
            }

            $parkingTotal = (float) $parkingQ->sum('service_sale_items.line_total');
        }

        if ($parkingTotal > 0) {
            $final->push([
                '',
                'ESTACIONAMIENTO',
                $this->weekday ? $this->weekdayName((int) $this->weekday) : '',
                0.0,
                0.0,
                0.0,
                0.0,
                0.0,
                0.0,
                (float) $parkingTotal,
                0.0,
                (float) $parkingTotal,
            ]);
        }

        $totals = [
            '',
            'TOTALES',
            '',
            (float) $final->sum(fn($x) => (float) $x[3]),
            (float) $final->sum(fn($x) => (float) $x[4]),
            (float) $final->sum(fn($x) => (float) $x[5]),
            (float) $final->sum(fn($x) => (float) $x[6]),
            (float) $final->sum(fn($x) => (float) $x[7]),
            (float) $final->sum(fn($x) => (float) $x[8]),
            (float) $final->sum(fn($x) => (float) $x[9]),
            (float) $final->sum(fn($x) => (float) $x[10]),
            (float) $final->sum(fn($x) => (float) $x[11]),
        ];

        return $final->push($totals);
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

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 28,
            'C' => 12,
            'D' => 12,
            'E' => 12,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 12,
            'J' => 14,
            'K' => 14,
            'L' => 14,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1, 2);

                $sheet->setCellValue('A1', 'REPORTE ORGANIZADORA DE TORNEOS - DETALLE');
                $sheet->mergeCells('A1:L1');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '1F4E78']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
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
                $sheet->mergeCells('A2:L2');

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['size' => 11, 'color' => ['rgb' => '666666']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(20);

                $sheet->getStyle('A3:L3')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'CFE3B3'],
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A3:L{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                $sheet->getStyle("D4:L{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('$#,##0.00');

                $sheet->getStyle("A4:A{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C4:C{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A{$highestRow}:L{$highestRow}")
                    ->getFont()->setBold(true);
            },
        ];
    }
}
