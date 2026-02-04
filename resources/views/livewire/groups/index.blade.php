<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">GRUPOS</h1>
        <p class="text-xgray-light">Lista de grupos deportivos</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_category" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todas las categorías</option>
                    @foreach($sportsCategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            @can('create', App\Models\Group::class)
                <a href="{{ route('groups.create') }}"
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
                    <th class="py-2 px-4">Categoría</th>
                    <th class="py-2 px-4">Entrenador</th>
                    <th class="py-2 px-4">Capacidad</th>
                    <th class="py-2 px-4">Horario</th>
                    <th class="py-2 px-4">Días</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($groups as $group)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $group->name }}</td>
                        <td class="py-2 px-4">{{ $group->category->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $group->coach->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $group->max_capacity }}</td>
                        <td class="py-2 px-4">
                            {{ \Carbon\Carbon::parse($group->start_time)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($group->end_time)->format('H:i') }}
                        </td>
                        <td class="py-2 px-4">
                            <span class="text-xs">
                                {{ is_array($group->training_days) ? implode(', ', $group->training_days) : '-' }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            <span class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $group->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                {{ $group->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-2 px-7">
                            @can('update', $group)
                                <a href="{{ route('groups.edit', $group->id) }}" title="Editar" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            @can('deactivate', $group)
                                @if($group->is_active)
                                    <a wire:click="confirmDeactivate('{{ $group->id }}')"
                                       class="text-xred-600 hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-xgray-light py-4">
                            No hay grupos registrados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $groups->count() }} de {{ $groups->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$groups" />
            </div>
        </div>
    </div>

    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivación</h2>
                <p class="mb-6">¿Estás seguro de que deseas desactivar este grupo?</p>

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
