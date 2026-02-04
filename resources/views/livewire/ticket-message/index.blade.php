<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">ADMINISTRACI&Oacute;N DE MENSAJES EN TICKETS</h1>
        <p class="text-gray-500">Listado de mensajes para tickets</p>
    </div>
    <div class="m-8">
        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @elseif(session()->has('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            <a href="{{route('ticket-message.create')}}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                Crear
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b">
                <tr>
                    <th class="py-2 px-4">Contenido</th>
                    <th class="py-2 px-4">U.Negocio / Concesi&oacute;n</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4 text-right">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                {{-- list ticketsMessage --}}
                @forelse( $ticketsMessage as $ticketMessage )
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black truncate max-w-xs">{{ $ticketMessage->content }}</td>
                        <td class="py-2 px-4">{{ $ticketMessage->businessUnit?->name ?? $ticketMessage->concession?->name }}</td>
                        <td class="py-2 px-4">
                        <span class="flex items-center">
                            <span class="h-2 w-2 rounded-full mr-2 {{$ticketMessage->is_active ? 'bg-green-600' : 'bg-red-600'}}"></span>
                            {{ $ticketMessage->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                        </td>
                        <td class="py-2 px-4 space-x-2 text-right">
                            <a href="{{ route('ticket-message.edit', $ticketMessage) }}" title="Editar"
                               class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @can('deactivate', $ticketMessage)
                                @if($ticketMessage->is_active)
                                    <a wire:click="confirmDeactivate('{{ $ticketMessage->id }}')"
                                       class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @else
                                    <a
                                        class="text-gray-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 px-4 text-center text-gray-500">
                            No hay tipos de unidad de negocio disponibles.
                        </td>
                    </tr>
                @endforelse
                {{-- end list ticketsMessage --}}
                </tbody>
            </table>
        </div>
        {{-- ... Pagination ... --}}
        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            @if ($ticketsMessage->total() > 0)
                <div class="text-black">Mostrando {{ $ticketsMessage->lastItem() }} resultados de {{ $ticketsMessage->total() }} resultados</div>
            @else
                <div class="text-black">Mostrando 0 de 0 resultados</div>
            @endif
            <div class="flex">
                <x-pagination :paginator="$ticketsMessage" />
            </div>
        </div>
        @if($confirmationDeactivate)
            <div class="fixed inset-0 flex items-center justify-center z-50">
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative bg-white rounded-lg p-6 w-96 shadow-lg z-10">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar este Mensaje de Ticket?</p>
                    <div class="flex justify-end space-x-6">
                        <button wire:click="$set('confirmationDeactivate', false)"
                                class="px-4 py-2 border rounded hover:bg-gray-100">
                            Cancelar
                        </button>
                        <button wire:click="deactivate"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
