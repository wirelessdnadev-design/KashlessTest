<div>
    <div class="flex flex-col m-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">CAMPAÑAS DE NOTIFICACIONES</h1>
                <p class="text-gray-600">Envía notificaciones masivas personalizadas a grupos específicos</p>
            </div>
            @can('create', App\Models\NotificationCampaign::class)
                <a href="{{ route('notification-campaigns.create') }}"
                   class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                    + Nueva Campaña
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

            <select wire:model.live="filter_status" class="border rounded px-3 py-2 text-sm">
                <option value="">Todos los estados</option>
                <option value="DRAFT">Borrador</option>
                <option value="SENDING">Enviando</option>
                <option value="SENT">Enviado</option>
                <option value="FAILED">Fallido</option>
            </select>

            <select wire:model.live="filter_recipient_base" class="border rounded px-3 py-2 text-sm">
                <option value="">Todos los destinatarios</option>
                @foreach($recipientBases as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Destinatarios</th>
                    <th class="py-2 px-4">Canales</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Progreso</th>
                    <th class="py-2 px-4">Fecha Creación</th>
                    <th class="py-2 px-4">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($campaigns as $campaign)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-2 px-4">
                            <div class="font-semibold">{{ $campaign->name }}</div>
                            @if($campaign->description)
                                <div class="text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($campaign->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            <div class="text-sm">
                                <span class="font-semibold">{{ number_format($campaign->total_recipients) }}</span>
                                <span class="text-gray-500">destinatarios</span>
                            </div>
                            <div class="text-xs text-gray-500">{{ $recipientBases[$campaign->recipient_base] ?? $campaign->recipient_base }}</div>
                        </td>
                        <td class="py-2 px-4">
                            <div class="flex gap-2">
                                @if($campaign->send_email)
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Email</span>
                                @endif
                                @if($campaign->send_sms)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">SMS</span>
                                @endif
                                @if($campaign->send_whatsapp)
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">WhatsApp</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-2 px-4">
                            @php
                                $statusColors = [
                                    'DRAFT'   => 'bg-gray-100 text-gray-800',
                                    'READY'   => 'bg-blue-100 text-blue-800',
                                    'SENDING' => 'bg-yellow-100 text-yellow-800',
                                    'SENT'    => 'bg-green-100 text-green-800',
                                    'FAILED'  => 'bg-red-100 text-red-800',
                                ];
                                $statusNames = [
                                    'DRAFT'   => 'Borrador',
                                    'SENDING' => 'Enviando',
                                    'SENT'    => 'Enviado',
                                    'FAILED'  => 'Fallido',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$campaign->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusNames[$campaign->status] ?? $campaign->status }}
                                </span>
                        </td>
                        <td class="py-2 px-4">
                            @if($campaign->total_recipients > 0)
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    {{-- Barra de éxito (verde) --}}
                                    <div class="bg-green-600 h-2 rounded-full"
                                         style="width: {{ $campaign->progress_percentage }}%"></div>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    <span class="text-green-600 font-semibold">{{ $campaign->sent_count }} enviados</span>
                                    @if($campaign->failed_count > 0)
                                        <span class="text-red-600">/ {{ $campaign->failed_count }} fallidos</span>
                                    @endif
                                    / {{ $campaign->total_recipients }} total
                                    ({{ number_format($campaign->progress_percentage, 1) }}%)
                                </div>
                            @else
                                <span class="text-xs text-gray-400">Sin destinatarios</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-xs text-gray-500">
                            {{ $campaign->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="py-2 px-4 flex gap-2">
                            @can('view', $campaign)
                                <a href="{{ route('notification-campaigns.show', $campaign->id) }}"
                                   class="text-xblack hover:text-xgray" title="Ver detalles">
                                    <span class="material-symbols-outlined">visibility</span>
                                </a>
                            @endcan
                                @if($campaign->status === 'DRAFT' && $campaign->total_recipients > 0)
                                    @can('send', $campaign)
                                        <button wire:click="confirmSend('{{ $campaign->id }}')"
                                                class="text-green-600 hover:text-green-800" title="Enviar campaña">
                                            <span class="material-symbols-outlined">send</span>
                                        </button>
                                    @endcan
                                @endif

                                @if($campaign->status === 'DRAFT')
                                    @can('update', $campaign)
                                        <a href="{{ route('notification-campaigns.edit', $campaign->id) }}"
                                           class="text-black hover:text-gray-600" title="Editar">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                    @endcan

                                    @can('delete', $campaign)
                                        <button wire:click="confirmDelete('{{ $campaign->id }}')"
                                                class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    @endcan
                                @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-400">
                            No se encontraron campañas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $campaigns->links() }}
        </div>
    </div>

    {{-- Modal de confirmación de eliminación --}}
    @if($confirmingDelete)
        <div class="fixed inset-0 bg-black/20 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-lg font-bold mb-4">Confirmar Eliminación</h3>

                <p class="text-gray-600 mb-6">
                    ¿Estás seguro de que deseas eliminar la campaña
                    <strong>"{{ $campaignToDelete->name }}"</strong>?
                </p>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-yellow-400">warning</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Esta acción no se puede deshacer. Se eliminarán todos los destinatarios asociados.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('confirmingDelete', false)"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancelar
                    </button>
                    <button wire:click="delete"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal de confirmación de envío --}}
    @if($confirmingSend)
        <div class="fixed inset-0 bg-black/20 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-lg font-bold mb-4">Confirmar Envío de Campaña</h3>

                <p class="text-gray-600 mb-4">
                    ¿Estás seguro de que deseas enviar la campaña
                    <strong>"{{ $campaignToSend->name }}"</strong>?
                </p>

                {{-- Resumen de envío --}}
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-400">info</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700 font-semibold mb-2">
                                Se enviarán notificaciones a {{ number_format($campaignToSend->total_recipients) }} destinatarios
                            </p>
                            <div class="flex flex-col gap-1 text-xs text-blue-600">
                                @if($campaignToSend->send_email)
                                    <div>Email: Sí</div>
                                @endif
                                @if($campaignToSend->send_sms)
                                    <div>SMS: Sí</div>
                                @endif
                                @if($campaignToSend->send_whatsapp)
                                    <div>WhatsApp: Sí</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-yellow-400">warning</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Una vez enviada, esta acción no se puede deshacer. La campaña se procesará en segundo plano.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('confirmingSend', false)"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancelar
                    </button>
                    <button wire:click="sendCampaign"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">send</span>
                        Enviar Campaña
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
