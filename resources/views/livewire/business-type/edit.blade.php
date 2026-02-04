<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">MODIFICAR TIPO DE UNIDAD DE NEGOCIO</h1>
        <p class="text-gray-500">Modificaci&oacute;n tipo de unidad de negocio</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="update" novalidate>
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-x-8 gap-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-1 gap-x-8 gap-y-6">
                    <div>
                        <x-label for="name" value="Nombre"/>
                        <x-input
                            type="text"
                            id="name"
                            wire:model.defer="name"
                            class="mt-1 block w-full px-3 py-2 bg-white border rounded-md shadow-sm
                                focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm
                                {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}"
                        />
                        @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-label for="is_active" value="Estado" />
                        <div class="mt-2 flex items-center">
                            <button type="button" disabled wire:click="$toggle('is_active')"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }} opacity-50 cursor-not-allowed">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                            <span class="text-sm font-medium ml-3 {{ $is_active ? 'text-green-700' : 'text-gray-500' }}">
                                {{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                        </div>
                        @error('is_active')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8">
                <a href="{{ route('business-type.index') }}"
                   class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
