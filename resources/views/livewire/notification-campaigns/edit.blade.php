<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">EDITAR CAMPAÑA DE NOTIFICACIONES</h1>
        <p class="text-gray-600">Modifica la configuración de la campaña</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                {{-- Alerta de solo editable en DRAFT --}}
                <div class="lg:col-span-2 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-yellow-400">info</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Solo puedes editar el mensaje y canales de envío. Los filtros y destinatarios no se pueden modificar una vez creada la campaña.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Nombre --}}
                <div class="lg:col-span-2">
                    <x-label for="name" value="Nombre de la Campaña *" />
                    <x-input id="name" type="text" wire:model.defer="name"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: Descuento Navidad 2024" />
                    @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Base de Destinatarios (solo lectura) --}}
                <div>
                    <x-label value="Base de Destinatarios" />
                    <div class="mt-1 px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-gray-600">
                        {{ $recipientBases[$recipient_base] ?? $recipient_base }}
                    </div>
                </div>

                {{-- Asunto --}}
                <div>
                    <x-label for="subject" value="Asunto (solo para Email)" />
                    <x-input id="subject" type="text" wire:model.defer="subject"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: ¡Oferta especial para ti!" />
                    @error('subject') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Filtros aplicados (solo lectura) --}}
                @if(count($applied_filters) > 0)
                    <div class="lg:col-span-2">
                        <x-label value="Filtros Aplicados (no editables)" class="mb-2" />
                        @foreach($applied_filters as $index => $filter)
                            <div class="border border-gray-200 rounded-lg p-3 mb-2 bg-gray-50">
                                <div class="flex gap-4 text-sm text-gray-700">
                                    <span class="font-medium">{{ $filter['field'] ?? 'N/A' }}</span>
                                    <span>{{ $filter['operator'] ?? '=' }}</span>
                                    <span>{{ is_array($filter['value'] ?? '') ? json_encode($filter['value']) : ($filter['value'] ?? 'N/A') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Mensaje --}}
                <div class="lg:col-span-2">
                    <x-label for="message" value="Mensaje *" />
                    <div wire:ignore>
                        <div id="quill-editor" style="height: 300px;"></div>
                    </div>
                    @error('message') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Canales --}}
                <div class="lg:col-span-2">
                    <x-label value="Canales de Envío *" class="mb-2" />
                    <div class="flex gap-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model.defer="send_email"
                                   class="w-4 h-4 text-black rounded">
                            <span class="ml-2 text-sm">Email</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model.defer="send_sms"
                                   class="w-4 h-4 text-black rounded">
                            <span class="ml-2 text-sm">SMS</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model.defer="send_whatsapp"
                                   class="w-4 h-4 text-black rounded">
                            <span class="ml-2 text-sm">WhatsApp</span>
                        </label>
                    </div>
                    @error('send_email') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Descripción --}}
                <div class="lg:col-span-2">
                    <x-label for="description" value="Descripción (opcional)" />
                    <textarea id="description" wire:model.defer="description" rows="3"
                              class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                              placeholder="Describe el propósito de esta campaña..."></textarea>
                    @error('description') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('notification-campaigns.index') }}"
                   class="bg-white py-2 px-6 border border-red-600 rounded-md text-red-600 hover:bg-red-50">
                    CANCELAR
                </a>
                <button type="submit"
                        class="py-2 px-8 bg-black text-white rounded-md hover:bg-gray-800">
                    GUARDAR CAMBIOS
                </button>
            </div>
        </form>
    </div>

    @push('styles')
        <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
        <style>
            .ql-editor {
                min-height: 250px;
                font-size: 16px;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
        <script>
            let quillInstance = null;

            document.addEventListener('DOMContentLoaded', function() {
                initQuill();
            });

            function initQuill() {
                const editorElement = document.getElementById('quill-editor');

                if (editorElement && !quillInstance) {
                    quillInstance = new Quill('#quill-editor', {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                [{ 'header': [1, 2, 3, false] }],
                                ['bold', 'italic', 'underline', 'strike'],
                                [{ 'color': [] }, { 'background': [] }],
                                [{ 'size': ['small', false, 'large', 'huge'] }],
                                [{ 'align': [] }],
                                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                ['link'],
                                ['clean']
                            ]
                        },
                        placeholder: 'Escribe tu mensaje aquí...'
                    });

                    quillInstance.root.innerHTML = @json($message ?? '');

                    quillInstance.on('text-change', function() {
                    @this.set('message', quillInstance.root.innerHTML);
                    });
                }
            }
        </script>
    @endpush
</div>
