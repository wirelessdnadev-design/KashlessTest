<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * clase para exportar el reporte de pagos de la organizadora de torneos un archivo de Excel con múltiples hojas.
 * Esta clase implementa la interfaz WithMultipleSheets para manejar múltiples hojas en el archivo de Excel
 * @package App\Exports
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-15
 */

class OrganizerTournamentPaymentsReportExport implements WithMultipleSheets
{
    public function __construct(
        public ?string $businessUnitId = null,
        public ?string $businessUnitName = null,
        public ?string $tournamentId = null,
        public ?string $tournamentName = null,
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $weekday = null,
    ) {}

    public function sheets(): array
    {
        return [
            new OrganizerTournamentPaymentsSummarySheet(
                businessUnitId: $this->businessUnitId,
                businessUnitName: $this->businessUnitName,
                tournamentId: $this->tournamentId,
                tournamentName: $this->tournamentName,
                startDate: $this->startDate,
                endDate: $this->endDate,
                weekday: $this->weekday,
            ),
            new OrganizerTournamentPaymentsDetailSheet(
                businessUnitId: $this->businessUnitId,
                businessUnitName: $this->businessUnitName,
                tournamentId: $this->tournamentId,
                tournamentName: $this->tournamentName,
                startDate: $this->startDate,
                endDate: $this->endDate,
                weekday: $this->weekday,
            ),
        ];
    }
}

