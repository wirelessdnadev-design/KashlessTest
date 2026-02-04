<div class="flex flex-col m-8">
    {{-- Header con breadcrumb y botón volver --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('tournaments.index') }}"
               class="text-gray-600 hover:text-gray-800 flex items-center gap-1">
                <span class="material-symbols-outlined">arrow_back</span>
                Volver
            </a>
        </div>

        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-xgray">JORNADAS - {{ strtoupper($tournament->name) }}</h1>
                <div class="flex items-center gap-4 mt-2 text-sm bg-gray-50 rounded-lg px-4 py-2">
                    <span class="text-gray-600">
                        <span class="font-semibold">Categoría:</span> {{ $tournament->category->name ?? 'N/A' }}
                    </span>
                    <span class="text-gray-600">
                        <span class="font-semibold">Tipo:</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $tournament->type === 'INTERNO' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ $tournament->type }}
                        </span>
                    </span>
                    <span class="text-gray-600">
                        <span class="font-semibold">Estado:</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $tournament->status === 'PENDIENTE' ? 'bg-gray-100 text-gray-800' : '' }}
                            {{ $tournament->status === 'ACTIVO' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $tournament->status === 'FINALIZADO' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $tournament->status === 'CANCELADO' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $tournament->status }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de partidos --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        {{-- Filtros --}}
        <div class="bg-white p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Búsqueda --}}
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                    <div class="relative">
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               placeholder="Equipos, grupos o cancha..."
                               class="w-full pl-10 pr-4 py-1.5 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <span class="material-symbols-outlined text-sm">search</span>
                    </span>
                    </div>
                </div>

                {{-- Jornada --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jornada</label>
                    <select wire:model.live="selectedMatchday"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        <option value="">Todas</option>
                        @foreach($matchdays as $matchday)
                            <option value="{{ $matchday }}">Jornada {{ $matchday }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                    <select wire:model.live="selectedStatus"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack">
                        <option value="">Todos</option>
                        <option value="ACTIVO">Activo</option>
                        <option value="FINALIZADO">Finalizado</option>
                        <option value="CANCELADO">Cancelado</option>
                    </select>
                </div>

                {{-- Nueva Jornada --}}
                <div class="flex items-end justify-end gap-4">
                    {{-- Botón limpiar filtros --}}
                    @if($search || $selectedMatchday || $selectedStatus || $selectedPhase)
                        <div class="mt-4 flex justify-end">
                            <button wire:click="resetFilters"
                                    class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 flex items-center gap-1">
                                <span class="material-symbols-outlined text-lg">filter_alt_off</span>
                                Limpiar filtros
                            </button>
                        </div>
                    @endif

                    @can('create', App\Models\TournamentMatch::class)
                        <a href="{{ route('tournament-matches.create', $tournament->id) }}"
                           class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 flex items-center gap-2">
                            Crear
                        </a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Fecha/Hora
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Jornada
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Partido
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Resultado
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Cancha
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estado
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acción
                    </th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($matches as $match)
                    <tr class="hover:bg-gray-50">
                        {{-- Fecha/Hora --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $match->match_date->format('d/m/Y') }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $match->start_time }} - {{ $match->end_time }}
                            </div>
                        </td>

                        {{-- Jornada --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">
                                J{{ $match->matchday }}
                            </div>
                            @if($match->group)
                                <div class="text-xs text-gray-500">Grupo {{ $match->group }}</div>
                            @endif
                            @if($match->phase)
                                <div class="text-xs text-gray-500">{{ $match->phase }}</div>
                            @endif
                        </td>

                        {{-- Partido --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="font-medium">
                                    {{ $match->homeTeam?->name ?? $match->homeGroup?->name ?? '' }}
                                </span>
                                <span class="text-gray-400">vs</span>
                                <span class="font-medium">
                                    {{ $match->awayTeam?->name ?? $match->awayGroup?->name ?? '' }}
                                </span>
                            </div>
                        </td>

                        {{-- Resultado --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($match->result)
                                <div class="text-sm font-bold text-gray-900">
                                    {{ $match->result }}
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>

                        {{-- Cancha --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $match->playingField->name }}</div>
                        </td>

                        {{-- Estado --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($match->status === 'ACTIVO')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Activo
                                    </span>
                            @elseif($match->status === 'FINALIZADO')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Finalizado
                                    </span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Cancelado
                                    </span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                @can('update', $match)
                                    <a href="{{ route('tournament-matches.edit', [$tournament->id, $match->id]) }}"
                                       class="text-xblack hover:text-xgray"
                                       title="Editar">
                                        <span class="material-symbols-outlined text-xl">edit</span>
                                    </a>
                                @endcan
                                {{--Boton para llamar el modal de crear multa se usa en index de tournament_matches--}}
                                <a class="text-center">
                                    <livewire:tournament-matches.mark-team-no-show
                                        :match="$match"
                                        :key="'no-show-'.$match->id" />
                                </a>
                                @can('delete', $match)
                                    @if($match->status === 'ACTIVO')
                                        <button wire:click="openCancelModal('{{ $match->id }}')"
                                                class="text-xblack hover:text-xgray"
                                                title="Cancelar">
                                            <span class="material-symbols-outlined text-xl">cancel</span>
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <span class="material-symbols-outlined text-6xl mb-2">sports_soccer</span>
                                <p class="text-lg">No se encontraron partidos</p>
                                <p class="text-sm mt-1">Intenta ajustar los filtros de búsqueda</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        @if($matches->hasPages())
            <div class="px-6 pb-4 border-t border-gray-200">
                <div class="mt-8 flex justify-between items-center text-sm">
                    <div class="text-sm text-gray-500">
                        Mostrando {{ $matches->count() }} de {{ $matches->total() }} resultados
                    </div>
                    <div class="flex">
                        <x-pagination :paginator="$matches" />
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Modal de cancelación --}}
    @if($showCancelModal && $matchToCancel)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
             wire:click.self="$set('showCancelModal', false)">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Cancelar Partido</h3>
                </div>

                <div class="px-6 py-4">
                    <div class="mb-4">
                        <p class="text-sm text-gray-700 mb-2">¿Estás seguro de cancelar este partido?</p>
                        <div class="bg-gray-50 p-3 rounded-md text-sm">
                            <div class="font-medium">{{ $matchToCancel->home_name }} vs {{ $matchToCancel->away_name }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $matchToCancel->match_date->format('d/m/Y') }} - {{ $matchToCancel->start_time }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Razón de cancelación (opcional)
                        </label>
                        <textarea wire:model="cancelReason"
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-xblack focus:border-xblack"
                                  placeholder="Explica el motivo de la cancelación..."></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
                    <button type="button"
                            wire:click="$set('showCancelModal', false)"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="button"
                            wire:click="cancelMatch"
                            class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700">
                        Confirmar Cancelación
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
