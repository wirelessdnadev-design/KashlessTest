<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CREAR PLANTILLA DE NOTIFICACIÓN</h1>
        <p class="text-xgray-light">Configura una nueva notificación automática</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div class="lg:col-span-2">
                    <x-label for="name" value="Nombre de la Plantilla *" />
                    <x-input id="name" type="text" wire:model.defer="name"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: Confirmación de Renta de Cancha" />
                    @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="event_type" value="Tipo de Evento *" />
                    <select wire:model.live="event_type" id="event_type"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    >
                        <option value="">Selecciona un evento</option>
                        @foreach($events as $key => $event)
                            <option value="{{ $key }}">{{ $event['name'] }}</option>
                        @endforeach
                    </select>
                    @error('event_type') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="subject" value="Asunto (solo para Email)" />
                    <x-input id="subject" type="text" wire:model.defer="subject"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: Confirmación de tu reserva" />
                    @error('subject') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="lg:col-span-2">
                    <div class="flex justify-between items-center mb-2">
                        <x-label for="message" value="Mensaje *" />
                        @if(count($available_variables) > 0)
                            <div class="text-xs text-gray-600">
                                Variables disponibles:
                                @foreach($available_variables as $var)
                                    <button type="button"
                                            onclick="window.insertQuillVariable('{{ $var }}')"
                                            class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 rounded hover:bg-blue-200">
                                        {{'{'}}{{ $var }}{{'}'}}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div wire:ignore>
                        <div id="quill-editor" style="height: 300px;"></div>
                    </div>

                    @error('message') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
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
                        document.addEventListener('DOMContentLoaded', function() {
                            if (document.getElementById('quill-editor')) {
                                const quill = new Quill('#quill-editor', {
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
                                    placeholder: 'Escribe tu mensaje aquí... Usa las herramientas de formato.'
                                });

                                quill.root.innerHTML = @json($message ?? '');

                                quill.on('text-change', function() {
                                @this.set('message', quill.root.innerHTML);
                                });

                                window.quillEditor = quill;
                                window.insertQuillVariable = function(variable) {
                                    const cursorPosition = quill.getSelection()?.index || quill.getLength();
                                    quill.insertText(cursorPosition, '{' + variable + '}');
                                    quill.setSelection(cursorPosition + variable.length + 2);
                                };
                            }
                        });
                    </script>
                @endpush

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
                    @error('send_email')<span class="text-red-600 text-xs mt-1">{{ $message }}</span>@enderror
                </div>

                <div class="lg:col-span-2">
                    <x-label for="description" value="Descripción (opcional)" />
                    <textarea id="description" wire:model.defer="description" rows="3"
                              class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                              placeholder="Describe cuándo se usa esta plantilla..."></textarea>
                    @error('description') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-label for="is_active" value="Estado" />
                    <div class="mt-2 flex items-center">
                        <button type="button" wire:click="$toggle('is_active')"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-xgreen' : 'bg-xgray-light' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-xwhite transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                        <span class="text-sm font-medium ml-3">
                            {{ $is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('notification-templates.index') }}"
                   class="bg-white py-2 px-6 border border-red-600 rounded-md text-red-600 hover:bg-red-50">
                    CANCELAR
                </a>
                <button type="submit"
                        class="py-2 px-8 bg-black text-white rounded-md hover:bg-gray-800">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
