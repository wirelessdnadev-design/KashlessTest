<div>
    {{-- Botón que abre el modal --}}
    <button
        wire:click="openModal"
        class="text-red-600 hover:text-red-800 flex items-center gap-1 text-sm"
        title="Marcar inasistencia">
        <span class="material-symbols-outlined text-lg">scoreboard</span>
    </button>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeModal">

            <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
                {{-- Header --}}
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Registrar inasistencia
                    </h3>
                </div>

                {{-- Body --}}
                <div class="px-6 py-4 space-y-4">
                    <div class="bg-gray-50 rounded-md p-3 text-sm">
                        <div class="font-medium">
                            {{ $match->home_name }} vs {{ $match->away_name }}
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $match->match_date->format('d/m/Y') }} · {{ $match->formatted_start_time }}
                        </div>
                    </div>

                    {{-- Selección de equipo --}}
                    <div>
                        <label class="block text-left text-sm font-medium text-gray-700 mb-1">
                            Equipo que no asistió
                        </label>

                        <select
                            wire:model="selectedTeamId"
                            class="w-full px-3 py-2 border rounded-md focus:ring-xblack focus:border-xblack">
                            <option value="">Seleccionar equipo</option>

                            @if($match->homeTeam)
                                <option value="{{ $match->homeTeam->id }}">
                                    {{ $match->homeTeam->name }}
                                </option>
                            @endif

                            @if($match->awayTeam)
                                <option value="{{ $match->awayTeam->id }}">
                                    {{ $match->awayTeam->name }}
                                </option>
                            @endif
                        </select>

                        @error('selectedTeamId')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-left text-sm font-medium text-gray-700 mb-1">
                            Servicio de multa por inasistencia
                        </label>
                        <select wire:model="selectedFineService"
                                class="w-full border rounded-md px-3 py-2">
                            <option value="">Seleccione servicio</option>
                            @foreach($fineServices as $key => $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->name }} - ${{ number_format($service->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('selectedFineService')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Advertencia --}}
                    <div class="flex flex-col space-y-1 bg-yellow-50 border border-yellow-200 rounded-md p-4 text-xs text-yellow-800 leading-relaxed">
                        <span>Esta acción generará una multa automática por inasistencia.</span>
                        <span class="font-medium">El pago será obligatorio.</span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
                    <button
                        wire:click="closeModal"
                        class="bg-white py-2 px-6 border border-xred rounded-md shadow-sm text-sm font-semibold text-xred hover:bg-red-50 focus:outline-none">
                        Cancelar
                    </button>

                    <button
                        wire:click="confirmNoShow"
                        class="py-2 px-8 bg-black text-white rounded-md text-sm font-semibold hover:bg-gray-800">
                        Confirmar Inasistencia
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
