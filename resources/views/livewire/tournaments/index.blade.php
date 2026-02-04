<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">TORNEOS</h1>
        <p class="text-xgray-light">Lista de torneos registrados</p>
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

                <select wire:model.live="filter_category" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_type" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los tipos</option>
                    <option value="INTERNO">Interno</option>
                    <option value="EXTERNO">Externo</option>
                </select>

                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los estados</option>
                    <option value="PENDIENTE">Pendiente</option>
                    <option value="ACTIVO">Activo</option>
                    <option value="FINALIZADO">Finalizado</option>
                    <option value="CANCELADO">Cancelado</option>
                </select>

                <select wire:model.live="filter_payment_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Estado de pago</option>
                    <option value="paid">Pagado</option>
                    <option value="unpaid">No pagado</option>
                </select>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha inicio desde</label>
                    <input type="date"
                           wire:model.live="filter_date_from"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha inicio hasta</label>
                    <input type="date"
                           wire:model.live="filter_date_to"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                @if($filter_customer || $filter_category || $filter_type || $filter_status || $filter_payment_status || $filter_date_from || $filter_date_to)
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>
            @can('create', App\Models\Tournament::class)
                <a href="{{ route('tournaments.create') }}"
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
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Cliente</th>
                    <th class="py-2 px-4">Categoría</th>
                    <th class="py-2 px-4">Tipo</th>
                    <th class="py-2 px-4">Fechas</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Pago</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($tournaments as $tournament)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">
                            {{ $tournament->name }}
                        </td>
                        <td class="py-2 px-4">{{ $tournament->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $tournament->category->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $tournament->type === 'INTERNO' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $tournament->type }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            @if($tournament->start_date)
                                <div class="text-xs">
                                    <div>{{ $tournament->start_date->format('d/m/Y') }}</div>
                                    @if($tournament->end_date)
                                        <div class="text-gray-500">{{ $tournament->end_date->format('d/m/Y') }}</div>
                                    @endif
                                </div>
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $tournament->status === 'PENDIENTE' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $tournament->status === 'ACTIVO' ? 'bg-green-100 text-xgreen' : '' }}
                                {{ $tournament->status === 'FINALIZADO' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $tournament->status === 'CANCELADO' ? 'bg-red-100 text-xred-800' : '' }}">
                                {{ $tournament->status }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            @if($tournament->service_sale_id)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    PAGADO
                                </span>
                            @elseif($tournament->type == 'INTERNO')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    N/A
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    NO PAGADO
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-7">
                            @can('update', $tournament)
                                <a href="{{ route('tournaments.edit', $tournament->id) }}" title="Editar" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            {{--@can('tournaments.manage-matches', $tournament)--}}
                                <a href="{{ route('tournament-matches.index', $tournament) }}" title="Jornadas" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">calendar_month</span>
                                </a>
                            {{--@endcan--}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-xgray-light py-4">
                            No hay torneos registrados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $tournaments->count() }} de {{ $tournaments->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$tournaments" />
            </div>
        </div>
    </div>
</div>
