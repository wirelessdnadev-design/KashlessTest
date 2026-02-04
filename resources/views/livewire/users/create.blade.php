<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">CREAR USUARIO</h1>
        <p class="text-xgray-light mb-4">Crea un usuario</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        @if(session()->has('message'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit.prevent="save" class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                <div>
                    <x-label for="name" value="Nombre" class="mb-1" />
                    <x-input type="text" id="name" wire:model.defer="name" placeholder="Sebastián Abreu" maxlength="255"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                    @error('name') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="complex_id" value="Complejo" class="mb-1" />
                    <select wire:model.live="complex_id"
                            id="complex_id"
                            {{ $userScopeLevel !== 'none' ? 'disabled' : '' }}
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm {{ $userScopeLevel !== 'none' ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                        <option value="">Selecciona un complejo</option>
                        @foreach($complexes as $complex)
                            <option value="{{ $complex->id }}">{{ $complex->name }}</option>
                        @endforeach
                    </select>
                    @error('complex_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="password" value="Contraseña" class="mb-1" />
                    <x-input type="password" id="password" wire:model.defer="password" placeholder="************"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                             autocomplete="new-password" />
                    @error('password') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="password_confirmation" value="Confirmar Contraseña" class="mb-1" />
                    <x-input type="password" id="password_confirmation" wire:model.defer="password_confirmation" placeholder="************"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                             autocomplete="new-password" />
                    @error('password_confirmation') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                @if($scopeLevel === 'business_unit')
                    <div>
                        <x-label for="business_unit_id" value="Unidad de negocio" class="mb-1" />
                        <select wire:model.defer="business_unit_id"
                                id="business_unit_id"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona una unidad de negocio</option>
                            @foreach($businessUnits as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        @error('business_unit_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                @endif
                @if($scopeLevel === 'concession')
                    <div>
                        <x-label for="concession_id" value="Concesión" class="mb-1" />
                        <select wire:model.defer="concession_id"
                                id="concession_id"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona una concesión</option>
                            @foreach($concessions as $concession)
                                <option value="{{ $concession->id }}">{{ $concession->name }}</option>
                            @endforeach
                        </select>
                        @error('concession_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                @endif
                <div>
                    <x-label for="phone" value="Número de teléfono" class="mb-1" />
                    <x-input wire:model="phone" type="text" id="phone" placeholder="664123200" maxlength="11" pattern="[0-9]*"
                             inputmode="numeric"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                             oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                    @error('phone') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="email" value="Correo electrónico" class="mb-1" />
                    <x-input type="email" id="email" wire:model.defer="email" placeholder="usuario@xolos.com.mx"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                    @error('email') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="role_id" value="Rol" class="mb-1" />
                    <select wire:model.live="role_id"
                            id="role_id"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                        <option value="">Selecciona un rol</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center mt-4">
                    <x-label for="is_active" value="Estado" class="mr-4" />
                    <button type="button" wire:click="$set('is_active', !is_active)" class="relative inline-flex h-6 w-11 border-2 border-transparent items-center rounded-full cursor-pointer transition-colors {{ $is_active ? 'bg-xgreen' : 'bg-xgray-light' }}">
                        <span class="sr-only">Activo</span>
                        <span class="inline-block h-4 w-4 rounded-full bg-xwhite shadow transform transition-transform {{ $is_active ? 'translate-x-5' : '' }}"></span>
                    </button>
                    <span class="ml-3 text-sm font-medium">{{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                </div>
            </div>
            <div class="lg:col-span-2 flex justify-end space-x-6">
                <a href="{{ route('users.index') }}"
                   class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50">
                    CANCELAR
                </a>
                <button type="submit"
                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
