<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Clase StudentsPaymentsReportExport
 * Esta clase se encarga de exportar un reporte de pagos de estudiantes.
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-13
 */

class StudentsPaymentsReportExport implements WithMultipleSheets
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

    public function sheets(): array
    {
        return [
            new StudentsPaymentsSummarySheet($this->businessUnitId, $this->businessUnitName, $this->startDate, $this->endDate),
            new StudentsPaymentsDetailSheet($this->businessUnitId, $this->businessUnitName, $this->startDate, $this->endDate),
        ];
    }
}
