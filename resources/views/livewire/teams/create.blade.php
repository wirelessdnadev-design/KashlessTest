<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xgray">CREAR EQUIPO</h1>
        <p class="text-gray-500">Registra un nuevo equipo</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <!--Form-->
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                {{-- Nombre del Equipo --}}
                <div>
                    <x-label for="name" value="Nombre del Equipo"/>
                    <x-input type="text" id="name" wire:model.defer="name" placeholder="Ej: Los Xolos, Masakre FC, etc."
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('name')
                    <p class="text-sm text-xred-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unidad de Negocio --}}
                <div class="">
                    <x-label for="business_unit_id" value="Unidad de Negocio"/>
                    <select wire:model.defer="business_unit_id"
                            id="business_unit_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-xblack sm:text-sm">
                        <option value="">Seleccionar...</option>
                        @foreach ($businessUnits as $businessUnit)
                            <option value="{{ $businessUnit->id }}">{{ $businessUnit->name }}</option>
                        @endforeach
                    </select>
                    @error('business_unit_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Representante (con búsqueda) --}}
                <div class="relative">
                    <x-label for="searchRepresentative" value="Representante"/>

                    {{-- Campo de búsqueda --}}
                    @if(!$selectedRepresentative)
                        <div class="relative">
                            <x-input
                                type="text"
                                id="searchRepresentative"
                                wire:model.live.debounce.300ms="searchRepresentative"
                                placeholder="Buscar por nombre, email o teléfono..."
                                class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            />
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <span class="material-symbols-outlined">search</span>
                            </span>
                        </div>

                        {{-- Resultados de búsqueda --}}
                        @if($showRepresentativeResults && count($representativeSearchResults) > 0)
                            <div class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto">
                                @foreach($representativeSearchResults as $customer)
                                    <button type="button"
                                            wire:click="selectRepresentative('{{ $customer->id }}')"
                                            class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0 transition-colors">
                                        <div class="font-medium text-sm text-xblack">{{ $customer->full_name }}</div>
                                        <div class="text-xs text-gray-500 mt-1 flex flex-col gap-0.5">
                                            @if($customer->email)
                                                <span>{{ $customer->email }}</span>
                                            @endif
                                            @if($customer->phone)
                                                <span>{{ $customer->phone }}</span>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @elseif($showRepresentativeResults && strlen($searchRepresentative) >= 2)
                            <div class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg p-4 text-center text-sm text-gray-500">
                                No se encontraron resultados
                            </div>
                        @endif
                    @else
                        {{-- Representante seleccionado --}}
                        <div class="mt-1 border border-green-300 bg-green-50 rounded-md p-3 flex items-start justify-between">
                            <div class="flex-1">
                                <div class="font-semibold text-sm text-xblack flex items-center gap-2">
                                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                                    {{ $selectedRepresentative->full_name }}
                                </div>
                                <div class="text-xs text-gray-600 mt-1 flex flex-col gap-0.5">
                                    @if($selectedRepresentative->email)
                                        <span>{{ $selectedRepresentative->email }}</span>
                                    @endif
                                    @if($selectedRepresentative->phone)
                                        <span>{{ $selectedRepresentative->phone }}</span>
                                    @endif
                                </div>
                            </div>
                            <button type="button"
                                    wire:click="clearRepresentative"
                                    class="text-red-500 hover:text-red-700 ml-2">
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>
                    @endif

                    @error('representative_id')
                    <span class="text-xred-600 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        @if($selectedRepresentative)
                            Cliente responsable principal del equipo
                        @endif
                    </p>
                </div>

                {{-- Sub-Representante (con búsqueda) --}}
                <div class="relative">
                    <x-label for="searchSubRepresentative" value="Sub-Representante (Opcional)"/>

                    {{-- Campo de búsqueda --}}
                    @if(!$selectedSubRepresentative)
                        <div class="relative">
                            <x-input
                                type="text"
                                id="searchSubRepresentative"
                                wire:model.live.debounce.300ms="searchSubRepresentative"
                                placeholder="Buscar por nombre, email o teléfono..."
                                class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                            />
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <span class="material-symbols-outlined">search</span>
                            </span>
                        </div>

                        {{-- Resultados de búsqueda --}}
                        @if($showSubRepresentativeResults && count($subRepresentativeSearchResults) > 0)
                            <div class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto">
                                @foreach($subRepresentativeSearchResults as $customer)
                                    <button type="button"
                                            wire:click="selectSubRepresentative('{{ $customer->id }}')"
                                            class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0 transition-colors">
                                        <div class="font-medium text-sm text-xblack">{{ $customer->full_name }}</div>
                                        <div class="text-xs text-gray-500 mt-1 flex flex-col gap-0.5">
                                            @if($customer->email)
                                                <span>{{ $customer->email }}</span>
                                            @endif
                                            @if($customer->phone)
                                                <span>{{ $customer->phone }}</span>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @elseif($showSubRepresentativeResults && strlen($searchSubRepresentative) >= 2)
                            <div class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg p-4 text-center text-sm text-gray-500">
                                No se encontraron resultados
                            </div>
                        @endif
                    @else
                        {{-- Sub-Representante seleccionado --}}
                        <div class="mt-1 border border-blue-300 bg-blue-50 rounded-md p-3 flex items-start justify-between">
                            <div class="flex-1">
                                <div class="font-semibold text-sm text-xblack flex items-center gap-2">
                                    <span class="material-symbols-outlined text-blue-600">check_circle</span>
                                    {{ $selectedSubRepresentative->full_name }}
                                </div>
                                <div class="text-xs text-gray-600 mt-1 flex flex-col gap-0.5">
                                    @if($selectedSubRepresentative->email)
                                        <span>{{ $selectedSubRepresentative->email }}</span>
                                    @endif
                                    @if($selectedSubRepresentative->phone)
                                        <span>{{ $selectedSubRepresentative->phone }}</span>
                                    @endif
                                </div>
                            </div>
                            <button type="button"
                                    wire:click="clearSubRepresentative"
                                    class="text-red-500 hover:text-red-700 ml-2">
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>
                    @endif

                    @error('sub_representative_id')
                    <span class="text-xred-600 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        @if($selectedSubRepresentative)
                            Segunda persona responsable del equipo
                        @endif
                    </p>
                </div>

                {{-- Estado --}}
                <div class="lg:col-span-2">
                    <x-label for="is_active" value="Estado"/>
                    <div class="mt-2 flex items-center">
                        <button type="button"
                                wire:click="$toggle('is_active')"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 {{ $is_active ? 'bg-xgreen' : 'bg-gray-300' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-xwhite transition-transform duration-200 {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                        <span class="text-sm font-medium ml-3 text-xgray">
                            {{ $is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8">
                <a href="{{ route('teams.index') }}"
                   class="bg-white py-2 px-6 border border-xred rounded-md shadow-sm text-sm font-semibold text-xred hover:bg-red-50 focus:outline-none">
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
