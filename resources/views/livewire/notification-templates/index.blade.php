<div>
    <div class="flex flex-col m-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">PLANTILLAS DE NOTIFICACIONES</h1>
                <p class="text-xgray-light">Configura notificaciones automáticas por eventos</p>
            </div>
            @can('create', App\Models\NotificationTemplate::class)
                <a href="{{ route('notification-templates.create') }}"
                   class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                    Crear Plantilla
                </a>
            @endcan
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6 m-8">
        <!-- Filtros -->
        <div class="flex flex-wrap gap-4 mb-4">
            <input type="text"
                   wire:model.live.debounce.500ms="search"
                   placeholder="Buscar por nombre..."
                   class="border rounded px-3 py-2 text-sm min-w-[200px]" />

            <select wire:model.live="filter_event" class="border rounded px-3 py-2 text-sm">
                <option value="">Todos los eventos</option>
                @foreach($events as $key => $event)
                    <option value="{{ $key }}">{{ $event['name'] }}</option>
                @endforeach
            </select>

            <select wire:model.live="filter_active" class="border rounded px-3 py-2 text-sm">
                <option value="">Todos los estados</option>
                <option value="1">Activos</option>
                <option value="0">Inactivos</option>
            </select>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Evento</th>
                    <th class="py-2 px-4">Canales</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($templates as $template)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-2 px-4 font-semibold">{{ $template->name }}</td>
                        <td class="py-2 px-4">
                                <span class="rounded">
                                    {{ $events[$template->event_type]['name'] ?? $template->event_type }}
                                </span>
                        </td>
                        <td class="py-2 px-4">
                            <div class="flex gap-2">
                                @if($template->send_email)
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Email</span>
                                @endif
                                @if($template->send_sms)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">SMS</span>
                                @endif
                                @if($template->send_whatsapp)
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">WhatsApp</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-2 px-4">
                            <span class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $template->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                {{ $template->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-2 px-4 flex gap-2">
                            @can('update', $template)
                                <a href="{{ route('notification-templates.edit', $template->id) }}"
                                   class="text-black hover:text-gray-600">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            @can('deactivate', $template)
                                @if($template->is_active)
                                    <a wire:click="confirmDeactivate('{{ $template->id }}')"
                                       class="text-xred-600 hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-400">
                            No se encontraron plantillas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $templates->count() }} de {{ $templates->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$templates" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar Desactivación</h2>
                <p class="text-gray-600 mb-6">
                    ¿Estás seguro de que deseas desactivar la plantilla
                    <strong>"{{ $templateToDeactivate->name }}"</strong>?
                </p>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-yellow-400">warning</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Al desactivar esta plantilla, la notificacion automática para el evento
                                <strong>"{{ $this->availableEvents[$templateToDeactivate->event_type]['name'] ?? $templateToDeactivate->event_type }}"</strong>
                                dejará de enviarse.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-xred text-white rounded hover:bg-xred-600">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
