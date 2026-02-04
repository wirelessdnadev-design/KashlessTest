<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">CREAR CONCESI&Oacute;N</h1>
        <p class="text-gray-500">Crea una concesión</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 relative">
                <div class="space-y-6">
                    <div>
                        <x-label for="name" value="Nombre" />
                        <x-input
                            wire:model="name"
                            type="text"
                            placeholder="Oveja Negra"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                        />
                        @error('name') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="store_number" value="Número de local" />
                        <x-input
                            wire:model="store_number"
                            type="text"
                            placeholder="123" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            maxlength="8"
                            pattern="^[1-9][0-9]{0,7}$"
                            title="Ingrese un número positivo de 1 a 8 dígitos"
                            oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 8) this.value = this.value.slice(0,8);"
                        />
                        @error('store_number') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="phone" value="Número de teléfono" />
                        <x-input
                            wire:model="phone"
                            type="text"
                            placeholder="6641232000"
                            maxlength="10"
                            pattern="[0-9]*"
                            inputmode="numeric"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        />
                        @error('phone')
                        <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <x-label for="complex_id" value="Complejo" />
                        <div class="relative">
                            <select wire:model="complex_id"
                                    {{ $userScopeLevel !== 'none' ? 'disabled' : '' }}
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm {{ $userScopeLevel !== 'none' ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                <option value="">Selecciona un recinto</option>
                                @foreach($complexes as $complex)
                                    <option value="{{ $complex->id }}">{{ $complex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('complex_id') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <x-label for="concession_type_id" value="Tipo de concesión" />
                        <div class="relative">
                            <select
                                wire:model="concession_type_id"
                                class="mt-1 block w-full text-gray-700 px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            >
                                <option value="">Selecciona una concesi&oacute;n</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('concession_type_id') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="is_active" value="Estado" />
                        <div class="mt-2 flex items-center">
                            <button type="button" wire:click="$toggle('is_active')"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                            <span class="text-sm font-medium ml-3 {{ $is_active ? 'text-green-700' : 'text-gray-500' }}">
                                {{ $is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <x-label for="logo" value="Imagen"/>
                        <div
                            class="w-full h-140 flex flex-col justify-center items-center border-2 border-dashed border-gray-300 rounded-md bg-gray-50 relative overflow-hidden">
                            @if($logo_url)
                                <!-- Vista previa (centrada y contenida) -->
                                <img src="{{ $logo_url->temporaryUrl() }}"
                                     class="object-contain max-h-32"
                                     alt="Logo Preview">
                            @else
                                <!-- Icono + texto -->
                                <div class="flex flex-col items-center justify-center text-center">
                                    <span class="material-symbols-outlined text-3xl text-gray-400 mb-2">add_photo_alternate</span>
                                    <span>
                                        <span class="text-red-500 font-semibold">subir un archivo</span>
                                        <span class="text-gray-700"> o arrastre y suelte un archivo</span>
                                    </span>
                                    <span class="text-xs text-gray-400 mt-1">.JPG, .PNG 2 MB max</span>
                                </div>
                            @endif

                            <input id="logo" type="file" wire:model="logo_url"
                                   class="absolute inset-0 opacity-0 cursor-pointer"/>
                        </div>

                        <!-- Botón "Quitar imagen" debajo -->
                        @if($logo_url)
                            <button type="button" wire:click="removeLogo"
                                    class="mt-3 inline-flex w-full items-center justify-center bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50" >
                                ELIMINAR IMAGEN
                            </button>
                        @endif

                        @error('logo_url')
                        <span class="text-red-600 text-sm mt-2">{{ $message }}</span>
                        @enderror
                        {{--<label class="block text-sm font-medium text-gray-900 mb-2">Logo</label>

                        @if (!$logo_url)
                            <label for="logo-upload"
                                   class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-gray-400 transition-all cursor-pointer block">
                                <div class="flex flex-col items-center">
                                    <span class="material-symbols-outlined text-gray-400 mb-3" style="font-size: 48px;">
                                        image
                                    </span>
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold text-gray-900">Subir un archivo</span>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG 5 MB máx</p>
                                </div>
                            </label>
                            <input
                                type="file"
                                id="logo-upload"
                                wire:model="logo_url"
                                class="hidden"
                                accept="image/jpeg,image/png,image/jpg"
                            />
                        @else
                            <div class="space-y-3">
                                <div class="border-2 border-gray-300 rounded-lg p-4 bg-gray-50">
                                    @if($logo_url)
                                        <img src="{{ $logo_url->temporaryUrl() }}" alt="Preview"
                                             class="max-h-48 mx-auto rounded-lg object-contain">
                                    @endif
                                </div>

                                <div wire:loading wire:target="logo_url"
                                     class="text-sm text-gray-600 text-center flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined animate-spin">refresh</span>
                                    Subiendo imagen...
                                </div>

                                <button
                                    type="button"
                                    wire:click="removeLogo"
                                    wire:loading.attr="disabled"
                                    wire:target="removeLogo"
                                    class="w-full px-4 py-2.5 border-2 border-red-500 text-red-500 rounded-lg font-medium hover:bg-red-500 hover:text-white transition-colors duration-200 flex items-center justify-center gap-2 disabled:opacity-50"
                                >
                                    <span class="material-symbols-outlined" wire:loading.remove
                                          wire:target="removeLogo">delete</span>
                                    <span class="material-symbols-outlined animate-spin" wire:loading
                                          wire:target="removeLogo">refresh</span>
                                    <span wire:loading.remove wire:target="removeLogo">Eliminar imagen</span>
                                    <span wire:loading wire:target="removeLogo">Eliminando...</span>
                                </button>
                            </div>
                        @endif

                        @error('logo_url') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror--}}
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8 ">
                <a
                    href="{{ route('concessions.index') }}"
                    wire:navigate
                    class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50 focus:outline-none"
                >
                    CANCELAR
                </a>
                <button
                    type="submit"
                    class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="save">GUARDAR</span>
                </button>
            </div>
        </form>
    </div>
</div>
