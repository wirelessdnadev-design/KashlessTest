<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">MODIFICAR ROL</h1>
    </div>
    <div class="bg-white rounded-xl shadow-md p-8 m-8">
        <form wire:submit.prevent="save" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 items-center mb-6">
                <div>
                    <x-label for="name" value="Nombre" class="mb-1" />
                    <x-input type="text" id="name" wire:model.defer="name" placeholder="Admin TI"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black
                             focus:border-black sm:text-sm" />
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="is_active" value="Estado" class="mb-1" />
                    <div class="flex items-center space-x-3 mt-1">
                        <button type="button" wire:click="$set('is_active', !$wire.is_active)"
                                class="relative inline-flex h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors duration-200
                    {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                            <span class="sr-only">Estado</span>
                            <span class="inline-block h-5 w-5 rounded-full bg-white shadow transform transition-transform duration-200
                    {{ $is_active ? 'translate-x-5' : '' }}">
                </span>
                        </button>
                        <span class="text-sm font-medium text-gray-900">{{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                    </div>
                </div>
                <div class="flex flex-col mb-6">
                    <x-label for="scope_level" value="Nivel de acceso" class="mb-2" />
                    <select wire:model="scope_level"
                            id="scope_level"
                            class="border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="none">Acceso completo (sin restricciones)</option>
                        <option value="complex">Solo datos de su complejo</option>
                        <option value="business_unit">Solo datos de su unidad de negocio</option>
                        <option value="concession">Solo datos de su concesión</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Selecciona el nivel de acceso que tendrán los usuarios de este rol.
                    </p>
                </div>
                <div class="col-span-2 flex justify-end space-x-6">
                    <a href="{{ route('roles.index') }}"
                       class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50">
                        CANCELAR
                    </a>
                    <button type="submit"
                            class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white
                                  bg-black hover:bg-gray-800">
                        GUARDAR
                    </button>
                </div>
            </div>
            @if($this->hasUserPermissions())
            <div class="border border-gray-200 rounded-xl p-6 bg-white shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-1 text-sm uppercase tracking-wide">
                        Tipos de usuario
                    </h3>
                    <p class="text-xs text-gray-500 mb-4">
                        Selecciona los roles de usuario que este rol podr&aacute; crear, modificar o desactivar,
                        seg&uacute;n los permisos activados en el m&oacute;dulo de Usuarios.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @foreach($roles as $role)
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-700">{{ $role->name }}</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox"
                                           wire:model="assignableRoles"
                                           value="{{ $role->id }}"
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-300 peer-checked:bg-green-500
                                                after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                                after:shadow-md peer-checked:after:translate-x-full peer-checked:after:border-white">
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                @foreach($permissionGroups as $module => $permissions)
                    <div class="border border-gray-200 rounded-xl p-6 bg-white shadow-sm">
                        <h3 class="font-bold text-gray-900 mb-1 text-sm uppercase tracking-wide">
                            {{ $moduleLabels[$module] ?? strtoupper($module) }}
                        </h3>
                        <p class="text-xs text-gray-500 mb-4">
                            Permisos sobre {{ strtolower($moduleLabels[$module] ?? $module) }}
                        </p>

                        <div class="space-y-3">
                            @foreach($permissions as $permission)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-700">
                                        {{ ucfirst(str_replace(['create', 'update', 'deactivate','delete','send','students_payments', 'service_sales','organizer_tournament_payments'],
                                            ['Crear', 'Modificar', 'Desactivar', 'Eliminar', 'Enviar', 'Pagos de alumnos','Ventas de servicios', 'Pagos organizadora de torneos'],
                                            explode('.', $permission->name)[1])) }}
                                    </span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox"
                                               wire:model.live="selectedPermissions"
                                               value="{{ $permission->id }}"
                                               class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-300 peer-checked:bg-green-500
                                                    after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                                    after:shadow-md peer-checked:after:translate-x-full peer-checked:after:border-white">
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

        </form>
    </div>
</div>
