<?php

namespace App\Livewire\Director;

use Livewire\Component;
use App\Models\Complex;
use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\ServiceSale;
use App\Models\ProductSale;
use Carbon\Carbon;

/**
 * Componente Livewire para mostrar los KPIs de ventas y transacciones
 * de una unidad de negocio o concesión específica, con opciones de
 * filtrado por mes o semana.
 * @package App\Livewire\Director
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-27
 */

class Kpis extends Component
{
    public $complexId;
    public $unitId = null;
    public $concessionId = null;
    public $type;

    public $complex;
    public $entity;
    public $entityName;

    public $filterType = 'month';
    public $selectedMonth;
    public $selectedWeek;
    public $selectedYear;

    public $currentMonthSales = 0;
    public $averageTicket     = 0;
    public $totalTransactions = 0;
    public $comparisonData    = [];
    public $salesChartData    = [];
    public $ticketChartData   = [];

    public function mount()
    {
        $this->complex = Complex::findOrFail($this->complexId);

        if ($this->unitId) {
            $this->type = 'unit';
            $this->entity = BusinessUnit::findOrFail($this->unitId);
        } elseif ($this->concessionId) {
            $this->type = 'concession';
            $this->entity = Concession::findOrFail($this->concessionId);
        }

        $this->entityName    = $this->entity->name;

        $now                 = Carbon::now();
        $this->selectedYear  = $now->year;
        $this->selectedMonth = $now->month;
        $this->selectedWeek  = $now->isoWeek();
        $this->selectedWeek  = Carbon::now()->isoWeek();

        $this->loadKpis();
    }

    public function updatedFilterType()
    {
        if ($this->filterType === 'week' && (!$this->selectedWeek || $this->selectedWeek < 1 || $this->selectedWeek > 53))
            $this->selectedWeek = Carbon::now()->isoWeek();

        $this->loadKpis();
    }

    public function updatedSelectedMonth()
    {
        $this->loadKpis();
    }

    public function updatedSelectedWeek()
    {
        $this->loadKpis();
    }

    public function updatedSelectedYear()
    {
        $this->loadKpis();
    }

    public function loadKpis()
    {
        if ($this->filterType === 'month') {
            $this->loadMonthlyKpis();
        } else {
            $this->loadWeeklyKpis();
        }
    }

    private function loadMonthlyKpis()
    {
        $startDate = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->startOfMonth();
        $endDate   = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->endOfMonth();

        $this->currentMonthSales = $this->getSalesForPeriod($startDate, $endDate);

        $transactions            = $this->getTransactionsForPeriod($startDate, $endDate);
        $this->totalTransactions = $transactions;
        $this->averageTicket     = $transactions > 0 ? $this->currentMonthSales / $transactions : 0;

        $this->comparisonData    = $this->getMonthlyComparison();
        $this->salesChartData    = $this->getSalesChartData();
        $this->ticketChartData   = $this->getTicketChartData();
    }

    private function loadWeeklyKpis()
    {
        $base                    = Carbon::now()->setISODate($this->selectedYear, $this->selectedWeek);
        $startDate               = $base->copy()->startOfWeek();
        $endDate                 = $base->copy()->endOfWeek();

        $this->currentMonthSales = $this->getSalesForPeriod($startDate, $endDate);

        $transactions            = $this->getTransactionsForPeriod($startDate, $endDate);
        $this->totalTransactions = $transactions;
        $this->averageTicket     = $transactions > 0 ? $this->currentMonthSales / $transactions : 0;

        $this->comparisonData    = $this->getWeeklyComparison();
        $this->salesChartData    = $this->getSalesChartData();
        $this->ticketChartData   = $this->getTicketChartData();
    }

    private function getSalesForPeriod($startDate, $endDate)
    {
        if ($this->type === 'unit') {
            return (float)ServiceSale::where('business_unit_id', $this->unitId)
                ->whereBetween('occurred_at', [$startDate, $endDate])
                ->sum('total');
        }

        if ($this->type === 'concession') {
            return (float)ProductSale::where('concession_id', $this->concessionId)
                ->whereBetween('occurred_at', [$startDate, $endDate])
                ->sum('total');
        }

        return 0.0;
    }

    private function getTransactionsForPeriod($startDate, $endDate)
    {
        if ($this->type === 'unit') {
            return (int)ServiceSale::where('business_unit_id', $this->unitId)
                ->whereBetween('occurred_at', [$startDate, $endDate])
                ->count();
        }

        if ($this->type === 'concession') {
            return (int)ProductSale::where('concession_id', $this->concessionId)
                ->whereBetween('occurred_at', [$startDate, $endDate])
                ->count();
        }

        return 0;
    }

    private function getMonthlyComparison()
    {
        $data = [];

        for ($i = 0; $i < 4; $i++) {
            $date         = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->subMonths($i);
            $startDate    = $date->copy()->startOfMonth();
            $endDate      = $date->copy()->endOfMonth();

            $sales        = $this->getSalesForPeriod($startDate, $endDate);
            $transactions = $this->getTransactionsForPeriod($startDate, $endDate);
            $avgTicket    = $transactions > 0 ? $sales / $transactions : 0;

            $data[] = [
                'period'       => $date->translatedFormat('M Y'),
                'month'        => $date->month,
                'year'         => $date->year,
                'sales'        => $sales,
                'transactions' => $transactions,
                'avg_ticket'   => $avgTicket,
                'is_current'   => $i === 0,
            ];
        }

        return array_reverse($data);
    }

    private function getWeeklyComparison()
    {
        $data = [];

        for ($i = 0; $i < 4; $i++) {
            $date = Carbon::now()
                ->setISODate($this->selectedYear, $this->selectedWeek)
                ->subWeeks($i);

            $startDate    = $date->copy()->startOfWeek();
            $endDate      = $date->copy()->endOfWeek();

            $sales        = $this->getSalesForPeriod($startDate, $endDate);
            $transactions = $this->getTransactionsForPeriod($startDate, $endDate);
            $avgTicket    = $transactions > 0 ? $sales / $transactions : 0;

            $isoWeek      = $date->isoWeek();
            $isoYear      = $date->isoWeekYear();

            $data[] = [
                'period'       => 'Semana ' . $isoWeek . ' - ' . $isoYear,
                'week'         => $isoWeek,
                'year'         => $isoYear,
                'sales'        => $sales,
                'transactions' => $transactions,
                'avg_ticket'   => $avgTicket,
                'is_current'   => $i === 0,
            ];
        }

        return array_reverse($data);
    }

    private function getSalesChartData()
    {
        $labels = [];
        $data   = [];

        foreach ($this->comparisonData as $item) {
            $labels[] = $item['period'];
            $data[]   = $item['sales'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function getTicketChartData()
    {
        $labels = [];
        $data = [];

        foreach ($this->comparisonData as $item) {
            $labels[] = $item['period'];
            $data[]   = round((float)$item['avg_ticket'], 2);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function render()
    {
        return view('livewire.director.kpis')->layout('layouts.app');
    }
}
