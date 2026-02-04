<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">MODIFICAR PRODUCTO</h1>
        <p class="text-gray-500">Modifica la información del producto</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <x-label for="name" value="Nombre" />
                    <x-input id="name" type="text" wire:model.defer="name" placeholder="Ej: Refresco Coca-Cola 600ml"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('name')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col items-start justify-start lg:row-span-2">
                    <x-label for="image" value="Imagen" class="mb-1" />
                    <label class="flex flex-col items-center justify-center w-full h-32 px-6 pt-5 pb-6 border-2 border-dashed rounded-md border-gray-300 cursor-pointer">
                        @if($image)
                            <img src="{{ $image->temporaryUrl() }}" class="max-h-20 h-20 object-contain" alt="Vista previa de imagen">
                        @elseif($currentImageUrl && Storage::disk('public')->exists($currentImageUrl))
                            <img src="{{ asset('storage/' . $currentImageUrl) }}" class="max-h-20 h-20 object-contain" alt="Imagen actual">
                        @else
                            <span class="material-symbols-outlined text-3xl text-gray-400 mb-2">add_photo_alternate</span>
                            <span class="text-xs">
                                <span class="text-red-500 font-semibold">Subir un archivo</span>
                                <span class="text-gray-700"> o arrastra y suelta</span>
                            </span>
                            <span class="text-xs text-gray-400">.JPG, .PNG 2 MB máx</span>
                        @endif

                        <input id="image" type="file" wire:model="image" accept=".jpg,.jpeg,.png" class="sr-only" />
                    </label>
                    <div class="h-10 mt-2 w-full">
                        @if($image || $currentImageUrl)
                            <button type="button"
                                    wire:click="removeImage"
                                    class="inline-flex w-full items-center justify-center bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50">
                                ELIMINAR IMAGEN
                            </button>
                        @endif
                    </div>
                    @error('image')
                        <span class="text-red-600 text-sm mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="description" value="Descripción" />
                    <x-input id="description" type="text" wire:model.defer="description" placeholder="Ej: Refresco de cola 600ml" maxlength="255"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('description')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="upc" value="UPC" />
                    <x-input id="upc" type="text" wire:model.defer="upc" placeholder="012345678905" minlength="8" maxlength="12" pattern="[0-9]*"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    />
                    @error('upc')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="sku" value="SKU" class="mb-1" />
                    <x-input wire:model.defer="sku" type="text" id="sku" placeholder="CFGURRN250WB"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                    />
                    @error('sku')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="cost" value="Precio de compra" />
                    <x-input id="cost" type="number" step="0.01" min="1" wire:model.defer="cost" placeholder="Ej: 10.50"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('cost')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="sale_price" value="Precio de venta" />
                    <x-input id="sale_price" type="number" step="0.01" min="1" wire:model.defer="sale_price" placeholder="Ej: 15.00"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('sale_price')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="category_id" value="Categoría" />
                    <select id="category_id" wire:model.defer="category_id"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="concession_id" value="Concesión" />
                    <select id="concession_id" wire:model="concession_id"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            @if($hasFixedConcession) disabled @endif>
                        <option value="">Selecciona una concesión</option>
                        @foreach($concessions as $concession)
                            <option value="{{ $concession->id }}">{{ $concession->name }}</option>
                        @endforeach
                    </select>
                    @error('concession_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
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
                        <span class="text-sm font-medium ml-3 {{ $is_active ? '' : 'text-gray-700' }}">
                            {{ $is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('products.index') }}"
                   class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
