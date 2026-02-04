<?php

namespace App\Exports;

use App\Models\ServiceSaleItem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Clase para exportar el detalle de ventas de servicios a una hoja de Excel.
 * Esta clase utiliza la consulta de Eloquent para obtener los datos,
 * define los encabezados, mapea los datos, aplica estilos, establece el título
 * y las anchuras de las columnas, y maneja eventos para personalizar la hoja.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

class ServiceSalesDetailSheet implements
    FromQuery,
    WithHeadings,
    WithMapping,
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

    public function query()
    {
        $query = ServiceSaleItem::query()
            ->with(['sale.business_unit', 'service'])
            ->whereHas('sale', function ($q) {
                if ($this->businessUnitId && $this->businessUnitId !== 'all') {
                    $q->where('business_unit_id', $this->businessUnitId);
                }

                if ($this->startDate) {
                    $q->whereDate('occurred_at', '>=', $this->startDate);
                }

                if ($this->endDate) {
                    $q->whereDate('occurred_at', '<=', $this->endDate);
                }
            })
            ->orderBy('created_at', 'desc');

        return $query;
    }

    public function headings(): array
    {
        return [
            'No. Venta',
            'Unidad de Negocio',
            'Servicio',
            'Cantidad',
            'Precio Unitario',
            'Subtotal',
            'Impuestos',
            'Total',
            'Fecha',
        ];
    }

    public function map($item): array
    {
        return [
            $item->sale->number_sale,
            $item->sale->business_unit->name ?? 'N/A',
            $item->service->name ?? 'N/A',
            $item->quantity,
            '$' . number_format($item->unit_price, 2),
            '$' . number_format($item->line_subtotal, 2),
            '$' . number_format($item->line_tax, 2),
            '$' . number_format($item->line_total, 2),
            $item->sale->occurred_at->format('d/m/Y H:i'),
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
            'A' => 12,
            'B' => 25,
            'C' => 30,
            'D' => 10,
            'E' => 15,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 18,
        ];
    }

    public function title(): string
    {
        return 'Detalle por Servicio';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->insertNewRowBefore(1, 2);

                $event->sheet->setCellValue('A1', 'REPORTE DE VENTAS DE SERVICIOS - DETALLE POR SERVICIO');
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
