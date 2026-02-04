
<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">ROLES</h1>
        <p class="text-gray-500">Lista de roles</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-end items-center mb-4">
            @can('create' , App\Models\Role::class)
                <div class="flex items-center gap-4">
                    <a href="{{ route('roles.create') }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                        Crear
                    </a>
                </div>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($roles as $role)
                    <tr class="border-b hover:bg-gray-50 text-gray-700 border-gray-300">
                        <td class="py-2 px-4 font-semibold text-black">{{ $role->name }}</td>
                        <td class="py-2 px-4">
                            @if ($role->is_active)
                                <span class="flex items-center">
                                    <span class="h-2 w-2 bg-green-600 rounded-full mr-1"></span> Activo
                                </span>
                            @else
                                <span class="flex items-center">
                                    <span class="h-2 w-2 bg-red-600 rounded-full mr-1"></span> Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            @can('update', $role)
                            <a href="{{ route('roles.edit', $role->id) }}" class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @endcan
                            @can('deactivate', $role)
                                @if($role->is_active)
                                    <a wire:click="confirmDeactivate('{{ $role->id }}')"
                                       class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @else
                                    <a
                                        class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-black">Mostrando {{ $roles->count() }} de {{ $roles->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$roles" />
            </div>
        </div>
        @if($confirmingDeactivate)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-96">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">
                        ¿Est&aacute;s seguro de que deseas desactivar el rol
                        <strong>{{ $roleToDeactivate?->name }}</strong>?
                    </p>
                    <div class="flex justify-end space-x-6">
                        <button wire:click="$set('confirmingDeactivate', false)"
                                class="px-4 py-2 border rounded hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button wire:click="deactivate"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
