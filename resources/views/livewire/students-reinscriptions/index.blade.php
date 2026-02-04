<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">REINSCRIPCIONES</h1>
        <p class="text-xgray-light">Administración de reinscripciones de alumnos</p>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 my-6">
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
            <p class="text-gray-500 text-sm">Total Recaudado</p>
            <p class="text-2xl font-bold text-blue-600">${{ number_format($stats['total_amount'], 2) }}</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <!-- Filtros -->
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_year" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[120px] border-gray-300">
                    <option value="">Año</option>
                    @for($year = now()->year; $year >= 2024; $year--)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endfor
                </select>

                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Estado</option>
                    <option value="PENDIENTE">Pendiente</option>
                    <option value="PAGADO">Pagado</option>
                </select>

                <select wire:model.live="filter_business_unit" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Unidad de negocio</option>
                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>

                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Buscar alumno..."
                       class="border rounded px-3 py-2 text-sm min-w-[200px] border-gray-300" />

                @if($search || $filter_year || $filter_status || $filter_business_unit)
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>

        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Alumno</th>
                    <th class="py-2 px-4">Tutor</th>
                    <th class="py-2 px-4">Año</th>
                    <th class="py-2 px-4">Monto</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Vencimiento</th>
                    <th class="py-2 px-4">Fecha Pago</th>
                    <th class="py-2 px-4">U. Negocio</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reinscriptions as $reinscription)
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                        <td class="py-2 px-4 font-semibold text-black">{{ $reinscription->kid->full_name }}</td>
                        <td class="py-2 px-4">{{ $reinscription->kid->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $reinscription->year }}</td>
                        <td class="py-2 px-4">${{ number_format($reinscription->amount, 2) }}</td>
                        <td class="py-2 px-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    {{ $reinscription->status === 'PAGADO' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ $reinscription->status }}
                                </span>
                        </td>
                        <td class="py-2 px-4">{{ $reinscription->expires_at->format('d/m/Y') }}</td>
                        <td class="py-2 px-4">{{ $reinscription->paid_at?->format('d/m/Y') ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $reinscription->kid->businessUnit->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-black">Mostrando {{ $reinscriptions->count() }} de {{ $reinscriptions->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$reinscriptions" />
            </div>
        </div>
    </div>
</div>
