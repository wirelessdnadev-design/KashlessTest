<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">MODIFICAR COMPLEJO</h1>
        <p class="text-gray-500 mb-4">Modificar los datos del complejo</p>
    </div>

    <div class="bg-xwhite rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="update" class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-6">
            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                <div>
                    <x-label for="name" value="Nombre" class="mb-1" />
                    <x-input
                        type="text"
                        id="name"
                        wire:model="name"
                        placeholder="Estadio Caliente"
                        :disabled="$onlyTaxEditable"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('name') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="phone" value="Número de teléfono" class="mb-1" />
                    <x-input
                        wire:model="phone"
                        type="text"
                        id="phone"
                        placeholder="664123200"
                        maxlength="11"
                        pattern="[0-9]*"
                        inputmode="numeric"
                        :disabled="$onlyTaxEditable"
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-xblack focus:border-xblack sm:text-sm"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    />
                    @error('phone') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="address" value="Dirección" class="mb-1" />
                    <x-input
                        type="text"
                        id="address"
                        wire:model="address"
                        placeholder="Avenida 123, La luz, Tijuana B.C."
                        :disabled="$onlyTaxEditable"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('address') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="email" value="Correo electrónico" class="mb-1" />
                    <x-input
                        type="email"
                        id="email"
                        wire:model="email"
                        placeholder="estadio.caliente@xolos.com.mx"
                        :disabled="$onlyTaxEditable"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('email') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="tax" value="IVA" class="mb-1" />
                    <x-input
                        type="number"
                        id="tax"
                        min="1"
                        max="999"
                        wire:model="tax"
                        placeholder="8%"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('tax') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                @unless($onlyTaxEditable)
                    <div class="flex items-center mt-7">
                        <x-label for="is_active" value="Estado" class="mr-4" />
                        <button
                            type="button"
                            wire:click="toggleActive"
                            class="relative inline-flex h-6 w-11 border-2 border-transparent rounded-full transition-colors items-center {{ $is_active ? 'bg-xgreen' : 'bg-gray-300' }}">
                            <span class="inline-block h-4 w-4 rounded-full bg-xwhite shadow transform transition-transform {{ $is_active ? 'translate-x-5' : '' }}"></span>
                        </button>
                        <span class="ml-3 text-sm font-medium text-xgray">{{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                        @error('tax') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                @endunless
            </div>

            <div class="flex flex-col items-start justify-start lg:row-span-3 h-full">
                <x-label for="logo" value="Imagen" class="mb-1" />

                @unless($onlyTaxEditable)
                    <div
                        class="w-full h-[170px] flex flex-col justify-center items-center border-2 border-dashed border-gray-300 rounded-md bg-gray-50 relative overflow-hidden">
                        @if($logo)
                            <img src="{{ $logo->temporaryUrl() }}" class="h-24 mb-2 object-contain" alt="Logo Preview">
                        @elseif($complex->logo_url && Storage::disk('public')->exists($complex->logo_url))
                            <img src="{{ asset('storage/' . $complex->logo_url) }}" class="h-24 mb-2 object-contain" alt="Logo Actual">
                        @else
                            <div class="flex flex-col items-center justify-center text-center">
                                <span class="material-symbols-outlined text-3xl text-gray-400 mb-2">add_photo_alternate</span>
                                <span>
                                    <span class="text-xred-600 font-semibold">subir un archivo</span>
                                    <span class="text-xgray"> o arrastre y suelte un archivo</span>
                                </span>
                                <span class="text-xs text-gray-400 mt-1">.JPG, .PNG 2 MB max</span>
                            </div>
                        @endif
                        <input id="logo" type="file" wire:model="logo" class="absolute inset-0 opacity-0 cursor-pointer"/>
                    </div>

                    @if($logo)
                        <button type="button"
                                wire:click="removeLogo"
                                class="inline-flex w-full items-center justify-center bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50" >
                            ELIMINAR IMAGEN
                        </button>
                    @endif
                        @error('logo')
                        <span class="text-red-600 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    @else
                    @if($complex->logo_url && Storage::disk('public')->exists($complex->logo_url))
                        <div class="w-full h-[170px] flex items-center justify-center border border-gray-200 rounded-md bg-gray-50">
                            <img src="{{ asset('storage/' . $complex->logo_url) }}" class="h-24 mb-2 object-contain" alt="Logo Actual">
                        </div>
                    @else
                        <div class="w-full h-[170px] flex items-center justify-center border border-gray-200 rounded-md bg-gray-50">
                            <p class="text-sm text-xgray-light text-center px-4">
                                Este complejo no tiene imagen registrada.
                            </p>
                        </div>
                    @endif
                @endunless
            </div>

            <div class="lg:col-span-3 flex justify-end pt-8 space-x-6">
                <a href="{{ route('complexes.index') }}"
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
