<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">ARBITRAJES</h1>
        <p class="text-gray-500">Lista de Arbitrajes</p>
    </div>
    <!-- Lista de Arbitrajes -->
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="bg-white flex justify-between items-center mb-4">
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                {{-- Torneo --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Torneo</label>
                    <select wire:model.live="filter_tournament" class="w-full border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                        <option value="">Todos los torneos</option>
                        @foreach($tournaments as $tournament)
                            <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Equipo --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Equipo</label>
                    <select wire:model.live="filter_team" class="w-full border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                        <option value="">Todos los equipos</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado de Pago --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                    <select wire:model.live="filter_payment_status" class="w-full border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                        <option value="">Estado de pago</option>
                        <option value="paid">Pagado</option>
                        <option value="unpaid">Pendiente</option>
                    </select>
                </div>

                {{-- Fecha desde --}}
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Fecha desde</label>
                    <input type="date" wire:model.live="filter_date_from"
                           class="w-full border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                {{-- Fecha hasta --}}
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Fecha hasta</label>
                    <input type="date" wire:model.live="filter_date_to"
                           class="w-full border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                {{-- Nueva Jornada --}}
                <div class="flex items-end justify-end gap-4">
                    @if($filter_tournament || $filter_team || $filter_payment_status || $filter_date_from || $filter_date_to)
                        <button wire:click="clearFilters" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">filter_alt_off</span>
                            Limpiar filtros
                        </button>
                    @endif
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b">
                <tr>
                    <th class="py-2 px-4">Equipo</th>
                    <th class="py-2 px-4">Torneo</th>
                    <th class="py-2 px-4">Partido</th>
                    <th class="py-2 px-4">Monto</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Fecha Pago</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($refereeFees as $refereeFee)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $refereeFee->team->name }}</td>
                        <td class="py-2 px-4">{{ $refereeFee->tournamentMatch->tournament->name }}</td>
                        <td class="py-2 px-4">
                            <div class="text-sm font-semibold text-gray-900">
                                J{{ $refereeFee->tournamentMatch->matchday }}
                            </div>
                            @if($refereeFee->tournamentMatch->group)
                                <div class="text-xs text-gray-500">Grupo {{ $refereeFee->tournamentMatch->group }}</div>
                            @endif
                            @if($refereeFee->tournamentMatch->phase)
                                <div class="text-xs text-gray-500">{{ $refereeFee->tournamentMatch->phase }}</div>
                           @endif
                        </td>
                        <td class="py-2 px-4">${{ $refereeFee->amount }}</td>
                        <td class="py-2 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $refereeFee->status === 'PENDIENTE' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $refereeFee->status === 'PAGADO' ? 'bg-green-100 text-xgreen' : '' }}">
                                {{ $refereeFee->status }}
                            </span>
                        </td>
                        <td class="py-2 px-4">
                            {{ $refereeFee->paid_at ? $refereeFee->paid_at->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            <a href="{{--{{ route('team-match-referee-fees.edit', $refereeFee) }}--}}" title="Editar"
                               class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 py-4">
                            No hay arbitrajes registrados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-8 flex justify-between items-center text-sm">
            <div class="text-sm text-gray-500">
                Mostrando {{ $refereeFees->count() }} de {{ $refereeFees->total() }} resultados
            </div>
            <div class="flex">
                <x-pagination :paginator="$refereeFees" />
            </div>
        </div>
    </div>
</div>
