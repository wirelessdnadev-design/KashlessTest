<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">MODIFICAR UNIDAD DE NEGOCIO</h1>
        <p class="text-gray-500">Modificaci&oacute;n de unidad de negocio</p>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="update">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">

                    <div>
                        <x-label for="name" value="Nombre" />
                        <x-input type="text" wire:model.defer="name" placeholder="CIX TIJUANA"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                           focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"/>
                        @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="business_type_id" value="Tipo de Negocio" />
                        <select wire:model.defer="business_type_id"
                                class="mt-1 block w-full text-gray-700 px-3 py-2 border border-gray-300 rounded-md shadow-sm
                            focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                            <option value="">Seleccionar...</option>
                            @foreach ($businessTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                        @error('business_type_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="store_number" value="Número de local"/>
                        <x-input type="text" wire:model.defer="store_number" placeholder="1"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                               focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"/>
                        @error('store_number') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="is_active" value="Estado" />
                        <div class="mt-2 flex items-center">
                            <button type="button" wire:click="$toggle('is_active')"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200
                                {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200
                            {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                            <span
                                class="ml-3 text-sm font-medium {{ $is_active ? 'text-green-700' : 'text-gray-500' }}">
                            {{ $is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                        </div>
                    </div>

                    <div>
                        <x-label for="phone"  value="Número de Teléfono" />
                        <x-input wire:model="phone" type="text" placeholder="664123200" maxlength="11" pattern="[0-9]*"
                               inputmode="numeric"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none
                               focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                        @error('phone') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col items-start justify-start lg:row-span-3 h-full">
                        <x-label for="logo" value="Imagen"/>
                        <div class="w-full h-160 flex flex-col justify-center items-center border-2 border-dashed
                                    border-gray-300 rounded-md bg-gray-50 relative overflow-hidden">
                            @if($logo)
                                <img src="{{ $logo->temporaryUrl() }}" class="h-24 mb-2 object-contain"
                                     alt="Logo Preview">
                            @elseif($currentLogoUrl)
                                <img src="{{ Storage::url($currentLogoUrl) }}"
                                     class="h-24 mb-2 object-contain" alt="Logo Actual">
                            @else
                                <!-- Icono + texto -->
                                <div class="flex flex-col items-center justify-center text-center">
                                    <span
                                        class="material-symbols-outlined text-3xl text-gray-400 mb-2">add_photo_alternate</span>
                                    <span>
                                        <span class="text-red-500 font-semibold">subir un archivo</span>
                                        <span class="text-gray-700"> o arrastre y suelte un archivo</span>
                                    </span>
                                    <span class="text-xs text-gray-400 mt-1">.JPG, .PNG 2 MB max</span>
                                </div>
                            @endif

                            <input id="logo" type="file" wire:model="logo"
                                   class="absolute inset-0 opacity-0 cursor-pointer"/>
                        </div>

                        @if($logo)
                            <button type="button"
                                    wire:click="removeLogo"
                                    class="mt-3 inline-flex w-full items-center justify-center bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50" >
                                ELIMINAR IMAGEN
                            </button>
                        @endif

                        @error('logo')
                        <span class="text-red-600 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <x-label for="email" value="Correo" />
                        <x-input type="email" wire:model.defer="email" placeholder="example@mail.com"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                           focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm" />
                        @error('email') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="complex_id" value="Complejo" />
                        <select wire:model.defer="complex_id"
                                {{ $userScopeLevel !== 'none' ? 'disabled' : '' }}
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm {{ $userScopeLevel !== 'none' ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                            <option value="">Seleccionar...</option>
                            @foreach ($complexes as $complex)
                                <option value="{{ $complex->id }}">{{ $complex->name }}</option>
                            @endforeach
                        </select>
                        @error('complex_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <div class="flex justify-end pt-8">
                <a href="{{ route('business-unit.index') }}"
                   class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold
               text-red-500 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm
                    font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
