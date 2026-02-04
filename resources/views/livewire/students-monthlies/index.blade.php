<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">MENSUALIDADES</h1>
        <p class="text-xgray-light">Administración de mensualidades de alumnos</p>
    </div>

    @if(session()->has('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded mt-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded mt-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Estadísticas -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4 my-6">
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Total</p>
            <p class="text-2xl font-bold">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Pendientes</p>
            <p class="text-2xl font-bold text-orange-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Pagadas</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['paid'] }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Vencidas</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['expired'] }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Total Recaudado</p>
            <p class="text-xl font-bold text-blue-600">${{ number_format($stats['total_amount'], 2) }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Por Cobrar</p>
            <p class="text-xl font-bold text-purple-600">${{ number_format($stats['pending_amount'], 2) }}</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <!-- Filtros -->
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <input
                    type="month"
                    wire:model.live="filter_period"
                    class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300"
                />

                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Estado</option>
                    <option value="PENDIENTE">Pendiente</option>
                    <option value="PAGADO">Pagado</option>
                    <option value="VENCIDA">Vencida</option>
                </select>

                <select wire:model.live="filter_business_unit" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Unidad de negocio</option>
                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_group" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Grupo</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>

                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Buscar alumno..."
                       class="border rounded px-3 py-2 text-sm min-w-[200px] border-gray-300" />

                @if($search || $filter_period || $filter_status || $filter_business_unit || $filter_group)
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>

            <div class="flex gap-2">
                <button
                    wire:click="markAsExpired"
                    wire:confirm="¿Estás seguro de marcar todas las mensualidades vencidas?"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm"
                >
                    Marcar Vencidas
                </button>
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Alumno</th>
                    <th class="py-2 px-4">Tutor</th>
                    <th class="py-2 px-4">Grupo</th>
                    <th class="py-2 px-4">Periodo</th>
                    <th class="py-2 px-4">Monto</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Vencimiento</th>
                    <th class="py-2 px-4">Fecha Pago</th>
                    <th class="py-2 px-4">U. Negocio</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($monthlies as $monthly)
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                        <td class="py-2 px-4 font-semibold text-black">{{ $monthly->kid->full_name }}</td>
                        <td class="py-2 px-4">{{ $monthly->kid->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $monthly->group->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $monthly->period)->format('M Y') }}
                        </td>
                        <td class="py-2 px-4">${{ number_format($monthly->amount, 2) }}</td>
                        <td class="py-2 px-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    @if($monthly->status === 'PAGADO') bg-green-100 text-green-800
                                    @elseif($monthly->status === 'VENCIDA') bg-red-100 text-red-800
                                    @else bg-orange-100 text-orange-800
                                    @endif">
                                    {{ $monthly->status }}
                                </span>
                        </td>
                        <td class="py-2 px-4 {{ $monthly->expires_at < now() && $monthly->status === 'PENDIENTE' ? 'text-red-600 font-semibold' : '' }}">
                            {{ $monthly->expires_at->format('d/m/Y') }}
                        </td>
                        <td class="py-2 px-4">{{ $monthly->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $monthly->kid->businessUnit->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-black">Mostrando {{ $monthlies->count() }} de {{ $monthlies->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$monthlies" />
            </div>
        </div>
    </div>
</div>
