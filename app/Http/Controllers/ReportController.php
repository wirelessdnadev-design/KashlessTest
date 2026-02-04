<?php

namespace App\Http\Controllers;

use App\Exports\ServiceSalesReportExport;
use App\Http\Requests\ExportOrganizerTournamentPaymentsRequest;
use App\Http\Requests\ExportServiceSalesRequest;
use App\Http\Requests\ExportStudentsPaymentsRequest;
use App\Models\BusinessUnit;
use App\Models\Tournament;
use App\Exports\OrganizerTournamentPaymentsReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsPaymentsReportExport;
use Illuminate\Support\Facades\Gate;

/**
 * Controlador para la generación y exportación de reportes.
 * Maneja la visualización de la página de reportes y la exportación
 * de reportes de ventas de servicios en formato Excel.
 * @package App\Http\Controllers
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-09
 */

/**
 * Agregando exportación de reportes de pagos (Escuela deportiva)
 * @date 2026-01-13
 * @author Ian Labrada
 * @version 1.0.1
 */

/**
 * Agregando exportación de reportes de pagos (Organizadora de torneos) y modificando para agregar filtros
 * por tipo de neocio a las unidades de negocio
 * @date 2026-01-15
 * @author Ian Labrada
 * @version 1.0.2
 */

class ReportController extends Controller
{
    public function index()
    {
        if (Gate::denies('reports.view')) {
            abort(403, 'No tienes permiso para ver reportes');
        }

        $allBusinessUnits = BusinessUnit::forUserComplex()
            ->orderBy('name', 'asc')
            ->get();

        $businessTypeSchoolId = system_config('business_type_cix');
        $schoolBusinessUnits = BusinessUnit::forUserComplex()
            ->where('business_type_id', $businessTypeSchoolId)
            ->orderBy('name', 'asc')
            ->get();

        $businessTypeOrganizerTournamentsId = system_config('business_type_fut7');
        $organizerTournamentsBusinessUnits = BusinessUnit::forUserComplex()
            ->where('business_type_id', $businessTypeOrganizerTournamentsId)
            ->orderBy('name', 'asc')
            ->get();

        $tournaments = Tournament::query()
            ->whereIn('business_unit_id', $organizerTournamentsBusinessUnits->pluck('id'))
            ->where('status', 'ACTIVO')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'business_unit_id']);

        return view('reports.index', compact(
            'allBusinessUnits',
            'schoolBusinessUnits',
            'organizerTournamentsBusinessUnits',
            'tournaments'
        ));
    }

    public function getTournamentsByUnit($businessUnitId)
    {
        $businessTypeFut7Id = system_config('business_types.business_type_fut7');

        if ($businessUnitId === 'all') {
            $fut7BusinessUnits = BusinessUnit::forUserComplex()
                ->where('business_type_id', $businessTypeFut7Id)
                ->pluck('id');

            $tournaments = Tournament::whereIn('business_unit_id', $fut7BusinessUnits)
                ->where('status', 'ACTIVO')
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
        } else {
            $tournaments = Tournament::where('business_unit_id', $businessUnitId)
                ->where('status', 'ACTIVO')
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
        }

        return response()->json($tournaments);
    }

    public function exportServiceSales(ExportServiceSalesRequest $request)
    {
        $businessUnitId = $request->business_unit_id === 'all' ? null : $request->business_unit_id;
        $startDate      = $request->start_date;
        $endDate        = $request->end_date;

        $businessUnitName = $businessUnitId
            ? BusinessUnit::find($businessUnitId)?->name
            : 'Todas';

        $fileNameParts = ['Ventas_Servicios'];
        $fileNameParts[] = str_replace(' ', '_', $businessUnitName);

        if ($startDate && $endDate) {
            $fileNameParts[] = date('d-m-Y', strtotime($startDate)) . '_al_' . date('d-m-Y', strtotime($endDate));
        } elseif ($startDate) {
            $fileNameParts[] = 'desde_' . date('d-m-Y', strtotime($startDate));
        } elseif ($endDate) {
            $fileNameParts[] = 'hasta_' . date('d-m-Y', strtotime($endDate));
        } else {
            $fileNameParts[] = 'Historico_Completo';
        }

        $fileNameParts[] = now()->format('d-m-Y_H-i-s');
        $fileName = implode('_', $fileNameParts) . '.xlsx';

        return Excel::download(
            new ServiceSalesReportExport($businessUnitId, $businessUnitName, $startDate, $endDate),
            $fileName
        );
    }

    public function exportStudentsPayments(ExportStudentsPaymentsRequest $request)
    {
        $businessUnitId = $request->business_unit_id === 'all' ? null : $request->business_unit_id;
        $startDate      = $request->start_date;
        $endDate        = $request->end_date;

        $businessUnitName = $businessUnitId
            ? BusinessUnit::find($businessUnitId)?->name
            : 'Todas';

        $fileNameParts = ['Pagos_Alumnos_Equipos'];
        $fileNameParts[] = str_replace(' ', '_', $businessUnitName);

        if ($startDate && $endDate) {
            $fileNameParts[] = date('d-m-Y', strtotime($startDate)) . '_al_' . date('d-m-Y', strtotime($endDate));
        } elseif ($startDate) {
            $fileNameParts[] = 'desde_' . date('d-m-Y', strtotime($startDate));
        } elseif ($endDate) {
            $fileNameParts[] = 'hasta_' . date('d-m-Y', strtotime($endDate));
        } else {
            $fileNameParts[] = 'Historico_Completo';
        }

        $fileNameParts[] = now()->format('d-m-Y_H-i-s');
        $fileName = implode('_', $fileNameParts) . '.xlsx';

        return Excel::download(
            new StudentsPaymentsReportExport($businessUnitId, $businessUnitName, $startDate, $endDate),
            $fileName
        );
    }

    public function exportOrganizerTournamentPayments(ExportOrganizerTournamentPaymentsRequest $request)
    {
        $businessUnitId = $request->business_unit_id === 'all' ? null : $request->business_unit_id;
        $tournamentId   = $request->tournament_id === 'all' ? null : $request->tournament_id;
        $weekday        = $request->weekday ? (string) $request->weekday : null;
        $startDate      = $request->start_date;
        $endDate        = $request->end_date;

        $businessUnitName = $businessUnitId
            ? BusinessUnit::find($businessUnitId)?->name
            : 'Todas';

        $tournamentName = $tournamentId
            ? Tournament::find($tournamentId)?->name
            : 'Todos';

        $fileNameParts   = ['Reporte_Organizadora_Torneos'];
        $fileNameParts[] = str_replace(' ', '_', $businessUnitName);
        $fileNameParts[] = str_replace(' ', '_', $tournamentName);

        if ($weekday)
            $fileNameParts[] = 'dia_' . $weekday;

        if ($startDate && $endDate) {
            $fileNameParts[] = date('d-m-Y', strtotime($startDate)) . '_al_' . date('d-m-Y', strtotime($endDate));
        } elseif ($startDate) {
            $fileNameParts[] = 'desde_' . date('d-m-Y', strtotime($startDate));
        } elseif ($endDate) {
            $fileNameParts[] = 'hasta_' . date('d-m-Y', strtotime($endDate));
        } else {
            $fileNameParts[] = 'Historico';
        }

        $fileNameParts[] = now()->format('d-m-Y_H-i-s');
        $fileName = implode('_', $fileNameParts) . '.xlsx';

        return Excel::download(
            new OrganizerTournamentPaymentsReportExport(
                $businessUnitId,
                $businessUnitName,
                $tournamentId,
                $tournamentName,
                $startDate,
                $endDate,
                $weekday
            ),
            $fileName
        );
    }
}
