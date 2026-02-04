<div class="p-6">
    <div class="mb-6">
        <a href="{{ route('director.complex-detail', $complexId) }}" class="text-gray-600 hover:text-gray-900">
            ← Volver a {{ $complex->name }}
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">KPIs - {{ $entityName }}</h1>
                <p class="text-gray-600">{{ $complex->name }}</p>
            </div>

            <div class="flex flex-wrap gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ver por:</label>
                    <select wire:model.live="filterType"
                            class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="month">Mes</option>
                        <option value="week">Semana</option>
                    </select>
                </div>

                @if($filterType === 'month')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Año:</label>
                        <select wire:model.live="selectedYear"
                                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                            @for($year = now()->year; $year >= now()->year - 3; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mes:</label>
                        <select wire:model.live="selectedMonth"
                                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                            <option value="1">Enero</option>
                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                        </select>
                    </div>
                @endif

                @if($filterType === 'week')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Año:</label>
                        <select wire:model.live="selectedYear"
                                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                            @for($year = now()->year; $year >= now()->year - 3; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Semana:</label>
                        <select wire:model.live="selectedWeek"
                                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                            @for($week = 1; $week <= 53; $week++)
                                <option value="{{ $week }}">Semana {{ $week }}</option>
                            @endfor
                        </select>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @php
        $periodKey = $filterType === 'month'
            ? "{$selectedYear}-{$selectedMonth}"
            : "{$selectedYear}-W{$selectedWeek}";
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6" wire:key="kpi-cards-{{ $filterType }}-{{ $selectedYear }}-{{ $selectedMonth }}">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between gap-4">

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-600 font-medium">
                        Ventas {{ $filterType === 'month' ? 'del Mes' : 'de la Semana' }}
                    </p>
                    <p class="text-2xl lg:text-3xl font-bold text-gray-800 mt-2 leading-tight">
                        ${{ number_format($currentMonthSales ?? 0, 2) }}
                    </p>
                </div>

                <div class="shrink-0 hidden sm:block">
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                        <img
                            src="{{ asset('icons/ventas-periodo.png') }}"
                            alt="Ventas por periodo"
                            class="w-7 h-7 object-contain block"
                        >
                    </div>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between gap-4">

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-600 font-medium">Ticket Promedio</p>
                    <p class="text-2xl lg:text-3xl font-bold text-gray-800 mt-2 leading-tight">
                        ${{ number_format($averageTicket ?? 0, 2) }}
                    </p>
                </div>

                <div class="shrink-0 hidden sm:block">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                        <img
                            src="{{ asset('icons/factura.png') }}"
                            alt="Factura"
                            class="w-7 h-7 object-contain block"
                        >
                    </div>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between gap-4">

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-600 font-medium">
                        Total Transacciones
                    </p>
                    <p class="text-2xl lg:text-3xl font-bold text-gray-800 mt-2 leading-tight">
                        {{ number_format($totalTransactions ?? 0) }}
                    </p>
                </div>

                <div class="shrink-0 hidden sm:block">
                    <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center">
                        <img
                            src="{{ asset('icons/terminal-de-pago.png') }}"
                            alt="Terminal de pago"
                            class="w-7 h-7 object-contain block"
                        >
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            Comparativa - Últimos 4 {{ $filterType === 'month' ? 'Meses' : 'Semanas' }}
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periodo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ventas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variación</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transacciones</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket Promedio</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @foreach($comparisonData as $index => $data)
                    <tr class="{{ $data['is_current'] ? 'bg-blue-50 font-semibold' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $data['period'] }}
                            @if($data['is_current'])
                                <span class="ml-2 px-2 py-1 text-xs bg-blue-500 text-white rounded">Actual</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($data['sales'], 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($index > 0)
                                @php
                                    $previous = $comparisonData[$index - 1]['sales'];
                                    $current  = $data['sales'];
                                    $variation = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                                @endphp
                                <span class="{{ $variation >= 0 ? 'text-green-600' : 'text-red-600' }} flex items-center">
                                    {{ number_format(abs($variation), 1) }}%
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($data['transactions']) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($data['avg_ticket'], 2) }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script type="application/json" id="salesChartJson" wire:key="sales-json-{{ $filterType }}-{{ $periodKey }}">
        @json($salesChartData ?? ['labels'=>[], 'data'=>[]])
    </script>
    <script type="application/json" id="ticketChartJson" wire:key="ticket-json-{{ $filterType }}-{{ $periodKey }}">
        @json($ticketChartData ?? ['labels'=>[], 'data'=>[]])
    </script>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6" wire:key="sales-chart-{{ $filterType }}-{{ $periodKey }}">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Ventas ({{ $filterType === 'month' ? 'Meses' : 'Semanas' }})
            </h3>
            <div style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6" wire:key="ticket-chart-{{ $filterType }}-{{ $periodKey }}">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Ticket Promedio ({{ $filterType === 'month' ? 'Meses' : 'Semanas' }})
            </h3>
            <div style="height: 300px;">
                <canvas id="ticketChart"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let salesChart = null;
        let ticketChart = null;

        function readJson(id) {
            const el = document.getElementById(id);
            if (!el) return { labels: [], data: [] };
            try { return JSON.parse(el.textContent || '{}') || { labels: [], data: [] }; }
            catch (e) { console.error('JSON parse error for', id, e); return { labels: [], data: [] }; }
        }

        function initChartsFromDom() {
            const salesData  = readJson('salesChartJson');
            const ticketData = readJson('ticketChartJson');

            if (salesChart) { salesChart.destroy(); salesChart = null; }
            if (ticketChart) { ticketChart.destroy(); ticketChart = null; }

            const salesCanvas  = document.getElementById('salesChart');
            const ticketCanvas = document.getElementById('ticketChart');
            if (!salesCanvas || !ticketCanvas) return;

            salesChart = new Chart(salesCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: salesData.labels || [],
                    datasets: [{
                        label: 'Ventas ($)',
                        data: salesData.data || [],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            ticketChart = new Chart(ticketCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ticketData.labels || [],
                    datasets: [{
                        label: 'Ticket Promedio ($)',
                        data: ticketData.data || [],
                        backgroundColor: 'rgba(34, 197, 94, 0.8)',
                        borderColor: 'rgb(34, 197, 94)',
                        borderWidth: 2
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        document.addEventListener('livewire:initialized', () => {
            requestAnimationFrame(initChartsFromDom);

            if (window.Livewire && Livewire.hook) {
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => requestAnimationFrame(initChartsFromDom));
                });
            }
        });
    </script>
@endpush
