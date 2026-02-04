<div class="flex flex-col m-8">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('teams.index') }}"
               class="text-xgray hover:text-xblack transition-colors">
                <span class="material-symbols-outlined text-3xl">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-xgray">{{ $team->name }}</h1>
                <p class="text-gray-500">Jugadores del equipo</p>
            </div>
        </div>
    </div>

    {{-- Estadísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-gray-500 text-xs uppercase">Total Jugadores</div>
            <div class="text-2xl font-bold text-black mt-1">{{ number_format($stats['total']) }}</div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        {{-- Botones para agregar --}}
        <div class="flex gap-3 justify-end mb-4">
            @can('update', $team)
                <button wire:click="openAddPlayerModal"
                        class="bg-xblack text-white px-4 py-2 rounded-lg hover:bg-xgray transition flex items-center gap-2">
                    <span class="material-symbols-outlined">add</span>
                    Agregar Jugador
                </button>
            @endcan
        </div>

        {{-- Mensajes Flash --}}
        @if (session()->has('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabla de jugadores --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Información</th>
                    <th class="py-2 px-4">Fecha Agregado</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($teamPlayers as $teamPlayer)
                    <tr class="border-b hover:bg-gray-50 text-gray-700 border-gray-300">
                        <td class="py-2 px-4 font-semibold text-black">
                            {{ $teamPlayer->player_name }}
                        </td>
                        <td class="py-2 px-4">
                            <div class="text-xs">
                                @if($teamPlayer->playerCix)
                                    @if($teamPlayer->playerCix->type)
                                        <div class="text-gray-600">Tipo: {{ $teamPlayer->playerCix->type }}</div>
                                    @endif
                                @elseif($teamPlayer->playerFut)
                                    @if($teamPlayer->playerFut->email)
                                        <div class="text-gray-600">{{ $teamPlayer->playerFut->email }}</div>
                                    @endif
                                    @if($teamPlayer->playerFut->phone)
                                        <div class="text-gray-600">{{ $teamPlayer->playerFut->phone }}</div>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="py-2 px-4 text-xs text-gray-500">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $teamPlayer->created_at->format('d/m/Y H:i') }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            @can('update', $team)
                                <button wire:click="confirmRemove('{{ $teamPlayer->id }}')"
                                        class="text-xred hover:text-xred-700"
                                        title="Eliminar">
                                    <span class="material-symbols-outlined">close</span>
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-5xl mb-2">group_off</span>
                                <p>No hay jugadores en este equipo</p>
                                <p class="text-xs mt-1">Agrega jugadores usando los botones superiores</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        @if($teamPlayers->total() > 0)
            <div class="mt-6 flex justify-between items-center text-sm text-gray-500">
                <div class="text-black">
                    Mostrando {{ $teamPlayers->count() }} de {{ $teamPlayers->total() }} jugadores
                </div>
                <div>
                    <x-pagination :paginator="$teamPlayers" />
                </div>
            </div>
        @endif
    </div>

    {{-- Modal de búsqueda de jugadores --}}
    @if($showSearchModal)
        <div class="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4"
             wire:click.self="$set('showSearchModal', false)">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[80vh] flex flex-col">
                {{-- Header --}}
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-xgray">
                        Agregar Jugador
                    </h3>
                    <button type="button"
                            wire:click="$set('showSearchModal', false)"
                            class="text-gray-400 hover:text-gray-600">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                {{-- Búsqueda --}}
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="relative">
                        <input type="text"
                               wire:model.live.debounce.300ms="searchPlayer"
                               placeholder="Buscar por nombre{{ $playerType === 'customers' ? ', email o teléfono' : '' }}..."
                               autofocus
                               class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-md focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <span class="material-symbols-outlined">search</span>
                        </span>
                    </div>
                </div>

                {{-- Resultados --}}
                <div class="flex-1 overflow-y-auto px-6 py-4">
                    @if(strlen($searchPlayer) < 2)
                        <div class="text-center py-12 text-gray-500">
                            <span class="material-symbols-outlined text-5xl mb-3">search</span>
                            <p>Escribe al menos 2 caracteres para buscar</p>
                        </div>
                    @elseif(count($playerSearchResults) > 0)
                        <div class="space-y-2">
                            @foreach($playerSearchResults as $player)
                                <button type="button"
                                        wire:click="addPlayer('{{ $player->id }}')"
                                        class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="font-medium text-sm text-xblack">{{ $player->full_name }}</div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                @if($playerType === 'kids')
                                                    @if($player->type)
                                                        <span class="mr-2">Tipo: {{ $player->type }}</span>
                                                    @endif
                                                @else
                                                    @if($player->email)
                                                        <div>{{ $player->email }}</div>
                                                    @endif
                                                    @if($player->phone)
                                                        <div>{{ $player->phone }}</div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                        <span class="material-symbols-outlined text-green-600">add_circle</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <span class="material-symbols-outlined text-5xl mb-3">search_off</span>
                            <p>No se encontraron jugadores</p>
                            <p class="text-xs mt-2">Intenta con otro término de búsqueda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Modal de confirmación de eliminación --}}
    @if($confirmingRemove && $playerToRemove)
        <div class="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-lg font-bold mb-4">Confirmar eliminación</h2>
                <p class="mb-6">
                    ¿Estás seguro de que deseas eliminar a
                    <strong>{{ $playerToRemove->player_name }}</strong> del equipo?
                </p>
                <p class="text-sm text-gray-500 mb-6">
                    Esta acción no se puede deshacer.
                </p>
                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('confirmingRemove', false)"
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="removePlayer"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
