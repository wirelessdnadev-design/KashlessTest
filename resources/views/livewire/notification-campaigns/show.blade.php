<div>
    <div class="flex flex-col m-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">{{ $campaign->name }}</h1>
                <p class="text-gray-600">Detalles de la campaña de notificaciones</p>
            </div>
            <a href="{{ route('notification-campaigns.index') }}"
               class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50">
                ← Volver
            </a>
        </div>
    </div>

    {{-- Resumen de la campaña --}}
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Estado --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Estado</h3>
                @php
                    $statusColors = [
                        'DRAFT' => 'bg-gray-100 text-gray-800',
                        'READY' => 'bg-blue-100 text-blue-800',
                        'SENDING' => 'bg-yellow-100 text-yellow-800',
                        'SENT' => 'bg-green-100 text-green-800',
                        'FAILED' => 'bg-red-100 text-red-800',
                    ];
                    $statusNames = [
                        'DRAFT' => 'Borrador',
                        'READY' => 'Listo',
                        'SENDING' => 'Enviando',
                        'SENT' => 'Enviado',
                        'FAILED' => 'Fallido',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$campaign->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $statusNames[$campaign->status] ?? $campaign->status }}
                </span>
            </div>

            {{-- Total destinatarios --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Total Destinatarios</h3>
                <p class="text-2xl font-bold">{{ number_format($campaign->total_recipients) }}</p>
            </div>

            {{-- Enviados --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Enviados</h3>
                <p class="text-2xl font-bold text-green-600">{{ number_format($campaign->sent_count) }}</p>
            </div>

            {{-- Fallidos --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Fallidos</h3>
                <p class="text-2xl font-bold text-red-600">{{ number_format($campaign->failed_count) }}</p>
            </div>
        </div>

        {{-- Barra de progreso --}}
        @if($campaign->total_recipients > 0)
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-4">Progreso de Envío</h3>

                {{-- Progreso General --}}
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Progreso General</span>
                        <span class="text-sm font-medium text-gray-700">
                    {{ number_format($campaign->completion_percentage, 1) }}%
                </span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-4 relative overflow-hidden">
                        <div class="bg-green-600 h-4 absolute left-0 transition-all"
                             style="width: {{ $campaign->progress_percentage }}%"></div>

                        @if($campaign->failed_count > 0)
                            @php
                                $failedPercentage = ($campaign->failed_count / $campaign->total_recipients) * 100;
                            @endphp
                            <div class="bg-red-500 h-4 absolute transition-all"
                                 style="left: {{ $campaign->progress_percentage }}%; width: {{ $failedPercentage }}%"></div>
                        @endif
                    </div>

                    <div class="flex gap-4 mt-2 text-sm">
                        <span class="text-green-600">✓ {{ $campaign->sent_count }} enviados</span>
                        @if($campaign->failed_count > 0)
                            <span class="text-red-600">✗ {{ $campaign->failed_count }} fallidos</span>
                        @endif
                        @if($campaign->pending_count > 0)
                            <span class="text-gray-600">⏳ {{ $campaign->pending_count }} pendientes</span>
                        @endif
                    </div>
                </div>

                {{-- Progreso por Canal --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Email --}}
                    @if($campaign->send_email)
                        @php $emailStats = $campaign->email_stats; @endphp
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <h4 class="font-semibold text-blue-900">Email</h4>
                            </div>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Enviados:</span>
                                    <span class="font-semibold text-green-600">{{ $emailStats['sent'] }}</span>
                                </div>
                                @if($emailStats['failed'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Fallidos:</span>
                                        <span class="font-semibold text-red-600">{{ $emailStats['failed'] }}</span>
                                    </div>
                                @endif
                                @if($emailStats['skipped'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Omitidos:</span>
                                        <span class="font-semibold text-gray-500">{{ $emailStats['skipped'] }}</span>
                                    </div>
                                @endif
                            </div>

                            @php
                                $emailTotal = $emailStats['sent'] + $emailStats['failed'] + $emailStats['skipped'];
                                $emailSuccessRate = $emailTotal > 0 ? ($emailStats['sent'] / $emailTotal) * 100 : 0;
                            @endphp
                            <div class="mt-3">
                                <div class="w-full bg-blue-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $emailSuccessRate }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600 mt-1">{{ number_format($emailSuccessRate, 1) }}% exitoso</span>
                            </div>
                        </div>
                    @endif

                    {{-- SMS --}}
                    @if($campaign->send_sms)
                        @php $smsStats = $campaign->sms_stats; @endphp
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <h4 class="font-semibold text-green-900">SMS</h4>
                            </div>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Enviados:</span>
                                    <span class="font-semibold text-green-600">{{ $smsStats['sent'] }}</span>
                                </div>
                                @if($smsStats['failed'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Fallidos:</span>
                                        <span class="font-semibold text-red-600">{{ $smsStats['failed'] }}</span>
                                    </div>
                                @endif
                                @if($smsStats['skipped'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Omitidos:</span>
                                        <span class="font-semibold text-gray-500">{{ $smsStats['skipped'] }}</span>
                                    </div>
                                @endif
                            </div>

                            @php
                                $smsTotal = $smsStats['sent'] + $smsStats['failed'] + $smsStats['skipped'];
                                $smsSuccessRate = $smsTotal > 0 ? ($smsStats['sent'] / $smsTotal) * 100 : 0;
                            @endphp
                            <div class="mt-3">
                                <div class="w-full bg-green-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: {{ $smsSuccessRate }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600 mt-1">{{ number_format($smsSuccessRate, 1) }}% exitoso</span>
                            </div>
                        </div>
                    @endif

                    {{-- WhatsApp --}}
                    @if($campaign->send_whatsapp)
                        @php $whatsappStats = $campaign->whatsapp_stats; @endphp
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <h4 class="font-semibold text-purple-900">WhatsApp</h4>
                            </div>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Enviados:</span>
                                    <span class="font-semibold text-green-600">{{ $whatsappStats['sent'] }}</span>
                                </div>
                                @if($whatsappStats['failed'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Fallidos:</span>
                                        <span class="font-semibold text-red-600">{{ $whatsappStats['failed'] }}</span>
                                    </div>
                                @endif
                                @if($whatsappStats['skipped'] > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Omitidos:</span>
                                        <span class="font-semibold text-gray-500">{{ $whatsappStats['skipped'] }}</span>
                                    </div>
                                @endif
                            </div>

                            @php
                                $whatsappTotal = $whatsappStats['sent'] + $whatsappStats['failed'] + $whatsappStats['skipped'];
                                $whatsappSuccessRate = $whatsappTotal > 0 ? ($whatsappStats['sent'] / $whatsappTotal) * 100 : 0;
                            @endphp
                            <div class="mt-3">
                                <div class="w-full bg-purple-200 rounded-full h-2">
                                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $whatsappSuccessRate }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600 mt-1">{{ number_format($whatsappSuccessRate, 1) }}% exitoso</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Detalles --}}
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Base de Destinatarios</h3>
                <p class="text-gray-900">{{ App\Models\NotificationCampaign::recipientBases()[$campaign->recipient_base] ?? $campaign->recipient_base }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Canales</h3>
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
            </div>

            @if($campaign->subject)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Asunto</h3>
                    <p class="text-gray-900">{{ $campaign->subject }}</p>
                </div>
            @endif

            @if($campaign->description)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Descripción</h3>
                    <p class="text-gray-900">{{ $campaign->description }}</p>
                </div>
            @endif

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Creado por</h3>
                <p class="text-gray-900">{{ $campaign->creator->name }} - {{ $campaign->created_at->format('d/m/Y H:i') }}</p>
            </div>

            @if($campaign->sent_at)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Fecha de Envío</h3>
                    <p class="text-gray-900">{{ $campaign->sent_at->format('d/m/Y H:i') }}</p>
                </div>
            @endif
        </div>

        {{-- Mensaje --}}
        <div class="mt-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Mensaje</h3>
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                {!! $campaign->message !!}
            </div>
        </div>

        {{-- Botón de envío --}}
        @can('send', $campaign)
            @if($campaign->status === 'DRAFT' && $campaign->total_recipients > 0)
                <div class="mt-6 flex justify-end">
                    <button wire:click="confirmSend"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold">
                        Enviar Campaña a {{ number_format($campaign->total_recipients) }} Destinatarios
                    </button>
                </div>
            @endif
        @endcan
    </div>

    {{-- Lista de destinatarios con estado por canal --}}
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <h3 class="text-lg font-semibold mb-4">Destinatarios</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4 text-left">Destinatario</th>
                    @if($campaign->send_email)<th class="py-2 px-4">Email</th>@endif
                    @if($campaign->send_sms)<th class="py-2 px-4">SMS</th>@endif
                    @if($campaign->send_whatsapp)<th class="py-2 px-4">WhatsApp</th>@endif
                    <th class="py-2 px-4">Estado</th>
                </tr>
                </thead>
                <tbody>
                @foreach($campaign->recipients as $recipient)
                    <tr class="border-b border-gray-200">
                        <td class="py-2 px-4">
                            <div class="font-medium">{{ $recipient->name }}</div>
                            <div class="text-xs text-gray-500">{{ $recipient->email ?? $recipient->phone }}</div>
                        </td>

                        @if($campaign->send_email)
                            <td class="py-2 px-4 text-center">
                                @if($recipient->email_status === 'SENT')
                                    <span class="text-green-600" title="Enviado: {{ $recipient->email_sent_at }}">✓</span>
                                @elseif($recipient->email_status === 'FAILED')
                                    <span class="text-red-600" title="{{ $recipient->email_error }}">✗</span>
                                @elseif($recipient->email_status === 'SKIPPED')
                                    <span class="text-gray-400" title="Omitido">-</span>
                                @else
                                    <span class="text-gray-300">⏳</span>
                                @endif
                            </td>
                        @endif

                        @if($campaign->send_sms)
                            <td class="py-2 px-4 text-center">
                                @if($recipient->sms_status === 'SENT')
                                    <span class="text-green-600" title="Enviado: {{ $recipient->sms_sent_at }}">✓</span>
                                @elseif($recipient->sms_status === 'FAILED')
                                    <span class="text-red-600" title="{{ $recipient->sms_error }}">✗</span>
                                @elseif($recipient->sms_status === 'SKIPPED')
                                    <span class="text-gray-400" title="Omitido">-</span>
                                @else
                                    <span class="text-gray-300">⏳</span>
                                @endif
                            </td>
                        @endif

                        @if($campaign->send_whatsapp)
                            <td class="py-2 px-4 text-center">
                                @if($recipient->whatsapp_status === 'SENT')
                                    <span class="text-green-600" title="Enviado: {{ $recipient->whatsapp_sent_at }}">✓</span>
                                @elseif($recipient->whatsapp_status === 'FAILED')
                                    <span class="text-red-600" title="{{ $recipient->whatsapp_error }}">✗</span>
                                @elseif($recipient->whatsapp_status === 'SKIPPED')
                                    <span class="text-gray-400" title="Omitido">-</span>
                                @else
                                    <span class="text-gray-300">⏳</span>
                                @endif
                            </td>
                        @endif

                        <td class="py-2 px-4 text-center">
                            @if($recipient->status === 'SENT')
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Enviado</span>
                            @elseif($recipient->status === 'FAILED')
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Fallido</span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded">Pendiente</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal de confirmación de envío --}}
    @if($confirmingSend)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-lg font-bold mb-4">Confirmar Envío de Campaña</h3>

                <p class="text-gray-600 mb-4">
                    ¿Estás seguro de que deseas enviar esta campaña a
                    <strong class="text-green-600">{{ number_format($campaign->total_recipients) }} destinatarios</strong>?
                </p>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-400">info</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                Canales seleccionados:
                                @if($campaign->send_email) Email @endif
                                @if($campaign->send_sms) SMS @endif
                                @if($campaign->send_whatsapp) WhatsApp @endif
                            </p>
                            <p class="text-sm text-blue-700 mt-2">
                                Esta acción no se puede deshacer.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('confirmingSend', false)"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancelar
                    </button>
                    <button wire:click="send"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Enviar Ahora
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
