<?php

namespace App\Exports;

use App\Models\ServiceSale;
use App\Models\BusinessUnit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\DB;

/**
 * Clase para exportar el resumen de ventas de servicios a una hoja de Excel.
 * Esta clase utiliza la colección de Eloquent para obtener los datos,
 * define los encabezados, aplica estilos, establece el título
 * y las anchuras de las columnas, y maneja eventos para personalizar la hoja.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

class ServiceSalesSummarySheet implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithTitle,
    WithColumnWidths,
    WithEvents
{
    protected $businessUnitId;
    protected $businessUnitName;
    protected $startDate;
    protected $endDate;

    public function __construct($businessUnitId = null, $businessUnitName = null, $startDate = null, $endDate = null)
    {
        $this->businessUnitId = $businessUnitId;
        $this->businessUnitName = $businessUnitName;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = ServiceSale::query()
            ->select(
                'business_unit_id',
                DB::raw('COUNT(*) as total_ventas'),
                DB::raw('SUM(quantity_sold) as total_servicios'),
                DB::raw('SUM(subtotal) as total_subtotal'),
                DB::raw('SUM(tax) as total_impuestos'),
                DB::raw('SUM(discount_amount) as total_descuentos'),
                DB::raw('SUM(tip) as total_propinas'),
                DB::raw('SUM(total) as total_ingresos')
            )
            ->groupBy('business_unit_id');

        if ($this->businessUnitId && $this->businessUnitId !== 'all') {
            $query->where('business_unit_id', $this->businessUnitId);
        }

        if ($this->startDate) {
            $query->whereDate('occurred_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('occurred_at', '<=', $this->endDate);
        }

        $results = $query->get();

        $businessUnits = BusinessUnit::whereIn('id', $results->pluck('business_unit_id'))->get()->keyBy('id');

        return $results->map(function ($row) use ($businessUnits) {
            return [
                'unidad_negocio' => $businessUnits[$row->business_unit_id]->name ?? 'N/A',
                'total_ventas' => $row->total_ventas,
                'total_servicios' => $row->total_servicios,
                'subtotal' => '$' . number_format($row->total_subtotal, 2),
                'impuestos' => '$' . number_format($row->total_impuestos, 2),
                'descuentos' => '$' . number_format($row->total_descuentos, 2),
                'propinas' => '$' . number_format($row->total_propinas, 2),
                'total_ingresos' => '$' . number_format($row->total_ingresos, 2),
                'ticket_promedio' => '$' . number_format($row->total_ingresos / $row->total_ventas, 2),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Unidad de Negocio',
            'Total Ventas',
            'Servicios Vendidos',
            'Subtotal',
            'Impuestos',
            'Descuentos',
            'Propinas',
            'Total Ingresos',
            'Ticket Promedio',
        ];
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
            'A' => 25,
            'B' => 15,
            'C' => 18,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 18,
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

                $event->sheet->setCellValue('A1', $this->buildTitle());
                $event->sheet->mergeCells('A1:I1');

                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => '1F4E78'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $event->sheet->setCellValue('A2', $this->buildSubtitle());
                $event->sheet->mergeCells('A2:I2');

                $event->sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size' => 11,
                        'color' => ['rgb' => '666666'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $event->sheet->getRowDimension(1)->setRowHeight(30);
                $event->sheet->getRowDimension(2)->setRowHeight(20);
            },
        ];
    }

    protected function buildTitle(): string
    {
        return 'REPORTE DE VENTAS DE SERVICIOS';
    }

    protected function buildSubtitle(): string
    {
        $parts = [];

        $parts[] = 'Unidad: ' . ($this->businessUnitName ?: 'Todas');

        if ($this->startDate && $this->endDate) {
            $parts[] = 'Período: ' . date('d-m-Y', strtotime($this->startDate)) . ' al ' . date('d-m-Y', strtotime($this->endDate));
        } elseif ($this->startDate) {
            $parts[] = 'Desde: ' . date('d-m-Y', strtotime($this->startDate));
        } elseif ($this->endDate) {
            $parts[] = 'Hasta: ' . date('d-m-Y', strtotime($this->endDate));
        } else {
            $parts[] = 'Período: Todo el histórico';
        }

        $parts[] = 'Generado: ' . now()->format('d-m-Y H:i');

        return implode(' | ', $parts);
    }
}
