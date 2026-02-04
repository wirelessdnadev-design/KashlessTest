<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Configuración del Sistema</h1>
        <p class="text-gray-600 text-sm">Configura los servicios y parámetros que usa el sistema</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabs de grupos -->
    <div class="flex space-x-4 border-b mb-6">
        @foreach($groups as $key => $label)
            <button
                wire:click="$set('currentGroup', '{{ $key }}')"
                class="px-4 py-2 {{ $currentGroup === $key ? 'border-b-2 border-black font-semibold' : 'text-gray-600' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Configuraciones -->
    <div class="bg-white rounded-lg shadow p-6">
        @if(isset($configs[$currentGroup]))
            <div class="space-y-6">
                @foreach($configs[$currentGroup] as $index => $config)
                    <div class="border-b pb-6 last:border-0">
                        <label class="block text-sm font-semibold mb-2">
                            {{ $config['label'] }}
                        </label>

                        @if($config['description'])
                            <p class="text-xs text-gray-600 mb-3">{{ $config['description'] }}</p>
                        @endif

                        {{-- Si es un servicio --}}
                        @if($config['type'] === 'service')
                            <select wire:model="configs.{{ $currentGroup }}.{{ $index }}.value"
                                    class="w-full max-w-md px-3 py-2 border rounded-md">
                                <option value="">-- Selecciona un servicio --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service['id'] }}">
                                        {{ $service['name'] }} ({{ $service['category'] ?? '' }})
                                    </option>
                                @endforeach
                            </select>

                            @if($config['value'])
                                <div class="mt-2 text-xs text-green-600 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-1">check_circle</span>
                                    Configurado
                                </div>
                            @else
                                <div class="mt-2 text-xs text-red-600 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-1">error</span>
                                    Sin configurar - Esta funcionalidad no funcionará hasta seleccionar un servicio
                                </div>
                            @endif

                            {{-- Si es un logo --}}
                        @elseif($config['type'] === 'logo')
                            <div class="space-y-3">
                                @if($config['value'])
                                    <div>
                                        <img src="{{ Storage::url($config['value']) }}"
                                             alt="Logo actual"
                                             class="h-20 w-auto border rounded">
                                        <p class="text-xs text-gray-500 mt-1">{{ $config['value'] }}</p>
                                    </div>
                                @endif
                                <div class="flex items-center space-x-2">
                                    <input type="file"
                                           wire:model="logoUpload.{{ $config['id'] }}"
                                           accept="image/*"
                                           id="logo-{{ $config['id'] }}"
                                           class="text-sm">

                                    <button wire:click="uploadLogo({{ $config['id'] }})"
                                            wire:loading.attr="disabled"
                                            wire:target="logoUpload.{{ $config['id'] }}"
                                            type="button"
                                            class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 disabled:opacity-50">
                                        <span wire:loading.remove wire:target="logoUpload.{{ $config['id'] }}">Subir</span>
                                        <span wire:loading wire:target="logoUpload.{{ $config['id'] }}">Subiendo...</span>
                                    </button>
                                </div>

                                @error("logoUpload.{$config['id']}")
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Si es tiempo --}}
                        @elseif($config['type'] === 'time')
                            <input type="time"
                                   wire:model="configs.{{ $currentGroup }}.{{ $index }}.value"
                                   class="w-full max-w-xs px-3 py-2 border rounded-md">

                            {{-- Si es texto --}}
                        @elseif($config['type'] === 'text')
                            <input type="text"
                                   wire:model="configs.{{ $currentGroup }}.{{ $index }}.value"
                                   class="w-full max-w-md px-3 py-2 border rounded-md">

                        {{-- Si es tipo de negocio --}}
                        @elseif($config['type'] === 'business_type')
                            <select wire:model="configs.{{ $currentGroup }}.{{ $index }}.value"
                                    class="w-full max-w-md px-3 py-2 border rounded-md">
                                <option value="">-- Selecciona un tipo de negocio --</option>
                                @foreach($businessTypes as $type)
                                    <option value="{{ $type->id }}">
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>

                            @if($config['value'])
                                <div class="mt-2 text-xs text-green-600 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-1">check_circle</span>
                                    Configurado
                                </div>
                            @else
                                <div class="mt-2 text-xs text-red-600 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-1">error</span>
                                    Sin configurar - Esta funcionalidad no funcionará hasta seleccionar un tipo de negocio
                                </div>
                            @endif

                        @elseif($config['type'] === 'select')
                            <select wire:model="configs.{{ $currentGroup }}.{{ $index }}.value"
                                    class="w-full max-w-md px-3 py-2 border rounded-md">
                                <option value="">-- Selecciona una opción --</option>
                                @foreach($config['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}">
                                        {{ $optionLabel }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-6 border-t">
                <button wire:click="save"
                        class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                    Guardar Configuración
                </button>
            </div>
        @endif
    </div>
</div>
