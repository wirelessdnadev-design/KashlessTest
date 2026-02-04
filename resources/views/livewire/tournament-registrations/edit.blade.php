<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">MODIFICAR INSCRIPCIÓN</h1>
        <p class="text-xgray-light">Modifica la información de la inscripción</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <x-label for="tournament_id" value="Torneo *" />
                    <select wire:model.live="tournament_id"
                            id="tournament_id"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona un torneo</option>
                        @foreach($tournaments as $tournament)
                            <option value="{{ $tournament->id }}">
                                {{ $tournament->name }} - {{ $tournament->type }}
                            </option>
                        @endforeach
                    </select>
                    @error('tournament_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                @if($showGroups)
                    <div class="lg:col-span-2">
                        <x-label value="Tipo de Inscripción *" class="mb-2" />
                        <div class="flex gap-6">
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    wire:model.live="registration_type"
                                    value="team"
                                    class="w-4 h-4 text-black bg-gray-100 border-gray-300 focus:ring-black focus:ring-2"
                                />
                                <span class="ml-2 text-sm font-medium text-gray-900">Equipo</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    wire:model.live="registration_type"
                                    value="group"
                                    class="w-4 h-4 text-black bg-gray-100 border-gray-300 focus:ring-black focus:ring-2"
                                />
                                <span class="ml-2 text-sm font-medium text-gray-900">Grupo</span>
                            </label>
                        </div>
                    </div>
                @endif

                @if(!$showGroups || $registration_type === 'team')
                    <div>
                        <x-label for="team_search" value="Equipo *" class="mb-1" />
                        <div class="relative" x-data="{ open: @entangle('showTeamDropdown') }">
                            <input
                                type="text"
                                id="team_search"
                                wire:model.live.debounce.300ms="teamSearch"
                                @focus="$wire.showTeamDropdown = true"
                                placeholder="Buscar por nombre..."
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                                autocomplete="off"
                            />

                            @if($team_id)
                                <button
                                    type="button"
                                    wire:click="clearTeam"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif

                            <div
                                x-show="open && {{ count($filteredTeams) > 0 }}"
                                @click.away="open = false"
                                class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"
                            >
                                @foreach($filteredTeams as $team)
                                    <div
                                        wire:click="selectTeam('{{ $team->id }}')"
                                        class="px-4 py-2 hover:bg-gray-100 cursor-pointer {{ $team_id === $team->id ? 'bg-blue-50' : '' }}"
                                    >
                                        <div class="font-medium text-gray-900">{{ $team->name }}</div>
                                        @if($team->short_name)
                                            <div class="text-sm text-gray-500">{{ $team->short_name }}</div>
                                        @endif
                                        @if($team->representative)
                                            <div class="text-xs text-gray-400">Rep: {{ $team->representative->full_name }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @error('team_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                @endif

                @if($showGroups && $registration_type === 'group')
                    <div>
                        <x-label for="group_id" value="Grupo *" />
                        <select wire:model.defer="group_id"
                                id="group_id"
                                class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                            <option value="">Selecciona un grupo</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                        @error('group_id')
                        <span class="text-xred-600 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <div>
                    <x-label for="registration_date" value="Fecha de Inscripción *" />
                    <x-input
                        id="registration_date"
                        type="date"
                        wire:model.defer="registration_date"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('registration_date')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="fixed_weekday" value="Día Fijo de Juego" />
                    <select wire:model.defer="fixed_weekday"
                            id="fixed_weekday"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Ninguno</option>
                        @foreach($availableWeekdays as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('fixed_weekday')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="fixed_time" value="Hora Fija de Juego" />
                    <x-input
                        id="fixed_time"
                        type="time"
                        wire:model.defer="fixed_time"
                        class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    />
                    @error('fixed_time')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model.defer="had_rest"
                            class="w-4 h-4 text-black bg-gray-100 border-gray-300 rounded focus:ring-black focus:ring-2"
                        />
                        <span class="ml-2 text-sm font-medium text-gray-900">¿Tuvo descanso?</span>
                    </label>
                </div>

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('tournament-registrations.index') }}"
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
