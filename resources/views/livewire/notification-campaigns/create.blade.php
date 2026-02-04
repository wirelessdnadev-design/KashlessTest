<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CREAR CAMPAÑA DE NOTIFICACIONES</h1>
        <p class="text-gray-600">Configura una nueva campaña de notificaciones masivas</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                {{-- Nombre --}}
                <div class="lg:col-span-2">
                    <x-label for="name" value="Nombre de la Campaña *" />
                    <x-input id="name" type="text" wire:model.defer="name"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: Descuento Navidad 2024" />
                    @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Base de Destinatarios --}}
                <div>
                    <x-label for="recipient_base" value="Base de Destinatarios *" />
                    <select wire:model.live="recipient_base" id="recipient_base"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                    >
                    <option value="">Selecciona una base</option>
                        @foreach($recipientBases as $key => $name)
                            <option value="{{ $key }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('recipient_base') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Asunto --}}
                <div>
                    <x-label for="subject" value="Asunto (solo para Email)" />
                    <x-input id="subject" type="text" wire:model.defer="subject"
                             class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                             placeholder="Ej: ¡Oferta especial para ti!" />
                    @error('subject') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Filtros Dinámicos --}}
                @if($recipient_base && count($availableFilters) > 0)
                    <div class="lg:col-span-2">
                        <div class="flex justify-between items-center mb-2">
                            <x-label value="Filtros" />
                            <button type="button" wire:click="addFilter"
                                    class="text-sm bg-blue-100 text-blue-800 px-3 py-1 rounded hover:bg-blue-200">
                                + Agregar Filtro
                            </button>
                        </div>

                        @foreach($applied_filters as $index => $filter)
                            <div class="border border-gray-300 rounded-lg p-4 mb-3" wire:key="filter-{{ $index }}">
                                <div class="grid grid-cols-12 gap-4 items-end">
                                    {{-- Campo (3 columnas) --}}
                                    <div class="col-span-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Campo</label>
                                        <select wire:model.live="applied_filters.{{ $index }}.field"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                            <option value="">Selecciona un campo</option>
                                            @foreach($availableFilters as $availableFilter)
                                                <option value="{{ $availableFilter['field'] }}">
                                                    {{ $availableFilter['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Operador (2 columnas) --}}
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Operador</label>
                                        @php
                                            $selectedField = collect($availableFilters)->firstWhere('field', $filter['field'] ?? '');
                                            $allowedOperators = $selectedField['operators'] ?? ['='];
                                        @endphp
                                        <select wire:model.live="applied_filters.{{ $index }}.operator"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                            @foreach($allowedOperators as $opKey)
                                                <option value="{{ $opKey }}">{{ $operators[$opKey] ?? $opKey }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Valor (5 columnas) --}}
                                    <div class="col-span-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Valor</label>
                                        @php
                                            $fieldType = $selectedField['type'] ?? 'text';
                                            $optionsSource = $selectedField['options_source'] ?? null;
                                        @endphp

                                        @if($fieldType === 'select')
                                            {{-- SELECT con opciones dinámicas --}}
                                            @if($filter['operator'] === 'in')
                                                {{-- Multi-select para operador "in" --}}
                                                <select wire:model="applied_filters.{{ $index }}.value"
                                                        multiple
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                        size="4">
                                                    @if($optionsSource === 'groups')
                                                        @foreach($groups as $group)
                                                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                        @endforeach
                                                    @elseif($optionsSource === 'tournaments')
                                                        @foreach($tournaments as $tournament)
                                                            <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <p class="text-xs text-gray-500 mt-1">Mantén Ctrl/Cmd para seleccionar múltiples</p>
                                            @else
                                                {{-- Select simple para operador "=" --}}
                                                <select wire:model="applied_filters.{{ $index }}.value"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                                    <option value="">Selecciona una opción</option>
                                                    @if($optionsSource === 'groups')
                                                        @foreach($groups as $group)
                                                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                        @endforeach
                                                    @elseif($optionsSource === 'tournaments')
                                                        @foreach($tournaments as $tournament)
                                                            <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            @endif

                                        @elseif($fieldType === 'boolean')
                                            {{-- Boolean --}}
                                            <select wire:model="applied_filters.{{ $index }}.value"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>

                                        @elseif($fieldType === 'date')
                                            {{-- Date --}}
                                            @if(isset($filter['operator']) && $filter['operator'] === 'between')
                                                <div class="flex gap-2">
                                                    <input type="date"
                                                           wire:model="applied_filters.{{ $index }}.value.min"
                                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                           placeholder="Desde" />
                                                    <input type="date"
                                                           wire:model="applied_filters.{{ $index }}.value.max"
                                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                           placeholder="Hasta" />
                                                </div>
                                            @else
                                                <input type="date"
                                                       wire:model="applied_filters.{{ $index }}.value"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm" />
                                            @endif

                                        @elseif($fieldType === 'number')
                                            {{-- Number --}}
                                            @if($filter['operator'] === 'between')
                                                <div class="flex gap-2">
                                                    <input type="number" wire:model="applied_filters.{{ $index }}.value.min"
                                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                           placeholder="Mínimo" />
                                                    <input type="number" wire:model="applied_filters.{{ $index }}.value.max"
                                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                           placeholder="Máximo" />
                                                </div>
                                            @else
                                                <input type="number" wire:model="applied_filters.{{ $index }}.value"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                       placeholder="Ingresa un valor" />
                                            @endif

                                        @else
                                            {{-- Text default --}}
                                            <input type="text" wire:model="applied_filters.{{ $index }}.value"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                                                   placeholder="Ingresa un valor" />
                                        @endif
                                    </div>

                                    {{-- Botón eliminar (1 columna) --}}
                                    <div class="col-span-1">
                                        <button type="button" wire:click="removeFilter({{ $index }})"
                                                class="w-full px-3 py-2 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Calcular destinatarios --}}
                        <div class="mt-4 flex items-center gap-4">
                            <button type="button" wire:click="calculateRecipients"
                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Calcular Destinatarios
                            </button>

                            @if($recipientCount > 0)
                                <span class="text-green-600 font-semibold">
                                    {{ number_format($recipientCount) }} destinatarios encontrados
                                </span>
                            @elseif($recipientCount === 0 && count($applied_filters) > 0)
                                <span class="text-orange-600 font-semibold">
                                    No se encontraron destinatarios con estos filtros
                                </span>
                            @endif
                        </div>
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
                    CREAR CAMPAÑA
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
