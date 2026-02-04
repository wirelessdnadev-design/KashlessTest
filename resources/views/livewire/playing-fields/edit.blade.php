<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xgray">EDITAR CANCHA</h1>
        <p class="text-gray-500">Modifica la informaci&oacute;n de la cancha</p>
    </div>
    <div class="bg-xwhite rounded-xl shadow-md p-6 m-8">
        <!--Form-->
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:col-span-2 gap-x-8 gap-y-6">
                    <!-- Name -->
                    <div>
                        <x-label for="name" value="Nombre"/>
                        <x-input
                            type="text"
                            id="name"
                            wire:model.defer="name"
                            placeholder="Cancha 1, Cancha A, etc."
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                        />
                        @error('name')
                        <p class="text-sm text-xred-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Complex -->
                    <div>
                        <x-label for="complex_id" value="Complejo"/>
                        <select wire:model.defer="complex_id"
                                id="complex_id" {{ $userScopeLevel !== 'none' ? 'disabled' : '' }}
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm {{ $userScopeLevel !== 'none' ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                            <option value="">Seleccionar...</option>
                            @foreach ($complexes as $complex)
                                <option value="{{ $complex->id }}">{{ $complex->name }}</option>
                            @endforeach
                        </select>
                        @error('complex_id') <span class="text-xred-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <!-- Business Unit -->
                    <div>
                        <x-label for="selectedBusinessUnits" value="Unidad de Negocio"/>
                        <div>
                            <div class="mt-1 space-y-2 max-h-60 overflow-y-auto border border-gray-300 rounded-lg p-4">
                                @foreach($businessUnits as $businessUnit)
                                    <label
                                        class="flex items-start gap-3 p-2 hover:bg-gray-50 rounded cursor-pointer transition-colors">
                                        <input type="checkbox"
                                               wire:model.live="selectedBusinessUnits"
                                               value="{{ $businessUnit->id }}"
                                               class="mt-1 w-4 h-4 text-xred border-gray-300 rounded focus:ring-xred">
                                        <div class="flex-1">
                                            <span
                                                class="block text-sm font-medium text-xblack">{{ $businessUnit->name }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-xgray-light">Selecciona todas las unidades de negocio que podrán
                                usar esta cancha</p>
                        </div>
                        @error('selectedBusinessUnits') <span
                            class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <!-- Status -->
                    <div>
                        <x-label for="is_active" value="Estado"/>
                        <div class="mt-2 flex items-center">
                            <button type="button" wire:click="$toggle('is_active')"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-xgreen' : 'bg-gray-300' }}">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-xwhite transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                            <span
                                class="text-sm font-medium ml-3 text-xgray">
                                {{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8">
                <a href="{{ route('playing-fields.index') }}"
                   class="bg-xwhite py-2 px-6 border border-xred rounded-md shadow-sm text-sm font-semibold text-xred hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
