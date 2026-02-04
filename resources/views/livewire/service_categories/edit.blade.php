<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">MODIFICAR CATEGOR&Iacute;A DE SERVICIO</h1>
        <p class="text-xgray-light">Modifica una categor&iacute;a de servicio</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <x-label for="name" value="Nombre" />
                    <x-input
                        id="name"
                        type="text"
                        wire:model.defer="name"
                        placeholder="Ej: Incripciones"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('name')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col items-start justify-start lg:row-span-2">
                    <x-label for="image" value="Imagen" class="mb-1" />

                    <div class="w-full flex flex-col items-center">
                        <div class="w-full h-30 flex flex-col justify-center items-center border-2 border-dashed border-gray-300 rounded-md bg-gray-50 relative overflow-hidden">
                            @if($image)
                                <img src="{{ $image->temporaryUrl() }}" class="max-h-20 h-20 object-contain" alt="Vista previa de imagen">
                            @elseif($currentImageUrl && Storage::disk('public')->exists($currentImageUrl))
                                <img src="{{ asset('storage/' . $currentImageUrl) }}" class="max-h-20 h-20 object-contain" alt="Imagen actual">
                            @else
                                <div class="flex flex-col items-center justify-center text-center">
                                    <span class="material-symbols-outlined text-2xl text-xgray-light mb-1">add_photo_alternate</span>
                                    <span class="text-xs">
                                        <span class="text-xred-600 font-semibold">Subir un archivo</span>
                                        <span class="text-xgray"> o arrastre y suelte</span>
                                    </span>
                                    <span class="text-[10px] text-xgray-light mt-1">.JPG, .PNG 2 MB máx</span>
                                </div>
                            @endif

                            <input id="image" type="file" wire:model="image" accept=".jpg,.png"
                                   class="absolute inset-0 opacity-0 cursor-pointer"/>
                        </div>

                        <div class="h-10 mt-2 w-full">
                            @if($image || $currentImageUrl)
                                <button type="button"
                                        wire:click="removeImage"
                                        class="inline-flex w-full items-center justify-center bg-xwhite py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50" >
                                    ELIMINAR IMAGEN
                                </button>
                            @endif
                        </div>
                    </div>

                    @error('image')
                    <span class="text-xred-600 text-sm mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="business_type_id" value="Tipo de Negocio" />
                    <select wire:model.defer="business_type_id"
                            id="business_type_id"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:xgray-light focus:border-xgray-light sm:text-sm">
                        <option value="">Selecciona un tipo de negocio</option>
                        @foreach($businessTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('business_type_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="is_active" value="Estado"/>
                    <div class="mt-2 flex items-center">
                        <button
                            type="button"
                            wire:click="toggleActive"
                            class="relative inline-flex h-6 w-11 rounded-full items-center transition-colors {{ $is_active ? 'bg-xgreen' : 'bg-xgray-light' }}">
                            <span class="inline-block h-4 w-4 rounded-full bg-white transition-transform {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                        <span class="ml-3 text-sm font-medium">{{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('service-categories.index') }}"
                   class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                          class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-black hover:bg-xgray focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
