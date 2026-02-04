<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">CREAR TIPO CONCESIÓN</h1>
        <p class="text-gray-500">Crea un tipo concesión</p>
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
                </div>

                <div class="space-y-6">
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
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a
                    href="{{ route('concessions-type.index') }}"
                    wire:navigate
                    class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50 focus:outline-none"
                >
                    CANCELAR
                </a>
                <button
                    type="submit"
                    class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none"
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
