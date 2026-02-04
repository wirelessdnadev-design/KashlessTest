{{--<div class="flex flex-col m-8">--}}
{{--    <div class="flex justify-between items-center mb-6">--}}
{{--        <div>--}}
{{--            <h1 class="text-2xl font-bold">GENERAR REGISTROS AUTOMÁTICOS</h1>--}}
{{--            <p class="text-xgray-light">Genera reinscripciones, mensualidades y credenciales para alumnos</p>--}}
{{--        </div>--}}

{{--        <button--}}
{{--            wire:click="openModal"--}}
{{--            class="bg-xblack text-white px-6 py-2 rounded-lg hover:bg-xgray transition"--}}
{{--        >--}}
{{--            Generar Registros--}}
{{--        </button>--}}
{{--    </div>--}}

{{--    <!-- Información de servicios -->--}}
{{--    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">--}}
{{--        <div class="bg-white shadow rounded-lg p-4">--}}
{{--            <h4 class="font-semibold text-gray-700 mb-2">Reinscripción</h4>--}}
{{--            @if($reinscriptionService)--}}
{{--                <p class="text-2xl font-bold text-green-600">${{ number_format($reinscriptionService->price, 2) }}</p>--}}
{{--                <p class="text-xs text-gray-500">{{ $reinscriptionService->name }}</p>--}}
{{--            @else--}}
{{--                <p class="text-red-600 text-sm">Servicio no configurado</p>--}}
{{--            @endif--}}
{{--        </div>--}}

{{--        <div class="bg-white shadow rounded-lg p-4">--}}
{{--            <h4 class="font-semibold text-gray-700 mb-2">Mensualidad</h4>--}}
{{--            @if($monthlyService)--}}
{{--                <p class="text-2xl font-bold text-green-600">${{ number_format($monthlyService->price, 2) }}</p>--}}
{{--                <p class="text-xs text-gray-500">{{ $monthlyService->name }}</p>--}}
{{--            @else--}}
{{--                <p class="text-red-600 text-sm">Servicio no configurado</p>--}}
{{--            @endif--}}
{{--        </div>--}}

{{--        <div class="bg-white shadow rounded-lg p-4">--}}
{{--            <h4 class="font-semibold text-gray-700 mb-2">Credencial</h4>--}}
{{--            @if($credentialService)--}}
{{--                <p class="text-2xl font-bold text-green-600">${{ number_format($credentialService->price, 2) }}</p>--}}
{{--                <p class="text-xs text-gray-500">{{ $credentialService->name }}</p>--}}
{{--            @else--}}
{{--                <p class="text-red-600 text-sm">Servicio no configurado</p>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- Tabla de alumnos -->--}}

{{--    <div class="bg-white shadow rounded-lg p-6">--}}
{{--        <!-- Header con título, buscador y selector de items por página -->--}}
{{--        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">--}}
{{--            <h3 class="text-lg font-semibold">--}}
{{--                Alumnos Activos ({{ $this->totalStudents }})--}}
{{--            </h3>--}}

{{--            <div class="flex gap-2 items-center">--}}
{{--                <!-- Selector de items por página -->--}}
{{--                <select--}}
{{--                    wire:model.live="perPage"--}}
{{--                    class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"--}}
{{--                >--}}
{{--                    <option value="10">10</option>--}}
{{--                    <option value="20">20</option>--}}
{{--                    <option value="50">50</option>--}}
{{--                    <option value="100">100</option>--}}
{{--                </select>--}}

{{--                <!-- Buscador -->--}}
{{--                <div class="relative w-64">--}}
{{--                <span class="absolute inset-y-0 left-0 flex items-center pl-3">--}}
{{--                    <span class="material-symbols-outlined text-gray-400 text-xl">search</span>--}}
{{--                </span>--}}
{{--                    <input--}}
{{--                        type="text"--}}
{{--                        wire:model.live.debounce.300ms="search"--}}
{{--                        placeholder="Buscar alumno o tutor..."--}}
{{--                        class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"--}}
{{--                    >--}}
{{--                    @if($search)--}}
{{--                        <button--}}
{{--                            wire:click="$set('search', '')"--}}
{{--                            type="button"--}}
{{--                            class="absolute inset-y-0 right-0 flex items-center pr-3"--}}
{{--                        >--}}
{{--                            <span class="material-symbols-outlined text-gray-400 hover:text-gray-600 text-xl">close</span>--}}
{{--                        </button>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="overflow-x-auto">--}}
{{--            <table class="min-w-full text-sm text-left">--}}
{{--                <thead class="border-b border-gray-300">--}}
{{--                <tr>--}}
{{--                    <th class="py-2 px-4">--}}
{{--                        <div class="flex items-center gap-2">--}}
{{--                            <input--}}
{{--                                type="checkbox"--}}
{{--                                wire:model.live="selectAll"--}}
{{--                                class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"--}}
{{--                            />--}}
{{--                            <span class="text-xs text-gray-500">--}}
{{--                            ({{ count(array_intersect($this->currentPageIds, $selectedStudents)) }}/{{ $this->students->count() }})--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </th>--}}
{{--                    <th class="py-2 px-4">Nombre</th>--}}
{{--                    <th class="py-2 px-4">Edad</th>--}}
{{--                    <th class="py-2 px-4">Grupo</th>--}}
{{--                    <th class="py-2 px-4">Tutor</th>--}}
{{--                    <th class="py-2 px-4">U. Negocio</th>--}}
{{--                </tr>--}}
{{--                </thead>--}}
{{--                <tbody>--}}
{{--                @forelse ($this->students as $student)--}}
{{--                    <tr class="border-b border-gray-300 hover:bg-gray-50 {{ in_array($student->id, $selectedStudents) ? 'bg-blue-50' : '' }}">--}}
{{--                        <td class="py-2 px-4">--}}
{{--                            <input--}}
{{--                                type="checkbox"--}}
{{--                                wire:model.live="selectedStudents"--}}
{{--                                value="{{ $student->id }}"--}}
{{--                                wire:key="student-checkbox-{{ $student->id }}-{{ $this->students->currentPage() }}"--}}
{{--                                class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"--}}
{{--                            />--}}
{{--                        </td>--}}
{{--                        <td class="py-2 px-4 font-semibold text-black">{{ $student->full_name }}</td>--}}
{{--                        <td class="py-2 px-4">{{ $student->age }} años</td>--}}
{{--                        <td class="py-2 px-4">{{ $student->groupRelation->name ?? '-' }}</td>--}}
{{--                        <td class="py-2 px-4">{{ $student->customer->full_name ?? '-' }}</td>--}}
{{--                        <td class="py-2 px-4">{{ $student->businessUnit->name ?? '-' }}</td>--}}
{{--                    </tr>--}}
{{--                @empty--}}
{{--                    <tr>--}}
{{--                        <td colspan="6" class="py-4 text-center text-gray-400">--}}
{{--                            @if($search)--}}
{{--                                <span class="material-symbols-outlined text-4xl">search_off</span>--}}
{{--                                <p class="mt-2">No se encontraron alumnos con tu búsqueda</p>--}}
{{--                            @else--}}
{{--                                <span class="material-symbols-outlined text-4xl">school</span>--}}
{{--                                <p class="mt-2">No hay alumnos activos disponibles</p>--}}
{{--                            @endif--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                @endforelse--}}
{{--                </tbody>--}}
{{--            </table>--}}
{{--        </div>--}}

{{--        <!-- Información de selección y paginación -->--}}
{{--        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">--}}
{{--            <div class="text-black">--}}
{{--                Mostrando {{ $this->students->count() }} de {{ $this->students->total() }} resultados--}}
{{--            </div>--}}
{{--            <div>--}}
{{--                <x-pagination :paginator="$this->students" />--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- Modal -->--}}
{{--    @if($showModal)--}}

{{--        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50">--}}
{{--            <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">--}}
{{--                <div class="p-6">--}}
{{--                    <div class="flex justify-between items-center mb-6">--}}
{{--                        <h2 class="text-2xl font-bold">Configurar Generación de Registros</h2>--}}
{{--                        <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">--}}
{{--                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />--}}
{{--                            </svg>--}}
{{--                        </button>--}}
{{--                    </div>--}}

{{--                    <form wire:submit.prevent="generate">--}}
{{--                        <!-- Reinscripciones -->--}}
{{--                        <div class="mb-6 border border-gray-200 rounded-lg p-4">--}}
{{--                            <div class="flex items-center justify-between mb-4">--}}
{{--                                <div class="flex items-center">--}}
{{--                                    <input--}}
{{--                                        type="checkbox"--}}
{{--                                        id="generateReinscriptions"--}}
{{--                                        wire:model.live="generateReinscriptions"--}}
{{--                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"--}}
{{--                                        @if(!$reinscriptionService) disabled @endif--}}
{{--                                    />--}}
{{--                                    <label for="generateReinscriptions" class="ml-2 font-semibold text-lg">Generar Reinscripciones</label>--}}
{{--                                </div>--}}
{{--                                @if($reinscriptionService)--}}
{{--                                    <span class="text-lg font-bold text-green-600">${{ number_format($reinscriptionService->price, 2) }}</span>--}}
{{--                                @else--}}
{{--                                    <span class="text-red-600 text-sm">Servicio no disponible</span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                            @if($generateReinscriptions)--}}
{{--                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">--}}
{{--                                    <div>--}}
{{--                                        <x-label for="reinscriptionYear" value="Año *" class="mb-1" />--}}
{{--                                        <x-input type="number" id="reinscriptionYear" wire:model.defer="reinscriptionYear" min="{{ now()->year }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('reinscriptionYear') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}

{{--                                    <div>--}}
{{--                                        <x-label for="reinscriptionExpiresAt" value="Fecha de vencimiento *" class="mb-1"/>--}}
{{--                                        <x-input type="date" id="reinscriptionExpiresAt" wire:model.defer="reinscriptionExpiresAt" min="{{ now()->toDateString() }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('reinscriptionExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}

{{--                        <!-- Mensualidades -->--}}
{{--                        <div class="mb-6 border border-gray-200 rounded-lg p-4">--}}
{{--                            <div class="flex items-center justify-between mb-4">--}}
{{--                                <div class="flex items-center">--}}
{{--                                    <input--}}
{{--                                        type="checkbox"--}}
{{--                                        id="generateMonthlies"--}}
{{--                                        wire:model.live="generateMonthlies"--}}
{{--                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"--}}
{{--                                        @if(!$monthlyService) disabled @endif--}}
{{--                                    />--}}
{{--                                    <label for="generateMonthlies" class="ml-2 font-semibold text-lg">Generar Mensualidades</label>--}}
{{--                                </div>--}}
{{--                                @if($monthlyService)--}}
{{--                                    <span class="text-lg font-bold text-green-600">${{ number_format($monthlyService->price, 2) }}</span>--}}
{{--                                @else--}}
{{--                                    <span class="text-red-600 text-sm">Servicio no disponible</span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                            @if($generateMonthlies)--}}
{{--                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">--}}
{{--                                    <div>--}}
{{--                                        <x-label for="monthlyPeriod" value="Periodo (YYYY-MM) *" class="mb-1" />--}}
{{--                                        <x-input type="month" id="monthlyPeriod" wire:model.defer="monthlyPeriod" min="{{ now()->format('Y-m') }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('monthlyPeriod') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}

{{--                                    <div>--}}
{{--                                        <x-label for="monthlyExpiresAt" value="Fecha de vencimiento *" class="mb-1" />--}}
{{--                                        <x-input type="date" id="monthlyExpiresAt" wire:model.defer="monthlyExpiresAt" min="{{ now()->toDateString() }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('monthlyExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}

{{--                        <!-- Credenciales -->--}}
{{--                        <div class="mb-6 border border-gray-200 rounded-lg p-4">--}}
{{--                            <div class="flex items-center justify-between mb-4">--}}
{{--                                <div class="flex items-center">--}}
{{--                                    <input--}}
{{--                                        type="checkbox"--}}
{{--                                        id="generateCredentials"--}}
{{--                                        wire:model.live="generateCredentials"--}}
{{--                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"--}}
{{--                                        @if(!$credentialService) disabled @endif--}}
{{--                                    />--}}
{{--                                    <label for="generateCredentials" class="ml-2 font-semibold text-lg">Generar Credenciales</label>--}}
{{--                                </div>--}}
{{--                                @if($credentialService)--}}
{{--                                    <span class="text-lg font-bold text-green-600">${{ number_format($credentialService->price, 2) }}</span>--}}
{{--                                @else--}}
{{--                                    <span class="text-red-600 text-sm">Servicio no disponible</span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                            @if($generateCredentials)--}}
{{--                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">--}}
{{--                                    <div>--}}
{{--                                        <x-label for="credentialYear" value="Año *" class="mb-1" />--}}
{{--                                        <x-input type="number" id="credentialYear" wire:model.defer="credentialYear" min="{{ now()->year }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('credentialYear') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}

{{--                                    <div>--}}
{{--                                        <x-label for="credentialExpiresAt" value="Fecha de vencimiento *" class="mb-1" />--}}
{{--                                        <x-input type="date" id="credentialExpiresAt" wire:model.defer="credentialExpiresAt" min="{{ now()->toDateString() }}"--}}
{{--                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />--}}
{{--                                        @error('credentialExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}

{{--                        @error('selectedStudents')--}}
{{--                        <div class="text-xred-600 text-sm mb-4">{{ $message }}</div>--}}
{{--                        @enderror--}}

{{--                        <!-- Botones -->--}}
{{--                        <div class="flex justify-end space-x-4 pt-6 border-t">--}}
{{--                            <button--}}
{{--                                type="button"--}}
{{--                                wire:click="closeModal"--}}
{{--                                class="bg-xwhite py-2 px-6 border border-gray-300 rounded-md shadow-sm text-sm font-semibold text-gray-700 hover:bg-gray-50"--}}
{{--                            >--}}
{{--                                CANCELAR--}}
{{--                            </button>--}}
{{--                            <button--}}
{{--                                type="submit"--}}
{{--                                class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray"--}}
{{--                            >--}}
{{--                                GENERAR--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    @endif--}}
{{--</div>--}}

<div class="flex flex-col m-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">GENERAR REGISTROS AUTOMÁTICOS</h1>
            <p class="text-xgray-light">Genera reinscripciones, mensualidades y credenciales para alumnos</p>
        </div>

        <button
            wire:click="openModal"
            class="bg-xblack text-white px-6 py-2 rounded-lg hover:bg-xgray transition"
        >
            Generar Registros
        </button>
    </div>

    <!-- Información de servicios -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white shadow rounded-lg p-4">
            <h4 class="font-semibold text-gray-700 mb-2">Reinscripción</h4>
            @if($reinscriptionService)
                <p class="text-2xl font-bold text-green-600">${{ number_format($reinscriptionService->price, 2) }}</p>
                <p class="text-xs text-gray-500">{{ $reinscriptionService->name }}</p>
            @else
                <p class="text-red-600 text-sm">Servicio no configurado</p>
            @endif
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <h4 class="font-semibold text-gray-700 mb-2">Mensualidad</h4>
            @if($monthlyService)
                <p class="text-2xl font-bold text-green-600">${{ number_format($monthlyService->price, 2) }}</p>
                <p class="text-xs text-gray-500">{{ $monthlyService->name }}</p>
            @else
                <p class="text-red-600 text-sm">Servicio no configurado</p>
            @endif
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <h4 class="font-semibold text-gray-700 mb-2">Credencial</h4>
            @if($credentialService)
                <p class="text-2xl font-bold text-green-600">${{ number_format($credentialService->price, 2) }}</p>
                <p class="text-xs text-gray-500">{{ $credentialService->name }}</p>
            @else
                <p class="text-red-600 text-sm">Servicio no configurado</p>
            @endif
        </div>
    </div>

    <!-- Tabla de alumnos -->
    <div class="bg-white shadow rounded-lg p-6">
        <!-- Header con título, buscador y selector de items por página -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <h3 class="text-lg font-semibold">
                Alumnos Activos ({{ $this->totalStudents }})
            </h3>

            <div class="flex gap-2 items-center">
                <!-- Selector de items por página -->
                <select
                    wire:model.live="perPage"
                    class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                >
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>

                <!-- Buscador -->
                <div class="relative w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <span class="material-symbols-outlined text-gray-400 text-xl">search</span>
                    </span>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Buscar alumno o tutor..."
                        class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black"
                    >
                    @if($search)
                        <button
                            wire:click="$set('search', '')"
                            type="button"
                            class="absolute inset-y-0 right-0 flex items-center pr-3"
                        >
                            <span class="material-symbols-outlined text-gray-400 hover:text-gray-600 text-xl">close</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Indicador de selección -->
        @if(count($selectedStudents) > 0)
            <div class="mb-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
                <div class="flex items-center justify-between text-sm">
                    <div class="text-blue-800">
                        <span class="material-symbols-outlined text-base align-middle">check_circle</span>
                        <strong>{{ count($selectedStudents) }}</strong> de <strong>{{ $this->totalStudents }}</strong> alumno(s) seleccionado(s)
                    </div>
                    <button
                        wire:click="deselectAllStudents"
                        class="text-blue-800 text-xs underline hover:no-underline"
                    >
                        Limpiar selección
                    </button>
                </div>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">
                        <input
                            type="checkbox"
                            wire:model.live="selectAll"
                            class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                        />
                    </th>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Edad</th>
                    <th class="py-2 px-4">Grupo</th>
                    <th class="py-2 px-4">Tutor</th>
                    <th class="py-2 px-4">U. Negocio</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($this->students as $student)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 {{ in_array($student->id, $selectedStudents) ? 'bg-blue-50' : '' }}">
                        <td class="py-2 px-4">
                            <input
                                type="checkbox"
                                wire:model.live="selectedStudents"
                                value="{{ $student->id }}"
                                class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                            />
                        </td>
                        <td class="py-2 px-4 font-semibold text-black">{{ $student->full_name }}</td>
                        <td class="py-2 px-4">{{ $student->age }} años</td>
                        <td class="py-2 px-4">{{ $student->groupRelation->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $student->customer->full_name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $student->businessUnit->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-400">
                            @if($search)
                                <span class="material-symbols-outlined text-4xl">search_off</span>
                                <p class="mt-2">No se encontraron alumnos con tu búsqueda</p>
                            @else
                                <span class="material-symbols-outlined text-4xl">school</span>
                                <p class="mt-2">No hay alumnos activos disponibles</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Información de selección y paginación -->
        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-black">
                Mostrando {{ $this->students->count() }} de {{ $this->students->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$this->students" />
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Configurar Generación de Registros</h2>
                        <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="generate">
                        <!-- Reinscripciones -->
                        <div class="mb-6 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="generateReinscriptions"
                                        wire:model.live="generateReinscriptions"
                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                        @if(!$reinscriptionService) disabled @endif
                                    />
                                    <label for="generateReinscriptions" class="ml-2 font-semibold text-lg">Generar Reinscripciones</label>
                                </div>
                                @if($reinscriptionService)
                                    <span class="text-lg font-bold text-green-600">${{ number_format($reinscriptionService->price, 2) }}</span>
                                @else
                                    <span class="text-red-600 text-sm">Servicio no disponible</span>
                                @endif
                            </div>

                            @if($generateReinscriptions)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">
                                    <div>
                                        <x-label for="reinscriptionYear" value="Año *" class="mb-1" />
                                        <x-input type="number" id="reinscriptionYear" wire:model.defer="reinscriptionYear" min="{{ now()->year }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('reinscriptionYear') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <x-label for="reinscriptionExpiresAt" value="Fecha de vencimiento *" class="mb-1"/>
                                        <x-input type="date" id="reinscriptionExpiresAt" wire:model.defer="reinscriptionExpiresAt" min="{{ now()->toDateString() }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('reinscriptionExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Mensualidades -->
                        <div class="mb-6 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="generateMonthlies"
                                        wire:model.live="generateMonthlies"
                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                        @if(!$monthlyService) disabled @endif
                                    />
                                    <label for="generateMonthlies" class="ml-2 font-semibold text-lg">Generar Mensualidades</label>
                                </div>
                                @if($monthlyService)
                                    <span class="text-lg font-bold text-green-600">${{ number_format($monthlyService->price, 2) }}</span>
                                @else
                                    <span class="text-red-600 text-sm">Servicio no disponible</span>
                                @endif
                            </div>

                            @if($generateMonthlies)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">
                                    <div>
                                        <x-label for="monthlyPeriod" value="Periodo (YYYY-MM) *" class="mb-1" />
                                        <x-input type="month" id="monthlyPeriod" wire:model.defer="monthlyPeriod" min="{{ now()->format('Y-m') }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('monthlyPeriod') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <x-label for="monthlyExpiresAt" value="Fecha de vencimiento *" class="mb-1" />
                                        <x-input type="date" id="monthlyExpiresAt" wire:model.defer="monthlyExpiresAt" min="{{ now()->toDateString() }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('monthlyExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Credenciales -->
                        <div class="mb-6 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="generateCredentials"
                                        wire:model.live="generateCredentials"
                                        class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                        @if(!$credentialService) disabled @endif
                                    />
                                    <label for="generateCredentials" class="ml-2 font-semibold text-lg">Generar Credenciales</label>
                                </div>
                                @if($credentialService)
                                    <span class="text-lg font-bold text-green-600">${{ number_format($credentialService->price, 2) }}</span>
                                @else
                                    <span class="text-red-600 text-sm">Servicio no disponible</span>
                                @endif
                            </div>

                            @if($generateCredentials)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-6">
                                    <div>
                                        <x-label for="credentialYear" value="Año *" class="mb-1" />
                                        <x-input type="number" id="credentialYear" wire:model.defer="credentialYear" min="{{ now()->year }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('credentialYear') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <x-label for="credentialExpiresAt" value="Fecha de vencimiento *" class="mb-1" />
                                        <x-input type="date" id="credentialExpiresAt" wire:model.defer="credentialExpiresAt" min="{{ now()->toDateString() }}"
                                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md sm:text-sm" />
                                        @error('credentialExpiresAt') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>

                        @error('selectedStudents')
                        <div class="text-xred-600 text-sm mb-4">{{ $message }}</div>
                        @enderror

                        <!-- Botones -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <button
                                type="button"
                                wire:click="closeModal"
                                class="bg-xwhite py-2 px-6 border border-gray-300 rounded-md shadow-sm text-sm font-semibold text-gray-700 hover:bg-gray-50"
                            >
                                CANCELAR
                            </button>
                            <button
                                type="submit"
                                class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray"
                            >
                                GENERAR
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
