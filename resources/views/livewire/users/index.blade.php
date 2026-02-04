<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">USUARIOS</h1>
        <p class="text-xgray-light">Lista de usuarios</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_role" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Rol</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filter_complex" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Complejo</option>
                    @foreach($complexes as $complex)
                        <option value="{{ $complex->id }}">{{ $complex->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Activo / Inactivo</option>
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
                <input type="text" wire:model.live="search" placeholder="Búsqueda"
                       class="border rounded px-3 py-2 text-sm min-w-[180px] border-gray-300"  />
            </div>
            @can('create',App\Models\UserProfile::class)
                <a href="{{ route('users.create') }}" class="bg-xblack text-white px-4 py-2 rounded-lg hover:bg-xgray transition ">
                    Crear
                </a>
            @endcan
            @if (session('error'))
                <div class="bg-red-100 text-xred-700 p-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Nº Tel&eacute;fono</th>
                    <th class="py-2 px-4">Correo</th>
                    <th class="py-2 px-4">Rol</th>
                    <th class="py-2 px-4">Complejo</th>
                    <th class="py-2 px-4">U. Negocio</th>
                    <th class="py-2 px-4">Concesi&oacute;n</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $user->name }}</td>
                        <td class="py-2 px-4">{{ $user->userProfile->phone ?? '-' }}</td>
                        <td class="py-2 px-4 truncate max-w-[150px]">{{ $user->email }}</td>
                        <td class="py-2 px-4">{{ $user->userProfile->role->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $user->userProfile->complex->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $user->userProfile->businessUnit->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $user->userProfile->concession->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            @if ($user->userProfile && $user->userProfile->is_active)
                                <span class="flex items-center ">
                                    <span class="h-2 w-2 bg-green-600 rounded-full mr-1 "></span> Activo
                                </span>
                            @else
                                <span class="flex items-center">
                                    <span class="h-2 w-2 bg-red-600 rounded-full mr-1"></span> Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            @can('update', $user->userProfile)
                                <a href="{{ route('users.edit', $user->id) }}" class="text-black hover:text-gray-700">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            @can('deactivate', $user->userProfile)
                                @if($user->userProfile && $user->userProfile->is_active)
                                    <a wire:click="confirmDeactivate('{{ $user->id }}')"
                                       class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a
                                        class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200 disabled">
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
            <div class="text-black">Mostrando {{ $users->count() }} de {{ $users->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$users" />
            </div>
        </div>
        @if($confirmingDeactivate)
            <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-96">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar este usuario
                        <strong>{{ $userToDeactivate?->name }}</strong>?
                    </p>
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
</div>
