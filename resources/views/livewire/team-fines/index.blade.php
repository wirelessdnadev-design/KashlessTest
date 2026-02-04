<div class="flex flex-col m-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-xgray">MULTAS POR INASISTENCIA</h1>
        <p class="text-sm text-gray-500 mt-1">
            Listado de multas generadas a equipos por inasistencia
        </p>
    </div>

    {{-- Contenedor --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">

        {{-- Filtros --}}
        <div class="bg-white p-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                {{-- Buscar --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Equipo o torneo..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                </div>

                {{-- Torneo --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Torneo</label>
                    <select wire:model.live="tournament_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Todos</option>
                        @foreach($tournaments as $tournament)
                            <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Equipo --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Equipo</label>
                    <select wire:model.live="team_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Todos</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                    <select wire:model.live="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Todos</option>
                        <option value="PENDIENTE">Pendiente</option>
                        <option value="PAGADO">Pagado</option>
                    </select>
                </div>

                {{-- Acciones --}}
                <div class="flex items-end justify-end">
                    @if($search || $tournament_id || $team_id || $status)
                        <button wire:click="resetFilters"
                                class="px-4 py-1.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors gap-1 flex items-center">
                            <span class="material-symbols-outlined">filter_alt_off</span>
                            Limpiar filtros
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Torneo / Partido
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Equipo
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                        Monto
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                        Estado
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                        Pago
                    </th>
                </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($fines as $fine)
                    <tr class="hover:bg-gray-50">

                        {{-- Torneo / Partido --}}
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold">
                                {{ $fine->tournamentMatch->tournament->name }}
                            </div>
                            <div class="text-xs text-gray-500">
                                Jornada {{ $fine->tournamentMatch->matchday }} ·
                                {{ $fine->tournamentMatch->match_date->format('d/m/Y') }}
                            </div>
                        </td>

                        {{-- Equipo --}}
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium">
                                {{ $fine->team->name }}
                            </div>
                        </td>

                        {{-- Monto --}}
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold text-gray-900">
                                ${{ number_format($fine->amount, 2) }}
                            </span>
                        </td>

                        {{-- Estado --}}
                        <td class="px-6 py-4 text-center">
                            @if($fine->status === 'PENDIENTE')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    PENDIENTE
                                </span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    PAGADO
                                </span>
                            @endif
                        </td>

                        {{-- Pago --}}
                        <td class="px-6 py-4 text-center">
                            @if($fine->service_sale_id)
                                <span class="text-xs text-gray-600">
                                    Folio #{{ $fine->service_sale_id }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center text-gray-400">
                                <span class="material-symbols-outlined text-6xl mb-2">receipt_long</span>
                                <p class="text-lg">No se encontraron multas</p>
                                <p class="text-sm">Ajusta los filtros para ver resultados</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

        {{-- Paginación --}}
        @if($fines->hasPages())
            <div class="px-6 pb-4 border-t border-gray-200">
                <div class="mt-6 flex justify-between items-center text-sm">
                    <div class="text-gray-500">
                        Mostrando {{ $fines->count() }} de {{ $fines->total() }} multas
                    </div>
                    <x-pagination :paginator="$fines" />
                </div>
            </div>
        @endif

    </div>
</div>
