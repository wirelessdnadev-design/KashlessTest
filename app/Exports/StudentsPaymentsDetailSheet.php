<?php

namespace App\Exports;

use App\Models\StudentInscription;
use App\Models\StudentMonthly;
use App\Models\StudentReinscription;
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
 * Clase para exportar el detalle de pagos por alumno/equipo a una hoja de Excel.
 * Esta clase utiliza una colección para obtener los datos,
 * define los encabezados, aplica estilos, establece el título
 * y las anchuras de las columnas, y maneja eventos para personalizar la hoja.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

class StudentsPaymentsDetailSheet implements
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
        $this->businessUnitId = $businessUnitId;
        $this->businessUnitName = $businessUnitName;
        $this->startDate = $startDate;
        $this->endDate = $endDate;

        $this->inscriptionService           = system_config('generate_records.inscription_service');
        $this->monthlyService               = system_config('generate_records.monthly_service');
        $this->reinscriptionService         = system_config('generate_records.reinscription_service');
        $this->credentialService            = system_config('generate_records.credential_service');
        $this->inscriptionTournamentService = system_config('generate_records.inscription_tournament_service_school');
        $this->teamFineService              = system_config('generate_records.team_fine_service_school');
        $this->refereeFeeFut11Service       = system_config('referee_fee.fut11_service_cix');
        $this->refereeFeeFut7Service        = system_config('referee_fee.fut7_service_cix');
        $this->refereeFeeFut9Service        = system_config('referee_fee.fut9_service_cix');
    }

    public function collection()
    {
        $data = collect();

        $inscriptions = StudentInscription::with(['kid', 'serviceSale.business_unit'])
            ->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            })
            ->get();

        foreach ($inscriptions as $item) {
            $data->push([
                'tipo'           => 'Inscripción Escuela',
                'alumno'         => $item->kid->full_name ?? 'N/A',
                'grupo_torneo'   => '-',
                'equipo'         => '-',
                'servicio'       => $this->inscriptionService?->name ?? 'N/A',
                'monto'          => '$' . number_format($item->amount, 2),
                'status'         => $item->status,
                'fecha'          => $item->serviceSale->occurred_at->format('d/m/Y'),
                'unidad_negocio' => $item->serviceSale->business_unit->name ?? 'N/A',
            ]);
        }

        $monthlies = StudentMonthly::with(['kid', 'group', 'serviceSale.business_unit'])
            ->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            })
            ->get();

        foreach ($monthlies as $item) {
            $data->push([
                'tipo'           => 'Mensualidad ' . $item->period,
                'alumno'         => $item->kid->full_name ?? 'N/A',
                'grupo_torneo'   => $item->group->name ?? 'N/A',
                'equipo'         => '-',
                'servicio'       => $this->monthlyService?->name ?? 'N/A',
                'monto'          => '$' . number_format($item->amount, 2),
                'status'         => $item->status,
                'fecha'          => $item->serviceSale->occurred_at->format('d/m/Y'),
                'unidad_negocio' => $item->serviceSale->business_unit->name ?? 'N/A',
            ]);
        }

        $reinscriptions = StudentReinscription::with(['kid', 'serviceSale.business_unit'])
            ->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            })
            ->get();

        foreach ($reinscriptions as $item) {
            $data->push([
                'tipo'           => 'Reinscripción ' . $item->year,
                'alumno'         => $item->kid->full_name ?? 'N/A',
                'grupo_torneo'   => '-',
                'equipo'         => '-',
                'servicio'       => $this->reinscriptionService?->name ?? 'N/A',
                'monto'          => '$' . number_format($item->amount, 2),
                'status'         => $item->status,
                'fecha'          => $item->serviceSale->occurred_at->format('d/m/Y'),
                'unidad_negocio' => $item->serviceSale->business_unit->name ?? 'N/A',
            ]);
        }

        $tournamentRegs = TournamentRegistration::with(['tournament', 'team', 'serviceSale.business_unit', 'serviceSale.items.service'])
            ->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            })
            ->get();

        foreach ($tournamentRegs as $item) {
            $monto = $item->serviceSale->items->sum('line_total');

            $data->push([
                'tipo'           => 'Inscripción Torneo',
                'alumno'         => '-',
                'grupo_torneo'   => $item->tournament->name ?? 'N/A',
                'equipo'         => $item->team->name ?? 'N/A',
                'servicio'       => $this->inscriptionTournamentService?->name ?? 'N/A',
                'monto'          => '$' . number_format($monto, 2),
                'status'         => 'PAGADO',
                'fecha'          => $item->serviceSale->occurred_at->format('d/m/Y'),
                'unidad_negocio' => $item->serviceSale->business_unit->name ?? 'N/A',
            ]);
        }

        $fines = TeamFine::with(['team', 'tournamentMatch', 'serviceSale.business_unit'])
            ->whereHas('serviceSale', function ($q) {
                $this->applyFilters($q);
            })
            ->get();

        foreach ($fines as $item) {
            $data->push([
                'tipo'           => 'Multa',
                'alumno'         => '-',
                'grupo_torneo'   => '-',
                'equipo'         => $item->team->name ?? 'N/A',
                'servicio'       => $this->teamFineService?->name ?? 'N/A',
                'monto'          => '$' . number_format($item->amount, 2),
                'status'         => $item->status,
                'fecha'          => $item->serviceSale->occurred_at->format('d/m/Y'),
                'unidad_negocio' => $item->serviceSale->business_unit->name ?? 'N/A',
            ]);
        }

        return $data->sortByDesc('fecha')->values();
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
            'Tipo',
            'Alumno',
            'Grupo/Torneo',
            'Equipo',
            'Servicio',
            'Monto',
            'Estado',
            'Fecha',
            'Unidad de Negocio',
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
            'A' => 20,
            'B' => 30,
            'C' => 20,
            'D' => 20,
            'E' => 30,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 25,
        ];
    }

    public function title(): string
    {
        return 'Detalle';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->insertNewRowBefore(1, 2);

                $event->sheet->setCellValue('A1', 'DETALLE DE PAGOS POR ALUMNO/EQUIPO');
                $event->sheet->mergeCells('A1:I1');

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
                $event->sheet->mergeCells('A2:I2');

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
