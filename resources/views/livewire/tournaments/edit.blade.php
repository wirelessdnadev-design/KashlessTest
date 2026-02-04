<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">MODIFICAR TORNEO</h1>
        <p class="text-xgray-light">Modifica la información del torneo</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div class="lg:col-span-2">
                    <x-label for="name" value="Nombre del Torneo *" />
                    <x-input
                        id="name"
                        type="text"
                        wire:model.defer="name"
                        placeholder="Ej: Torneo Apertura 2024"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('name')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="type" value="Tipo de Torneo *" />
                    <select wire:model.live="type"
                            id="type"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        @foreach($availableTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                @if($type === 'EXTERNO')
                    <div>
                    <x-label for="customer_search" value="Cliente *" class="mb-1" />
                    <div class="relative" x-data="{ open: @entangle('showCustomerDropdown') }">
                        <input
                            type="text"
                            id="customer_search"
                            wire:model.live.debounce.300ms="customerSearch"
                            @focus="$wire.showCustomerDropdown = true"
                            placeholder="Buscar por nombre o teléfono..."
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                            autocomplete="off"
                        />

                        @if($customer_id)
                            <button
                                type="button"
                                wire:click="clearCustomer"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif

                        <div
                            x-show="open && {{ count($filteredCustomers) > 0 }}"
                            @click.away="open = false"
                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"
                        >
                            @foreach($filteredCustomers as $customer)
                                <div
                                    wire:click="selectCustomer('{{ $customer->id }}')"
                                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer {{ $customer_id === $customer->id ? 'bg-blue-50' : '' }}"
                                >
                                    <div class="font-medium text-gray-900">{{ $customer->full_name }}</div>
                                    @if($customer->phone)
                                        <div class="text-sm text-gray-500">{{ $customer->phone }}</div>
                                    @endif
                                    @if($customer->email)
                                        <div class="text-xs text-gray-400">{{ $customer->email }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @error('customer_id') <span class="text-xred-600 text-xs">{{ $message }}</span> @enderror
                </div>
                @endif

                <div>
                    <x-label for="category_id" value="Categoría" />
                    <select wire:model.defer="category_id"
                            id="category_id"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="business_unit_id" value="Unidad de Negocio *" />
                    <select wire:model.defer="business_unit_id"
                            id="business_unit_id"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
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
                    <x-label for="start_date" value="Fecha de Inicio *" />
                    <x-input
                        id="start_date"
                        type="date"
                        min="{{ date('Y-m-d') }}"
                        wire:model.defer="start_date"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('start_date')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="end_date" value="Fecha de Fin *" />
                    <x-input
                        id="end_date"
                        type="date"
                        min="{{ date('Y-m-d') }}"
                        wire:model.defer="end_date"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('end_date')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="status" value="Estado *" />
                    <select wire:model.defer="status"
                            id="status"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        @foreach($availableStatuses as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('tournaments.index') }}"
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
