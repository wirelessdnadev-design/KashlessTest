<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CREAR CATEGORÍA DEPORTIVA</h1>
        <p class="text-xgray-light">Crea una categor&iacute;a deportiva</p>
    </div>

    <div class="bg-xwhite rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <x-label for="name" value="Nombre" />
                    <x-input
                        id="name"
                        type="text"
                        wire:model.defer="name"
                        placeholder="Ej: Fútbol Sub-15"
                        maxlength="100"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('name')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="year" value="Año" />
                    <x-input
                        id="year"
                        type="number"
                        wire:model.defer="year"
                        placeholder="Ej: 2025"
                        min="1900"
                        max="2100"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('year')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="business_unit_id" value="Unidad de Negocio" />
                    <select wire:model.defer="business_unit_id"
                            id="business_unit_id"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona una unidad de negocio</option>
                        @foreach($businessUnits as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('business_unit_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="is_active" value="Estado" />
                    <div class="mt-2 flex items-center">
                        <button type="button" wire:click="$toggle('is_active')"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-xgreen' : 'bg-xgray-light' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-xwhite transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                        <span class="text-sm font-medium ml-3">
                            {{ $is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('sports-categories.index') }}"
                   class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
