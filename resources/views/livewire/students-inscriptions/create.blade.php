<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CREAR INSCRIPCIÓN</h1>
        <p class="text-xgray-light">Registra una nueva inscripción de alumno</p>
    </div>

    <div class="bg-xwhite rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div class="lg:col-span-2">
                    <x-label for="kid_search" value="Alumno *" class="mb-1" />
                    <div class="relative" x-data="{ open: @entangle('showKidDropdown') }">
                        <input
                            type="text"
                            id="kid_search"
                            wire:model.live.debounce.300ms="kidSearch"
                            @focus="$wire.showKidDropdown = true"
                            placeholder="Buscar por nombre del alumno o tutor..."
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                            autocomplete="off"
                        />

                        @if($kid_id)
                            <button
                                type="button"
                                wire:click="clearKid"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif

                        <div
                            x-show="open && {{ count($filteredKids) > 0 }}"
                            @click.away="open = false"
                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"
                        >
                            @foreach($filteredKids as $kid)
                                <div
                                    wire:click="selectKid('{{ $kid->id }}')"
                                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer {{ $kid_id === $kid->id ? 'bg-blue-50' : '' }}"
                                >
                                    <div class="font-medium text-gray-900">{{ $kid->full_name }}</div>
                                    @if($kid->customer)
                                        <div class="text-sm text-gray-500">Tutor: {{ $kid->customer->full_name }}</div>
                                    @endif
                                    @if($kid->groupRelation)
                                        <div class="text-xs text-gray-400">Grupo: {{ $kid->groupRelation->name }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @error('kid_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Mostrar información del servicio (solo lectura) -->
                <div class="lg:col-span-2 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <span class="material-symbols-outlined text-blue-600 mr-3">info</span>
                        <div class="flex-1">
                            <h4 class="text-blue-800 font-semibold mb-2">Información de la Inscripción</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <p class="text-blue-600">Fecha:</p>
                                    <p class="text-blue-900 font-medium">{{ \Carbon\Carbon::parse($enrolled_at)->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-blue-600">Monto:</p>
                                    <p class="text-blue-900 font-medium">${{ number_format($amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-blue-600">Estado:</p>
                                    <p class="text-blue-900 font-medium">PENDIENTE</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="flex justify-end pt-6 space-x-3">
                <a href="{{ route('students-inscriptions.index') }}"
                   class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
