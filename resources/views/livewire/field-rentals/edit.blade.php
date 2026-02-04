{{--<div>--}}
{{--    <div class="flex flex-col m-8">--}}
{{--        <h1 class="text-2xl font-bold text-xblack">MODIFICAR RENTA DE CANCHA</h1>--}}
{{--        <p class="text-xgray-light">Modifica una renta programada</p>--}}
{{--    </div>--}}

{{--    <div class="bg-white rounded-xl shadow-md p-6 m-8">--}}
{{--        <form wire:submit.prevent="save" class="space-y-6">--}}

{{--            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">--}}

{{--                <div>--}}
{{--                    <x-label for="customer_search" value="Cliente *" class="mb-1" />--}}
{{--                    <div class="relative" x-data="{ open: @entangle('showCustomerDropdown') }">--}}
{{--                        <input--}}
{{--                            type="text"--}}
{{--                            id="customer_search"--}}
{{--                            wire:model.live.debounce.300ms="customerSearch"--}}
{{--                            @focus="$wire.showCustomerDropdown = true"--}}
{{--                            placeholder="Buscar por nombre o teléfono..."--}}
{{--                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"--}}
{{--                            autocomplete="off"--}}
{{--                        />--}}

{{--                        @if($customer_id)--}}
{{--                            <button--}}
{{--                                type="button"--}}
{{--                                wire:click="clearCustomer"--}}
{{--                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"--}}
{{--                            >--}}
{{--                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />--}}
{{--                                </svg>--}}
{{--                            </button>--}}
{{--                        @endif--}}

{{--                        <div--}}
{{--                            x-show="open && {{ count($filteredCustomers) > 0 }}"--}}
{{--                            @click.away="open = false"--}}
{{--                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"--}}
{{--                        >--}}
{{--                            @foreach($filteredCustomers as $customer)--}}
{{--                                <div--}}
{{--                                    wire:click="selectCustomer('{{ $customer->id }}')"--}}
{{--                                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer {{ $customer_id === $customer->id ? 'bg-blue-50' : '' }}"--}}
{{--                                >--}}
{{--                                    <div class="font-medium text-gray-900">{{ $customer->full_name }}</div>--}}
{{--                                    @if($customer->phone)--}}
{{--                                        <div class="text-sm text-gray-500">{{ $customer->phone }}</div>--}}
{{--                                    @endif--}}
{{--                                    @if($customer->email)--}}
{{--                                        <div class="text-xs text-gray-400">{{ $customer->email }}</div>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    @error('customer_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                </div>--}}

{{--                <div>--}}
{{--                    <x-label for="playing_field_id" value="Cancha" />--}}
{{--                    <select wire:model.live="playing_field_id"--}}
{{--                            id="playing_field_id"--}}
{{--                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">--}}
{{--                        <option value="">Selecciona una cancha</option>--}}
{{--                        @foreach($playingFields as $field)--}}
{{--                            <option value="{{ $field->id }}">{{ $field->name }}</option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
{{--                    @error('playing_field_id')--}}
{{--                    <span class="text-xred-600 text-xs">{{ $message }}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--                <div>--}}
{{--                    <x-label for="date" value="Fecha" />--}}
{{--                    <x-input--}}
{{--                        id="date"--}}
{{--                        type="date"--}}
{{--                        wire:model.live="date"--}}
{{--                        min="{{ date('Y-m-d') }}"--}}
{{--                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"--}}
{{--                    />--}}
{{--                    @error('date')--}}
{{--                    <span class="text-xred-600 text-xs">{{ $message }}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--                <div>--}}
{{--                    <x-label for="status" value="Estado" />--}}
{{--                    <select wire:model.defer="status"--}}
{{--                            id="status"--}}
{{--                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">--}}
{{--                        @foreach($availableStatuses as $key => $label)--}}
{{--                            <option value="{{ $key }}">{{ $label }}</option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
{{--                    @error('status')--}}
{{--                    <span class="text-xred-600 text-xs">{{ $message }}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--                <div class="lg:col-span-2">--}}
{{--                    <button--}}
{{--                        type="button"--}}
{{--                        wire:click="openAvailabilityModal"--}}
{{--                        class="w-full py-3 px-4 bg-blue-50 border-2 border-blue-300 rounded-lg hover:bg-blue-100 transition-colors--}}
{{--                            {{ !$playing_field_id || !$date ? 'opacity-50 cursor-not-allowed' : '' }}"--}}
{{--                        {{ !$playing_field_id || !$date ? 'disabled' : '' }}>--}}
{{--                        <div class="flex items-center justify-center space-x-2">--}}
{{--                            <span class="material-symbols-outlined text-blue-600">calendar_clock</span>--}}
{{--                            <span class="text-sm font-semibold text-blue-700">--}}
{{--                                Ver horarios disponibles--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                        @if($start_time && $end_time)--}}
{{--                            <div class="text-xs text-blue-600 mt-1">--}}
{{--                                Seleccionado: {{ $start_time }} - {{ $end_time }}--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </button>--}}
{{--                    @if(!$playing_field_id || !$date)--}}
{{--                        <p class="text-xs text-gray-500 mt-1 text-center">--}}
{{--                            Selecciona una cancha y fecha para ver disponibilidad--}}
{{--                        </p>--}}
{{--                    @endif--}}
{{--                </div>--}}

{{--                <div>--}}
{{--                    <x-label for="start_time" value="Hora de Inicio" />--}}
{{--                    <x-input--}}
{{--                        id="start_time"--}}
{{--                        type="time"--}}
{{--                        wire:model.defer="start_time"--}}
{{--                        disabled--}}
{{--                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"--}}
{{--                    />--}}
{{--                    @error('start_time')--}}
{{--                    <span class="text-xred-600 text-xs">{{ $message }}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--                <div>--}}
{{--                    <x-label for="end_time" value="Hora de Fin" />--}}
{{--                    <x-input--}}
{{--                        id="end_time"--}}
{{--                        type="time"--}}
{{--                        wire:model.defer="end_time"--}}
{{--                        disabled--}}
{{--                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"--}}
{{--                    />--}}
{{--                    @error('end_time')--}}
{{--                    <span class="text-xred-600 text-xs">{{ $message }}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--            </div>--}}

{{--            <div class="flex justify-end pt-6 space-x-3">--}}
{{--                <a href="{{ route('field-rentals.index') }}"--}}
{{--                   class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50 focus:outline-none">--}}
{{--                    CANCELAR--}}
{{--                </a>--}}
{{--                <button type="submit"--}}
{{--                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-black hover:bg-xgray focus:outline-none">--}}
{{--                    GUARDAR--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </form>--}}
{{--    </div>--}}

{{--    @if($showAvailabilityModal)--}}
{{--        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50 p-4">--}}
{{--            <div class="bg-white rounded-lg w-full max-w-lg max-h-[80vh] overflow-hidden flex flex-col shadow-xl">--}}

{{--                <div class="p-4 border-b border-gray-200 bg-gray-50">--}}
{{--                    <div class="flex justify-between items-start mb-3">--}}
{{--                        <div>--}}
{{--                            <h2 class="text-base font-bold text-gray-800">Disponibilidad de Cancha</h2>--}}
{{--                            <p class="text-xs text-gray-600 mt-1">--}}
{{--                                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} ---}}
{{--                                {{ $playingFields->firstWhere('id', $playing_field_id)?->name ?? 'Cancha' }}--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                        <button wire:click="closeAvailabilityModal" class="text-gray-400 hover:text-gray-600">--}}
{{--                            <span class="material-symbols-outlined text-xl">close</span>--}}
{{--                        </button>--}}
{{--                    </div>--}}

{{--                    <div class="mb-3">--}}
{{--                        <label class="text-xs font-medium text-gray-700 mb-1 block">Intervalo de tiempo</label>--}}
{{--                        <select wire:model.live="timeInterval"--}}
{{--                                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">--}}
{{--                            <option value="30">30 minutos</option>--}}
{{--                            <option value="60">1 hora</option>--}}
{{--                            <option value="90">1.5 horas</option>--}}
{{--                            <option value="120">2 horas</option>--}}
{{--                            <option value="180">3 horas</option>--}}
{{--                        </select>--}}
{{--                    </div>--}}

{{--                    <div class="flex gap-2">--}}
{{--                        <button--}}
{{--                            wire:click="setAvailabilityFilter('all')"--}}
{{--                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors--}}
{{--                            {{ $availabilityFilter === 'all'--}}
{{--                                ? 'bg-gray-800 text-white'--}}
{{--                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">--}}
{{--                                        Todos--}}
{{--                        </button>--}}
{{--                        <button--}}
{{--                            wire:click="setAvailabilityFilter('available')"--}}
{{--                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors--}}
{{--                            {{ $availabilityFilter === 'available'--}}
{{--                                ? 'bg-green-600 text-white'--}}
{{--                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">--}}
{{--                                        Libres ({{ count($availableTimeSlots['available_slots'] ?? []) }})--}}
{{--                        </button>--}}
{{--                        <button--}}
{{--                            wire:click="setAvailabilityFilter('occupied')"--}}
{{--                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors--}}
{{--                            {{ $availabilityFilter === 'occupied'--}}
{{--                                ? 'bg-red-600 text-white'--}}
{{--                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">--}}
{{--                                        Ocupados ({{ count($availableTimeSlots['occupied_slots'] ?? []) }})--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="p-4 overflow-y-auto flex-1">--}}

{{--                    @php--}}
{{--                        $hasAvailable = !empty($availableTimeSlots['available_slots']);--}}
{{--                        $hasOccupied = !empty($availableTimeSlots['occupied_slots']);--}}
{{--                        $showAvailable = $availabilityFilter === 'all' || $availabilityFilter === 'available';--}}
{{--                        $showOccupied = $availabilityFilter === 'all' || $availabilityFilter === 'occupied';--}}
{{--                    @endphp--}}

{{--                    @if($showAvailable && $hasAvailable)--}}
{{--                        <div class="mb-4">--}}
{{--                            @if($availabilityFilter === 'all')--}}
{{--                                <h3 class="text-xs font-semibold text-gray-600 mb-2 uppercase tracking-wide">--}}
{{--                                    Horarios Libres--}}
{{--                                </h3>--}}
{{--                            @endif--}}
{{--                            <div class="space-y-1.5">--}}
{{--                                @foreach($availableTimeSlots['available_slots'] as $slot)--}}
{{--                                    <button--}}
{{--                                        type="button"--}}
{{--                                        wire:click="selectTimeSlot('{{ $slot['start'] }}', '{{ $slot['end'] }}')"--}}
{{--                                        class="w-full flex items-center justify-between p-2.5 rounded-lg border-2 transition-all hover:shadow-sm--}}
{{--                                        {{ $start_time === $slot['start'] && $end_time === $slot['end']--}}
{{--                                            ? 'border-green-500 bg-green-50'--}}
{{--                                            : 'border-green-200 bg-white hover:border-green-400 hover:bg-green-50' }}">--}}
{{--                                        <div class="flex items-center space-x-2.5">--}}
{{--                                            <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>--}}
{{--                                            <div class="text-left">--}}
{{--                                                <div class="text-sm font-semibold text-gray-800">--}}
{{--                                                    {{ $slot['start'] }} - {{ $slot['end'] }}--}}
{{--                                                </div>--}}
{{--                                                <div class="text-xs text-gray-500">--}}
{{--                                                    {{ $slot['duration_minutes'] }} min--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        @if($start_time === $slot['start'] && $end_time === $slot['end'])--}}
{{--                                            <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>--}}
{{--                                        @else--}}
{{--                                            <span class="material-symbols-outlined text-gray-400 text-lg">arrow_forward</span>--}}
{{--                                        @endif--}}
{{--                                    </button>--}}
{{--                                @endforeach--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    @elseif($showAvailable && !$hasAvailable)--}}
{{--                        <div class="text-center py-6 bg-yellow-50 rounded-lg">--}}
{{--                            <span class="material-symbols-outlined text-3xl text-yellow-600">event_busy</span>--}}
{{--                            <p class="text-sm text-gray-700 font-medium mt-2">No hay horarios disponibles</p>--}}
{{--                            <p class="text-xs text-gray-500 mt-1">Con intervalo de {{ $timeInterval }} min</p>--}}
{{--                        </div>--}}
{{--                    @endif--}}

{{--                    @if($showOccupied && $hasOccupied)--}}
{{--                        <div>--}}
{{--                            @if($availabilityFilter === 'all')--}}
{{--                                <h3 class="text-xs font-semibold text-gray-600 mb-2 uppercase tracking-wide">--}}
{{--                                    Horarios Ocupados--}}
{{--                                </h3>--}}
{{--                            @endif--}}
{{--                            <div class="space-y-1.5">--}}
{{--                                @foreach($availableTimeSlots['occupied_slots'] as $occupied)--}}
{{--                                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50">--}}
{{--                                        <div class="flex items-center space-x-2.5">--}}
{{--                                            <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div>--}}
{{--                                            <div class="text-left">--}}
{{--                                                <div class="text-sm font-semibold text-gray-800">--}}
{{--                                                    {{ $occupied['start'] }} - {{ $occupied['end'] }}--}}
{{--                                                </div>--}}
{{--                                                <div class="text-xs text-gray-500">--}}
{{--                                                    {{ $occupied['type'] }}--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium--}}
{{--                                                {{ $occupied['type'] === 'Entrenamiento' ? 'bg-blue-100 text-blue-700' : '' }}--}}
{{--                                                {{ $occupied['type'] === 'Renta' ? 'bg-purple-100 text-purple-700' : '' }}--}}
{{--                                                {{ $occupied['type'] === 'Partido' ? 'bg-orange-100 text-orange-700' : '' }}">--}}
{{--                                                {{ $occupied['type'] }}--}}
{{--                                        </span>--}}
{{--                                    </div>--}}
{{--                                @endforeach--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    @elseif($showOccupied && !$hasOccupied)--}}
{{--                        <div class="text-center py-6 bg-green-50 rounded-lg">--}}
{{--                            <span class="material-symbols-outlined text-3xl text-green-600">check_circle</span>--}}
{{--                            <p class="text-sm text-gray-700 font-medium mt-2">No hay reservas</p>--}}
{{--                            <p class="text-xs text-gray-500 mt-1">Cancha completamente libre</p>--}}
{{--                        </div>--}}
{{--                    @endif--}}

{{--                </div>--}}

{{--                <div class="p-3 border-t border-gray-200 bg-gray-50">--}}
{{--                    <div class="flex justify-between items-center">--}}
{{--                        <div class="text-xs text-gray-600">--}}
{{--                            @if($start_time && $end_time)--}}
{{--                                <div class="flex items-center space-x-1.5">--}}
{{--                                    <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>--}}
{{--                                    <span class="font-semibold text-gray-800">{{ $start_time }} - {{ $end_time }}</span>--}}
{{--                                </div>--}}
{{--                            @else--}}
{{--                                <span class="text-gray-500">Selecciona un horario</span>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                        <button--}}
{{--                            wire:click="closeAvailabilityModal"--}}
{{--                            class="px-4 py-1.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">--}}
{{--                            Cerrar--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    @endif--}}

{{--</div>--}}

<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">MODIFICAR RENTA DE CANCHA</h1>
        <p class="text-xgray-light">Modifica una renta programada</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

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
                    @error('customer_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="playing_field_id" value="Cancha" />
                    <select wire:model.live="playing_field_id"
                            id="playing_field_id"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona una cancha</option>
                        @foreach($playingFields as $field)
                            <option value="{{ $field->id }}">{{ $field->name }}</option>
                        @endforeach
                    </select>
                    @error('playing_field_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="date" value="Fecha" />
                    <x-input
                        id="date"
                        type="date"
                        wire:model.live="date"
                        min="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('date')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="status" value="Estado" />
                    <select wire:model.defer="status"
                            id="status"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        @foreach($availableStatuses as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <button
                        type="button"
                        wire:click="openAvailabilityModal"
                        class="w-full py-3 px-4 bg-blue-50 border-2 border-blue-300 rounded-lg hover:bg-blue-100 transition-colors
                            {{ !$playing_field_id || !$date || !$business_unit_id ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ !$playing_field_id || !$date || !$business_unit_id ? 'disabled' : '' }}>
                        <div class="flex items-center justify-center space-x-2">
                            <span class="material-symbols-outlined text-blue-600">calendar_clock</span>
                            <span class="text-sm font-semibold text-blue-700">
                                Ver horarios disponibles
                            </span>
                        </div>
                        @if($start_time && $end_time)
                            <div class="text-xs text-blue-600 mt-1">
                                Seleccionado: {{ $start_time }} - {{ $end_time }}
                            </div>
                        @endif
                    </button>
                    @if(!$playing_field_id || !$date || !$business_unit_id)
                        <p class="text-xs text-gray-500 mt-1 text-center">
                            @if(!$playing_field_id)
                                Selecciona una cancha
                            @elseif(!$date)
                                Selecciona una fecha
                            @elseif(!$business_unit_id)
                                Selecciona una unidad de negocio
                            @endif
                        </p>
                    @endif
                </div>

                <div>
                    <x-label for="start_time" value="Hora de Inicio" />
                    <x-input
                        id="start_time"
                        type="time"
                        wire:model.defer="start_time"
                        disabled
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('start_time')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="business_unit_id" value="Unidad de negocio" class="mb-1" />
                    <select wire:model.live="business_unit_id"
                            id="business_unit_id"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                        <option value="">Selecciona una unidad de negocio</option>
                        @foreach($businessUnits as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('business_unit_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="end_time" value="Hora de Fin" />
                    <x-input
                        id="end_time"
                        type="time"
                        wire:model.defer="end_time"
                        disabled
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('end_time')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                @if($calculated_price > 0)
                    <div class="mt-4 p-4 bg-blue-50 rounded">
                        <p class="text-sm text-gray-600">Precio estimado:</p>
                        <p class="text-2xl font-bold text-blue-600">${{ number_format($calculated_price, 2) }}</p>
                    </div>
                @endif

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('field-rentals.index') }}"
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

    @if($showAvailabilityModal)
        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg w-full max-w-lg max-h-[80vh] overflow-hidden flex flex-col shadow-xl">

                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h2 class="text-base font-bold text-gray-800">Disponibilidad de Cancha</h2>
                            <p class="text-xs text-gray-600 mt-1">
                                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} -
                                {{ $playingFields->firstWhere('id', $playing_field_id)?->name ?? 'Cancha' }}
                            </p>
                        </div>
                        <button wire:click="closeAvailabilityModal" class="text-gray-400 hover:text-gray-600">
                            <span class="material-symbols-outlined text-xl">close</span>
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-medium text-gray-700 mb-1 block">Intervalo de tiempo</label>
                        <select wire:model.live="timeInterval"
                                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
                            @php
                                $availableIntervals = [];
                                if ($business_unit_id && $businessUnit) {
                                    $businessTypeId     = $businessUnit->businessType->id;
                                    $businessTypeCixId  = system_config('business_type_cix');
                                    $businessTypeFut7Id = system_config('business_type_fut7');

                                    $intervals = [30, 60, 90, 120];
                                    foreach ($intervals as $minutes) {
                                        $durationMap = [
                                            30  => 'half_hour',
                                            60  => 'one_hour',
                                            90  => 'one_half_hour',
                                            120 => 'two_hour',
                                            180 => 'three_hour',
                                        ];

                                        if ($businessTypeId === $businessTypeCixId) {
                                            $configKey = "generate_records.field_rentals_{$durationMap[$minutes]}_service_school";
                                        } elseif ($businessTypeId === $businessTypeFut7Id) {
                                            $configKey = "generate_records.field_rentals_{$durationMap[$minutes]}_service_organizer_tournament";
                                        } else {
                                            continue;
                                        }

                                        if (system_config($configKey)) {
                                            $availableIntervals[] = $minutes;
                                        }
                                    }
                                } else {
                                    $availableIntervals = [30, 60, 90, 120, 180];
                                }
                            @endphp

                            @foreach($availableIntervals as $minutes)
                                <option value="{{ $minutes }}">
                                    @if($minutes == 30) 30 minutos
                                    @elseif($minutes == 60) 1 hora
                                    @elseif($minutes == 90) 1.5 horas
                                    @elseif($minutes == 120) 2 horas
                                    @elseif($minutes == 180) 3 horas
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button
                            wire:click="setAvailabilityFilter('all')"
                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors
                            {{ $availabilityFilter === 'all'
                                ? 'bg-gray-800 text-white'
                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                            Todos
                        </button>
                        <button
                            wire:click="setAvailabilityFilter('available')"
                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors
                            {{ $availabilityFilter === 'available'
                                ? 'bg-green-600 text-white'
                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                            Libres ({{ count($availableTimeSlots['available_slots'] ?? []) }})
                        </button>
                        <button
                            wire:click="setAvailabilityFilter('occupied')"
                            class="flex-1 px-3 py-1.5 text-xs font-medium rounded-md transition-colors
                            {{ $availabilityFilter === 'occupied'
                                ? 'bg-red-600 text-white'
                                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                            Ocupados ({{ count($availableTimeSlots['occupied_slots'] ?? []) }})
                        </button>
                    </div>
                </div>

                <div class="p-4 overflow-y-auto flex-1">

                    @php
                        $hasAvailable = !empty($availableTimeSlots['available_slots']);
                        $hasOccupied = !empty($availableTimeSlots['occupied_slots']);
                        $showAvailable = $availabilityFilter === 'all' || $availabilityFilter === 'available';
                        $showOccupied = $availabilityFilter === 'all' || $availabilityFilter === 'occupied';
                    @endphp

                    @if($showAvailable && $hasAvailable)
                        <div class="mb-4">
                            @if($availabilityFilter === 'all')
                                <h3 class="text-xs font-semibold text-gray-600 mb-2 uppercase tracking-wide">
                                    Horarios Libres
                                </h3>
                            @endif
                            <div class="space-y-1.5">
                                @foreach($availableTimeSlots['available_slots'] as $slot)
                                    <button
                                        type="button"
                                        wire:click="selectTimeSlot('{{ $slot['start'] }}', '{{ $slot['end'] }}')"
                                        class="w-full flex items-center justify-between p-2.5 rounded-lg border-2 transition-all hover:shadow-sm
                                        {{ $start_time === $slot['start'] && $end_time === $slot['end']
                                            ? 'border-green-500 bg-green-50'
                                            : 'border-green-200 bg-white hover:border-green-400 hover:bg-green-50' }}">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                            <div class="text-left">
                                                <div class="text-sm font-semibold text-gray-800">
                                                    {{ $slot['start'] }} - {{ $slot['end'] }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $slot['duration_minutes'] }} min
                                                </div>
                                            </div>
                                        </div>
                                        @if($start_time === $slot['start'] && $end_time === $slot['end'])
                                            <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                                        @else
                                            <span class="material-symbols-outlined text-gray-400 text-lg">arrow_forward</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @elseif($showAvailable && !$hasAvailable)
                        <div class="text-center py-6 bg-yellow-50 rounded-lg">
                            <span class="material-symbols-outlined text-3xl text-yellow-600">event_busy</span>
                            <p class="text-sm text-gray-700 font-medium mt-2">No hay horarios disponibles</p>
                            <p class="text-xs text-gray-500 mt-1">Con intervalo de {{ $timeInterval }} min</p>
                        </div>
                    @endif

                    @if($showOccupied && $hasOccupied)
                        <div>
                            @if($availabilityFilter === 'all')
                                <h3 class="text-xs font-semibold text-gray-600 mb-2 uppercase tracking-wide">
                                    Horarios Ocupados
                                </h3>
                            @endif
                            <div class="space-y-1.5">
                                @foreach($availableTimeSlots['occupied_slots'] as $occupied)
                                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-gray-200 bg-gray-50">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div>
                                            <div class="text-left">
                                                <div class="text-sm font-semibold text-gray-800">
                                                    {{ $occupied['start'] }} - {{ $occupied['end'] }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $occupied['type'] }}
                                                </div>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                {{ $occupied['type'] === 'Entrenamiento' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $occupied['type'] === 'Renta' ? 'bg-purple-100 text-purple-700' : '' }}
                                                {{ $occupied['type'] === 'Partido' ? 'bg-orange-100 text-orange-700' : '' }}">
                                                {{ $occupied['type'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($showOccupied && !$hasOccupied)
                        <div class="text-center py-6 bg-green-50 rounded-lg">
                            <span class="material-symbols-outlined text-3xl text-green-600">check_circle</span>
                            <p class="text-sm text-gray-700 font-medium mt-2">No hay reservas</p>
                            <p class="text-xs text-gray-500 mt-1">Cancha completamente libre</p>
                        </div>
                    @endif

                </div>

                <div class="p-3 border-t border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div class="text-xs text-gray-600">
                            @if($start_time && $end_time)
                                <div class="flex items-center space-x-1.5">
                                    <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>
                                    <span class="font-semibold text-gray-800">{{ $start_time }} - {{ $end_time }}</span>
                                </div>
                            @else
                                <span class="text-gray-500">Selecciona un horario</span>
                            @endif
                        </div>
                        <button
                            wire:click="closeAvailabilityModal"
                            class="px-4 py-1.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
                            Cerrar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    @endif

</div>
