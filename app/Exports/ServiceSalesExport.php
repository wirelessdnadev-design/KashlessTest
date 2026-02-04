<?php

namespace App\Exports;

use App\Models\ServiceSale;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Clase para exportar las ventas de servicios a una hoja de Excel.
 * Esta clase utiliza la consulta de Eloquent para obtener los datos,
 * define los encabezados, mapea los datos, aplica estilos, establece el título
 * y las anchuras de las columnas, y maneja eventos para personalizar la hoja.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

class ServiceSalesExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    ShouldAutoSize,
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
        $query = ServiceSale::query()
            ->with(['business_unit', 'seller', 'items.service', 'discount'])
            ->orderBy('occurred_at', 'desc');

        if ($this->businessUnitId && $this->businessUnitId !== 'all') {
            $query->where('business_unit_id', $this->businessUnitId);
        }

        if ($this->startDate) {
            $query->whereDate('occurred_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('occurred_at', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Código',
            'No. Venta',
            'Unidad de Negocio',
            'Vendedor',
            'Servicios',
            'Cantidad Total',
            'Subtotal',
            'Impuestos',
            'Descuento',
            'Propina',
            'Total',
            'Fecha',
        ];
    }

    public function map($sale): array
    {
        $services = $sale->items->map(function ($item) {
            return $item->service->name . ' (x' . $item->quantity . ')';
        })->join(', ');

        return [
            $sale->code,
            $sale->number_sale,
            $sale->business_unit->name ?? 'N/A',
            $sale->seller->name ?? 'N/A',
            $services,
            $sale->quantity_sold,
            '$' . number_format($sale->subtotal, 2),
            '$' . number_format($sale->tax, 2),
            $sale->discount_amount ? '$' . number_format($sale->discount_amount, 2) : '-',
            $sale->tip ? '$' . number_format($sale->tip, 2) : '-',
            '$' . number_format($sale->total, 2),
            $sale->occurred_at->format('d/m/Y H:i'),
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
            'A' => 15,
            'B' => 12,
            'C' => 25,
            'D' => 20,
            'E' => 40,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 12,
            'J' => 12,
            'K' => 12,
            'L' => 18,
        ];
    }

    public function title(): string
    {
        return 'Ventas de Servicios';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->insertNewRowBefore(1, 2);

                $event->sheet->setCellValue('A1', 'REPORTE DE VENTAS DE SERVICIOS - DETALLE');
                $event->sheet->mergeCells('A1:L1');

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

                $subtitle = $this->buildSubtitle();
                $event->sheet->setCellValue('A2', $subtitle);
                $event->sheet->mergeCells('A2:L2');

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
