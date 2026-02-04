<div class="flex flex-col m-8">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('tournaments.index') }}" class="hover:text-gray-700">Torneos</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <a href="{{ route('tournament-matches.index', $tournament->id) }}" class="hover:text-gray-700">{{ $tournament->name }}</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-gray-700">Nuevo Partido</span>
        </div>

        <h1 class="text-2xl font-bold text-xgray">CREAR PARTIDO</h1>
        <p class="text-gray-500">{{ $tournament->name }}</p>
    </div>
    {{-- Formulario --}}
    <form wire:submit.prevent="save">
        <div class="bg-white rounded-lg shadow p-6 space-y-6">

            {{-- Participantes --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Participantes</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Participante Local --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Local <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.live="home_participant_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                            <option value="">Seleccionar participante</option>
                            @foreach($participants as $participant)
                                <option value="{{ $participant->participant_id }}">
                                    {{ $participant->participant_name }} ({{ $participant->participant_type_label }})
                                </option>
                            @endforeach
                        </select>
                        @error('home_participant_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Participante Visitante --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Visitante <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.live="away_participant_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                            <option value="">Seleccionar participante</option>
                            @foreach($participants as $participant)
                                <option value="{{ $participant->participant_id }}"
                                        @if($home_participant_id && $participant->participant_id === $home_participant_id) disabled @endif>
                                    {{ $participant->participant_name }} ({{ $participant->participant_type_label }})
                                </option>
                            @endforeach
                        </select>
                        @error('away_participant_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Información del Partido --}}
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Información del Partido</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    {{-- Jornada --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jornada <span class="text-red-500">*</span>
                        </label>
                        <input type="number"
                               wire:model="matchday"
                               min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        @error('matchday') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Grupo --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Grupo</label>
                        <input type="text"
                               wire:model="group"
                               placeholder="Ej: A, B, C"
                               maxlength="10"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        @error('group') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Fase --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fase</label>
                        <select wire:model="phase"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                            <option value="">Seleccionar fase</option>
                            <option value="Jornada">Jornada</option>
                            <option value="Grupos">Grupos</option>
                            <option value="Octavos de Final">Octavos de Final</option>
                            <option value="Cuartos de Final">Cuartos de Final</option>
                            <option value="Semifinal">Semifinal</option>
                            <option value="Tercer Lugar">Tercer Lugar</option>
                            <option value="Final">Final</option>
                        </select>
                        @error('phase') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Arbitraje --}}
                    <div>
                        @if($home_participant_type === 'team' || $away_participant_type === 'team')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Arbitraje</label>
                                <select wire:model="referee_fee_type"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                                    <option value="">Seleccionar Arbitraje</option>
                                    @foreach($refereeFees as $refereeFee)
                                        <option value="{{ $refereeFee->id }}">{{ $refereeFee->name }}({{$refereeFee->category->name}})</option>
                                    @endforeach
                                </select>
                                @error('referee_fee_type') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Fecha, Hora y Cancha --}}
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Programación</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    {{-- Fecha --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Fecha <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               wire:model.blur="match_date"
                               min="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        @error('match_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Cancha --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Cancha <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.change="playing_field_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                            <option value="">Seleccionar cancha</option>
                            @foreach($playingFields as $field)
                                <option value="{{ $field->id }}">{{ $field->name }}</option>
                            @endforeach
                        </select>
                        @error('playing_field_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Botón Ver Disponibilidad --}}
                <div class="md:col-span-4 mb-4">
                    <button type="button" wire:click="openAvailabilityModal"
                            class="w-full py-3 px-4 bg-blue-50 border-2 border-blue-300 rounded-lg hover:bg-blue-100 transition-colors
                            {{ !$playing_field_id || !$match_date ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ !$playing_field_id || !$match_date ? 'disabled' : '' }}>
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
                    @if(!$playing_field_id || !$match_date)
                        <p class="text-xs text-gray-500 mt-1 text-center">
                            Selecciona una cancha y fecha para ver disponibilidad
                        </p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Hora Inicio --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Hora Inicio <span class="text-red-500">*</span>
                        </label>
                        <input type="time" wire:model="start_time" disabled
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        @error('start_time') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Hora Fin --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Hora Fin <span class="text-red-500">*</span>
                        </label>
                        <input type="time" wire:model="end_time" disabled
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        @error('end_time') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Resultado (opcional) --}}
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Resultado (Opcional)</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Goles Local</label>
                        <input type="number"
                               wire:model="home_score"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Goles Visitante</label>
                        <input type="number"
                               wire:model="away_score"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penales Local</label>
                        <input type="number"
                               wire:model="home_penalties"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penales Visitante</label>
                        <input type="number"
                               wire:model="away_penalties"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                    </div>
                </div>
            </div>

            {{-- Estado --}}
            <div class="border-t pt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Estado <span class="text-red-500">*</span>
                </label>
                <select wire:model="status"
                        class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                    <option value="ACTIVO">Activo</option>
                    <option value="FINALIZADO">Finalizado</option>
                    <option value="CANCELADO">Cancelado</option>
                </select>
                @error('status') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Botones --}}
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('tournament-matches.index', $tournament->id) }}"
               class="bg-white py-2 px-6 border border-xred rounded-md shadow-sm text-sm font-semibold text-xred hover:bg-red-50 focus:outline-none">
                CANCELAR
            </a>
            <button type="submit"
                    class="py-2 px-8 bg-black text-white rounded-md text-sm font-semibold hover:bg-gray-800">
                GUARDAR
            </button>
        </div>
    </form>

    @if($showAvailabilityModal)
        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg w-full max-w-lg max-h-[80vh] overflow-hidden flex flex-col shadow-xl">

                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h2 class="text-base font-bold text-gray-800">Disponibilidad de Cancha</h2>
                            <p class="text-xs text-gray-600 mt-1">
                                {{ \Carbon\Carbon::parse($match_date)->format('d/m/Y') }} -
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
                            <option value="30">30 minutos</option>
                            <option value="60">1 hora</option>
                            <option value="90">1.5 horas</option>
                            <option value="120">2 horas</option>
                            <option value="180">3 horas</option>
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
