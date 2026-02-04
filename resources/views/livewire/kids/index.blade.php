<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">NIÑOS</h1>
        <p class="text-xgray-light">Lista de niños registrados</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_business_unit" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Unidad de negocio</option>
                    @foreach($businessUnits as $businessUnit)
                        <option value="{{ $businessUnit->id }}">{{ $businessUnit->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_group" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Grupo</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_type" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[120px] border-gray-300">
                    <option value="">Tipo</option>
                    <option value="ALUMNO">Alumno</option>
                    <option value="JUGADOR">Jugador</option>
                </select>

                <select wire:model.live="filter_gender" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[120px] border-gray-300">
                    <option value="">Género</option>
                    <option value="F">Femenino</option>
                    <option value="M">Masculino</option>
                </select>

                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[120px] border-gray-300">
                    <option value="">Estado</option>
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>

                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Buscar por nombre..."
                       class="border rounded px-3 py-2 text-sm min-w-[200px] border-gray-300" />

                @if($search || $filter_business_unit || $filter_group || $filter_type || $filter_gender || $filter_status !== '')
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>

            <div class="flex gap-2">
                @can('create', App\Models\Kid::class)
                    <a href="{{ route('kids.create') }}" class="bg-xblack text-white px-4 py-2 rounded-lg hover:bg-xgray transition">
                        Crear
                    </a>
                @endcan
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Edad</th>
                    <th class="py-2 px-4">Género</th>
                    <th class="py-2 px-4">Tipo</th>
                    <th class="py-2 px-4">Grupo</th>
                    <th class="py-2 px-4">Cliente</th>
                    <th class="py-2 px-4">U. Negocio</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($kids as $kid)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-xblack">{{ $kid->full_name }}</td>
                        <td class="py-2 px-4">{{ $kid->age }} años</td>
                        <td class="py-2 px-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $kid->gender === 'F' ? 'bg-pink-100 text-pink-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $kid->gender === 'F' ? 'Femenino' : 'Masculino' }}
                                </span>
                        </td>
                        <td class="py-2 px-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium">
                                    {{ $kid->type }}
                                </span>
                        </td>
                        <td class="py-2 px-4">{{ $kid->groupRelation->name ?? '-' }}</td>
                        <td class="py-2 px-4 truncate max-w-[150px]">{{ $kid->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $kid->businessUnit->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                                <span class="flex items-center">
                                    <span class="h-2 w-2 rounded-full mr-1 {{ $kid->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                    {{ $kid->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                        </td>
                        <td class="py-2 text-center flex gap-1">
                            @can('update', $kid)
                                <a  href="{{ route('kids.edit', $kid->id) }}" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                                <a href="{{ route('kids.show', $kid->id) }}" title="Ver detalle" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">visibility</span>
                                </a>
                                @can('deactivate', $kid)
                                    @if($kid->is_active)
                                        <a wire:click="confirmDeactivate('{{ $kid->id }}')"
                                           class="text-xred-600 hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                            <span class="material-symbols-outlined">close</span>
                                        </a>
                                    @else
                                        <a
                                            class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                            <span class="material-symbols-outlined">close</span>
                                        </a>
                                    @endif
                                @endcan
                        </td>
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
            <div class="text-black">Mostrando {{ $kids->count() }} de {{ $kids->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$kids" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar a {{ $kid->full_name }} ?</p>

                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-xred text-white rounded hover:bg-xred-600">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
