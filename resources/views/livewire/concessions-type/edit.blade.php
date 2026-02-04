<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">MODIFICAR TIPO CONCESI&Oacute;N</h1>
        <p class="text-gray-500 mb-4">Modificar tipo concesi&oacute;n</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6 relative">
                <div>
                    <x-label for="name" value="Nombre" class="mb-1" />
                    <x-input type="text" id="name" wire:model="name" placeholder="Oveja Negra"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm" />
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center mt-7">
                    <x-label for="is_active" value="Estado" class="mr-4" />
                    <button type="button" wire:click="$set('is_active', !$wire.is_active)"
                            class="relative inline-flex h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                        <span class="sr-only">Activo</span>
                        <span class="inline-block h-5 w-5 rounded-full bg-white shadow transform transition-transform {{ $is_active ? 'translate-x-5' : '' }}"></span>
                    </button>
                    <span class="ml-3 text-sm font-medium text-gray-900">{{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                </div>
            </div>

            <!-- Botones -->
            <div class="lg:col-span-3 flex justify-end pt-6 space-x-6">
                <a
                    href="{{ route('concessions-type.index') }}"
                    wire:navigate
                    class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50"
                >
                    CANCELAR
                </a>
                <button
                    type="submit"
                    class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    <span wire:loading.remove wire:target="save">GUARDAR</span>
                    <span wire:loading wire:target="save">GUARDANDO...</span>
                </button>
            </div>
        </form>
    </div>
</div>
