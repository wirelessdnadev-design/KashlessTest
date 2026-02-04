<div class="flex flex-col m-8">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold">CREDENCIALES DE JUGADORES</h1>
        <p class="text-gray-500">Gestión de credenciales anuales</p>
    </div>

    {{-- Mensajes Flash --}}
    @if (session()->has('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Estadísticas --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="text-gray-500 text-xs uppercase font-medium">Total</div>
            <div class="text-2xl font-bold text-black mt-1">{{ number_format($stats['total']) }}</div>
            <div class="text-xs text-gray-400 mt-1">Credenciales</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="text-gray-500 text-xs uppercase font-medium">Pendientes</div>
            <div class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($stats['pending']) }}</div>
            <div class="text-xs text-gray-400 mt-1">Por pagar</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="text-gray-500 text-xs uppercase font-medium">Pagadas</div>
            <div class="text-2xl font-bold text-green-600 mt-1">{{ number_format($stats['paid']) }}</div>
            <div class="text-xs text-gray-400 mt-1">Completadas</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="text-gray-500 text-xs uppercase font-medium">Jugadores</div>
            <div class="text-2xl font-bold text-purple-600 mt-1">{{ number_format($stats['jugadores']) }}</div>
            <div class="text-xs text-gray-400 mt-1">Deportivos</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="text-gray-500 text-xs uppercase font-medium">Recaudado</div>
            <div class="text-2xl font-bold text-green-700 mt-1">${{ number_format($stats['total_amount'], 0) }}</div>
            <div class="text-xs text-gray-400 mt-1">Total pagado</div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        {{-- Barra superior: búsqueda y botón crear --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex-1 w-full sm:max-w-md">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <span class="material-symbols-outlined text-sm">search</span>
                    </span>
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Buscar por nombre del jugador..."
                           class="w-full pl-10 pr-3 py-2 border rounded-md text-sm focus:ring-2 focus:ring-black focus:border-transparent">
                </div>
            </div>

        </div>

        {{-- Filtros --}}
        <div class="flex flex-wrap gap-3 mb-6 pb-6 border-b border-gray-200">
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs text-gray-500 mb-1">Año</label>
                <select wire:model.live="filter_year" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-black focus:border-transparent">
                    <option value="">Todos los años</option>
                    @for($year = now()->year; $year >= now()->year - 5; $year--)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs text-gray-500 mb-1">Estado</label>
                <select wire:model.live="filter_status" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-black focus:border-transparent">
                    <option value="">Todos los estados</option>
                    <option value="PENDING">Pendiente</option>
                    <option value="PAID">Pagado</option>
                    <option value="CANCELLED">Cancelado</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs text-gray-500 mb-1">Unidad de Negocio</label>
                <select wire:model.live="filter_business_unit" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-black focus:border-transparent">
                    <option value="">Todas las unidades</option>
                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($search || $filter_year || $filter_status || $filter_business_unit)
                <div class="flex items-end">
                    <button wire:click="clearFilters"
                            class="inline-flex items-center gap-2 border border-gray-300 rounded-md px-4 py-2 text-sm hover:bg-gray-50 transition">
                        <span class="material-symbols-outlined text-sm">filter_alt_off</span>
                        <span>Limpiar</span>
                    </button>
                </div>
            @endif
        </div>

        {{-- Tabla --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b-2 border-gray-300">
                <tr>
                    <th class="py-3 px-4 font-semibold text-gray-700">Año</th>
                    <th class="py-3 px-4 font-semibold text-gray-700">Jugador</th>
                    <th class="py-3 px-4 font-semibold text-gray-700">Unidad de Negocio</th>
                    <th class="py-3 px-4 font-semibold text-gray-700">Equipo</th>
                    <th class="py-3 px-4 font-semibold text-gray-700">Monto</th>
                    <th class="py-3 px-4 font-semibold text-gray-700">Estado</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($credentials as $credential)
                    <tr class="border-b hover:bg-gray-50 text-gray-700 border-gray-200 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-semibold text-black">{{ $credential->year }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex flex-col">
                                <span class="font-semibold text-black">{{ $credential->customer->full_name }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-sm">{{ $credential->customer->businessUnit->name ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-sm">{{ $credential->customer->teamRelation->team->name ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-black">${{ number_format($credential->amount, 2) }}</span>
                        </td>
                        <td class="py-3 px-4">
                            @if ($credential->status === 'PAGADO')
                                <span class="inline-flex items-center gap-1.5">
                                        <span class="h-2 w-2 bg-green-600 rounded-full"></span>
                                        <span class="text-sm font-medium text-green-700">Pagado</span>
                                    </span>
                            @elseif ($credential->status === 'PENDIENTE')
                                <span class="inline-flex items-center gap-1.5">
                                        <span class="h-2 w-2 bg-yellow-600 rounded-full"></span>
                                        <span class="text-sm font-medium text-yellow-700">Pendiente</span>
                                    </span>
                            @else
                                <span class="inline-flex items-center gap-1.5">
                                        <span class="h-2 w-2 bg-red-600 rounded-full"></span>
                                        <span class="text-sm font-medium text-red-700">Cancelado</span>
                                    </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <span class="material-symbols-outlined text-5xl mb-3">search_off</span>
                                <p class="text-lg font-medium">No se encontraron resultados</p>
                                <p class="text-sm">Intenta ajustar los filtros de búsqueda</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-gray-500">
            <div class="text-xgray-light font-medium">
                Mostrando {{ $credentials->count() }} de {{ $credentials->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$credentials" />
            </div>
        </div>
    </div>
</div>
