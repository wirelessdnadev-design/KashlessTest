<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">RENTAS DE CANCHAS</h1>
        <p class="text-xgray-light">Lista de rentas programadas</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_customer" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los clientes</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->full_name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_playing_field" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todas las canchas</option>
                    @foreach($playingFields as $field)
                        <option value="{{ $field->id }}">{{ $field->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los estados</option>
                    <option value="PENDIENTE">Pendiente</option>
                    <option value="PROGRAMADO">Programado</option>
                    <option value="COMPLETADO">Completado</option>
                    <option value="CANCELADO">Cancelado</option>
                </select>

                <select wire:model.live="filter_payment_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Estado de pago</option>
                    <option value="paid">Pagada</option>
                    <option value="unpaid">No pagada</option>
                </select>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha desde</label>
                    <input type="date"
                           wire:model.live="filter_date_from"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha hasta</label>
                    <input type="date"
                           wire:model.live="filter_date_to"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                @if($filter_customer || $filter_playing_field || $filter_status || $filter_payment_status || $filter_date_from || $filter_date_to !== '')
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>
            @can('create', App\Models\FieldRental::class)
                <a href="{{ route('field-rentals.create') }}"
                   class="bg-black text-xwhite px-4 py-2 rounded-lg hover:bg-xgray">Crear</a>
            @endcan
        </div>

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Fecha</th>
                    <th class="py-2 px-4">Cliente</th>
                    <th class="py-2 px-4">Horario</th>
                    <th class="py-2 px-4">Cancha</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Pago</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($rentals as $rental)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">
                            {{ $rental->date->format('d/m/Y') }}
                        </td>
                        <td class="py-2 px-4">{{ $rental->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            {{ \Carbon\Carbon::parse($rental->start_time)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($rental->end_time)->format('H:i') }}
                        </td>
                        <td class="py-2 px-4">{{ $rental->playingField->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $rental->status === 'PENDIENTE' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $rental->status === 'PROGRAMADO' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $rental->status === 'COMPLETADO' ? 'bg-green-100 text-xgreen' : '' }}
                                {{ $rental->status === 'CANCELADO' ? 'bg-red-100 text-xred-800' : '' }}">
                                {{ $rental->status }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            @if($rental->service_sale_id)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    PAGADA
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    NO PAGADA
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-7">
                            @can('update', $rental)
                                <a href="{{ route('field-rentals.edit', $rental->id) }}" title="Editar" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-xgray-light py-4">
                            No hay rentas registradas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $rentals->count() }} de {{ $rentals->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$rentals" />
            </div>
        </div>
    </div>
</div>
