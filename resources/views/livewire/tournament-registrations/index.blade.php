<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">INSCRIPCIONES A TORNEOS</h1>
        <p class="text-xgray-light">Lista de equipos inscritos en torneos</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_tournament" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los torneos</option>
                    @foreach($tournaments as $tournament)
                        <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_team" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Todos los equipos</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_payment_status" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Estado de pago</option>
                    <option value="paid">Pagado</option>
                    <option value="unpaid">No pagado</option>
                </select>

                <select wire:model.live="filter_has_rest" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Descanso</option>
                    <option value="1">Con descanso</option>
                    <option value="0">Sin descanso</option>
                </select>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha desde</label>
                    <input type="date"
                           wire:model.live="filter_date_from"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                <div class="flex flex-col">
                    <label class="text-xs text-gray-600 mb-1">Fecha hasta</label>
                    <input type="date"
                           wire:model.live="filter_date_to"
                           class="border rounded px-3 py-2 text-sm text-gray-600 border-gray-300">
                </div>

                @if($filter_tournament || $filter_team || $filter_payment_status || $filter_has_rest || $filter_date_from || $filter_date_to)
                    <button wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 underline text-sm">
                        Limpiar filtros
                    </button>
                @endif
            </div>
            @can('create', App\Models\TournamentRegistration::class)
                <a href="{{ route('tournament-registrations.create') }}"
                   class="bg-black text-xwhite px-4 py-2 rounded-lg hover:bg-xgray">Crear</a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Torneo</th>
                    <th class="py-2 px-4">Equipo</th>
                    <th class="py-2 px-4">Grupo</th>
                    <th class="py-2 px-4">Fecha Inscripción</th>
                    <th class="py-2 px-4">Día Fijo</th>
                    <th class="py-2 px-4">Hora Fija</th>
                    <th class="py-2 px-4">Descanso</th>
                    <th class="py-2 px-4">Pago</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($registrations as $registration)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">
                            {{ $registration->tournament->name ?? '-' }}
                        </td>
                        <td class="py-2 px-4">{{ $registration->team->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $registration->group->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $registration->registration_date->format('d/m/Y') }}</td>
                        <td class="py-2 px-4">{{ $registration->weekday_name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            {{ $registration->fixed_time ? \Carbon\Carbon::parse($registration->fixed_time)->format('H:i') : '-' }}
                        </td>
                        <td class="py-2 px-4">
                            @if($registration->had_rest)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    SÍ
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    NO
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            @if($registration->service_sale_id)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    PAGADO
                                </span>
                            @elseif ($registration->group)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    GRATUITO
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    NO PAGADO
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            <span class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $registration->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                    {{ $registration->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-2 px-7 flex">
                            @can('update', $registration)
                                <a href="{{ route('tournament-registrations.edit', $registration->id) }}" title="Editar" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan

                            @if($registration->is_active)
                                    @can('deactivate', $registration)
                                        <a wire:click="confirmDeactivate('{{ $registration->id }}')"
                                           class="text-xred-600 hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                            <span class="material-symbols-outlined">close</span>
                                        </a>
                                    @else
                                        <a
                                            class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                            <span class="material-symbols-outlined">close</span>
                                        </a>
                                    @endcan
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-xgray-light py-4">
                            No hay inscripciones registradas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $registrations->count() }} de {{ $registrations->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$registrations" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivación</h2>
                <p class="mb-6">
                    ¿Estás seguro que deseas desactivar la inscripción de
                    <strong>{{ $registrationToDeactivate->team?->name ?? $registrationToDeactivate->group?->name }}</strong>
                    en el torneo
                    <strong>{{ $registrationToDeactivate->tournament->name }}</strong>?
                </p>

                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
