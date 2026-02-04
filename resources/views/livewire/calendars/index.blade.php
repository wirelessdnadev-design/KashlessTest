<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CALENDARIO SEMANAL DE RESERVAS</h1>
        <p class="text-xgray-light">{{ $monthYear }}</p>
    </div>

    <!-- Controles y Filtros -->
    <div class="bg-white shadow rounded-lg p-4 m-8">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
            <!-- Navegación del calendario -->
            <div class="flex items-center gap-4">
                <button wire:click="previousWeek" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>

                <h2 class="text-lg font-semibold min-w-[300px] text-center">
                    Semana del {{ $weekStart->format('d') }} al {{ $weekEnd->format('d') }} de {{ $weekStart->locale('es')->isoFormat('MMMM') }}
                </h2>

                <button wire:click="nextWeek" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>

                <button wire:click="goToToday" class="px-4 py-2 bg-black text-white hover:bg-gray-800 rounded-lg text-sm font-medium transition">
                    Hoy
                </button>
            </div>

            <!-- Filtros -->
            <div class="flex items-center gap-3">
                <select wire:model.live="filter_type" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Todos los tipos</option>
                    <option value="rental">Rentas</option>
                    <option value="training">Entrenamientos</option>
                    <option value="match">Partidos</option>
                </select>

                <select wire:model.live="filter_playing_field" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Todas las canchas</option>
                    @foreach($playingFields as $field)
                        <option value="{{ $field->id }}">{{ $field->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Leyenda -->
        <div class="flex flex-wrap gap-6 pt-4 border-t">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-purple-500"></div>
                <span class="text-sm text-gray-700">Rentas</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-blue-500"></div>
                <span class="text-sm text-gray-700">Entrenamientos</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-orange-500"></div>
                <span class="text-sm text-gray-700">Partidos</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-green-100 border-2 border-green-500"></div>
                <span class="text-sm text-gray-700">Disponible</span>
            </div>
        </div>
    </div>

    <!-- Calendario Semanal -->
    <div class="bg-white shadow rounded-lg p-4 m-8 overflow-x-auto">
        <div class="min-w-[1200px]">
            <!-- Cabecera - Días de la semana -->
            <div class="grid grid-cols-8 gap-1 mb-2 sticky top-0 bg-white z-10">
                <div class="p-3 font-bold text-gray-700 text-sm border-b-2 border-gray-300">
                    Hora
                </div>
                @foreach($weekDays as $day)
                    <div class="p-3 text-center border-b-2 {{ $day['isToday'] ? 'border-blue-500 bg-blue-50' : 'border-gray-300' }}">
                        <div class="font-bold text-gray-700 capitalize">{{ $day['dayName'] }}</div>
                        <div class="text-2xl font-bold {{ $day['isToday'] ? 'text-blue-600' : 'text-gray-900' }}">
                            {{ $day['day'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Grid de horarios -->
            @foreach($timeSlots as $timeSlot)
                <div class="grid grid-cols-8 gap-1 border-b border-gray-200">
                    <!-- Columna de hora -->
                    <div class="p-3 text-sm font-semibold text-gray-600 bg-gray-50">
                        {{ $timeSlot }}
                    </div>

                    <!-- Columnas de días -->
                    @foreach($weekDays as $day)
                        @php
                            $hour = (int) substr($timeSlot, 0, 2);
                            $eventStartingHere = $this->getEventStartingInSlot($day['date'], $hour);
                            $isOccupied = $this->isSlotOccupied($day['date'], $hour);
                        @endphp

                        <div class="h-[80px] p-2 relative {{ $day['isToday'] ? 'bg-blue-50/30' : '' }}">
                                @if($eventStartingHere)
                                    @php
                                        $displayData = $this->getEventDisplayData($eventStartingHere);
                                    @endphp

                                    <div
                                        class="absolute left-2 right-2 rounded-lg p-2 shadow-sm cursor-pointer hover:opacity-90 transition z-10
                                        {{ $eventStartingHere['color'] === 'purple' ? 'bg-purple-100 border-l-4 border-purple-500' : '' }}
                                        {{ $eventStartingHere['color'] === 'blue' ? 'bg-blue-100 border-l-4 border-blue-500' : '' }}
                                        {{ $eventStartingHere['color'] === 'orange' ? 'bg-orange-100 border-l-4 border-orange-500' : '' }}"
                                        style="top: {{ $displayData['topOffset'] }}px; height: {{ $displayData['height'] }}px"
                                    >
                                        <div class="text-xs font-bold
                                            {{ $eventStartingHere['color'] === 'purple' ? 'text-purple-900' : '' }}
                                            {{ $eventStartingHere['color'] === 'blue' ? 'text-blue-900' : '' }}
                                            {{ $eventStartingHere['color'] === 'orange' ? 'text-orange-900' : '' }}">
                                            {{ $eventStartingHere['start_time'] }} - {{ $eventStartingHere['end_time'] }}
                                        </div>
                                        <div class="text-sm font-semibold
                                            {{ $eventStartingHere['color'] === 'purple' ? 'text-purple-800' : '' }}
                                            {{ $eventStartingHere['color'] === 'blue' ? 'text-blue-800' : '' }}
                                            {{ $eventStartingHere['color'] === 'orange' ? 'text-orange-800' : '' }}">
                                            {{ $eventStartingHere['title'] }}
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            {{ $eventStartingHere['field'] }}
                                        </div>
                                    </div>
                                @elseif(!$isOccupied)
                                    <div class="h-full bg-green-50 border-2 border-green-300 rounded-lg flex items-center justify-center">
                                        <span class="text-green-600 text-xs font-medium">Disponible</span>
                                    </div>
                                @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
