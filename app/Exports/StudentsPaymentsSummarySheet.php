<?php

namespace App\Exports;

use App\Models\Credential;
use App\Models\StudentInscription;
use App\Models\StudentMonthly;
use App\Models\StudentReinscription;
use App\Models\TeamMatchRefereeFee;
use App\Models\TournamentRegistration;
use App\Models\TeamFine;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Clase para exportar el resumen de pagos de estudiantes a una hoja de Excel.
 * Esta clase utiliza una colección para obtener los datos,
 * define los encabezados, aplica estilos, establece el título
 * y las anchuras de las columnas, y maneja eventos para personalizar la hoja.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-13
 */

class StudentsPaymentsSummarySheet implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithTitle,
    WithEvents,
    WithColumnWidths
{
    protected $businessUnitId;
    protected $businessUnitName;
    protected $startDate;
    protected $endDate;

    public function __construct($businessUnitId = null, $businessUnitName = null, $startDate = null, $endDate = null)
    {
        $this->businessUnitId   = $businessUnitId;
        $this->businessUnitName = $businessUnitName;
        $this->startDate        = $startDate;
        $this->endDate          = $endDate;
    }

    public function collection()
    {
        $data = [];

        $inscriptions = $this->getInscriptionsData();
        $data[] = [
            'tipo'        => 'Inscripciones Escuela',
            'total'       => $inscriptions['total'],
            'pagados'     => $inscriptions['pagados'],
            'pendientes'  => $inscriptions['pendientes'],
            'monto_total' => '$' . number_format($inscriptions['monto'], 2),
        ];

        $monthlies = $this->getMonthliesData();
        $data[] = [
            'tipo'        => 'Mensualidades',
            'total'       => $monthlies['total'],
            'pagados'     => $monthlies['pagados'],
            'pendientes'  => $monthlies['pendientes'],
            'monto_total' => '$' . number_format($monthlies['monto'], 2),
        ];

        $reinscriptions = $this->getReinscriptionsData();
        $data[] = [
            'tipo'        => 'Reinscripciones',
            'total'       => $reinscriptions['total'],
            'pagados'     => $reinscriptions['pagados'],
            'pendientes'  => $reinscriptions['pendientes'],
            'monto_total' => '$' . number_format($reinscriptions['monto'], 2),
        ];

        $tournaments = $this->getTournamentRegistrationsData();
        $data[] = [
            'tipo'        => 'Inscripciones Torneos',
            'total'       => $tournaments['total'],
            'pagados'     => $tournaments['pagados'],
            'pendientes'  => $tournaments['pendientes'],
            'monto_total' => '$' . number_format($tournaments['monto'], 2),
        ];

        $fines = $this->getFinesData();
        $data[] = [
            'tipo'        => 'Multas',
            'total'       => $fines['total'],
            'pagados'     => $fines['pagados'],
            'pendientes'  => $fines['pendientes'],
            'monto_total' => '$' . number_format($fines['monto'], 2),
        ];

        $credentials = $this->getCredentialsData();
        $data[] = [
            'tipo'        => 'Credenciales',
            'total'       => $credentials['total'],
            'pagados'     => $credentials['pagados'],
            'pendientes'  => $credentials['pendientes'],
            'monto_total' => '$' . number_format($credentials['monto'], 2),
        ];

        $refereeFees = $this->getRefereeFeesData();
        $data[] = [
            'tipo'        => 'Cuotas Arbitraje',
            'total'       => $refereeFees['total'],
            'pagados'     => $refereeFees['pagados'],
            'pendientes'  => $refereeFees['pendientes'],
            'monto_total' => '$' . number_format($refereeFees['monto'], 2),
        ];

        $data[] = [
            'tipo'        => 'TOTAL GENERAL',
            'total'       => $inscriptions['total'] + $monthlies['total'] + $reinscriptions['total'] +
                             $credentials['total'] + $tournaments['total'] + $refereeFees['total'] + $fines['total'],
            'pagados'     => $inscriptions['pagados'] + $monthlies['pagados'] + $reinscriptions['pagados'] +
                             $credentials['pagados'] + $tournaments['pagados'] + $refereeFees['pagados'] + $fines['pagados'],
            'pendientes'  => $inscriptions['pendientes'] + $monthlies['pendientes'] + $reinscriptions['pendientes'] +
                             $credentials['pendientes'] + $tournaments['pendientes'] + $refereeFees['pendientes'] + $fines['pendientes'],
            'monto_total' => '$' . number_format(
                    $inscriptions['monto'] + $monthlies['monto'] + $reinscriptions['monto'] +
                          $credentials['monto'] + $tournaments['monto'] + $refereeFees['monto'] + $fines['monto'],
                    2
                ),
        ];

        return collect($data);
    }

    protected function getInscriptionsData()
    {
        $query = StudentInscription::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

    protected function getMonthliesData()
    {
        $query = StudentMonthly::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

    protected function getReinscriptionsData()
    {
        $query = StudentReinscription::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

    protected function getTournamentRegistrationsData()
    {
        $query = TournamentRegistration::with('serviceSale.items')
            ->whereNotNull('service_sale_id');

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        }

        $records = $query->get();

        $monto = $records->sum(function ($reg) {
            return $reg->serviceSale ? $reg->serviceSale->items->sum('line_total') : 0;
        });

        return [
            'total'      => $records->count(),
            'pagados'    => $records->count(),
            'pendientes' => 0,
            'monto'      => $monto,
        ];
    }

    protected function getFinesData()
    {
        $query = TeamFine::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

    protected function getCredentialsData()
    {
        $query = Credential::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

    protected function getRefereeFeesData()
    {
        $query = TeamMatchRefereeFee::query();

        if ($this->businessUnitId || $this->startDate || $this->endDate) {
            $query->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            });
        } else {
            $query->whereNotNull('service_sale_id');
        }

        $records = $query->get();

        return [
            'total'      => $records->count(),
            'pagados'    => $records->where('status', 'PAGADO')->count(),
            'pendientes' => $records->where('status', 'PENDIENTE')->count(),
            'monto'      => $records->sum('amount'),
        ];
    }

        protected function applyFilters($query)
    {
        if ($this->businessUnitId && $this->businessUnitId !== 'all')
            $query->where('business_unit_id', $this->businessUnitId);
        if ($this->startDate)
            $query->whereDate('occurred_at', '>=', $this->startDate);
        if ($this->endDate)
            $query->whereDate('occurred_at', '<=', $this->endDate);
    }

    public function headings(): array
    {
        return [
            'Tipo de Pago',
            'Total',
            'Pagados',
            'Pendientes',
            'Monto Total',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow    = $sheet->getHighestRow();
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
            'A' => 25,
            'B' => 12,
            'C' => 12,
            'D' => 12,
            'E' => 15,
        ];
    }

    public function title(): string
    {
        return 'Resumen';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->insertNewRowBefore(1, 2);

                $event->sheet->setCellValue('A1', 'REPORTE DE PAGOS DE ALUMNOS Y EQUIPOS');
                $event->sheet->mergeCells('A1:E1');

                $event->sheet->getStyle('A1')->applyFromArray([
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
                if ($this->startDate && $this->endDate) {
                    $subtitle .= ' | Período: ' . date('d-m-Y', strtotime($this->startDate)) . ' al ' . date('d-m-Y', strtotime($this->endDate));
                }
                $subtitle .= ' | Generado: ' . now()->format('d-m-Y H:i');

                $event->sheet->setCellValue('A2', $subtitle);
                $event->sheet->mergeCells('A2:E2');

                $event->sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size'  => 11,
                        'color' => ['rgb' => '666666'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $event->sheet->getRowDimension(1)->setRowHeight(30);
                $event->sheet->getRowDimension(2)->setRowHeight(20);
            },
        ];
    }
}
