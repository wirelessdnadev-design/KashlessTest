<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-xblack">EDITAR NIÑO</h1>
        <p class="text-xgray-light mb-4">Actualiza la información del niño - Paso {{ $currentStep }} de {{ $type === 'JUGADOR' && $currentStep > 2 ? 2 : $totalSteps }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        @if(session()->has('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Indicador de pasos -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <!-- Paso 1 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $currentStep >= 1 ? 'bg-xblack text-white' : 'bg-gray-300 text-gray-600' }} font-semibold">
                        1
                    </div>
                    <span class="text-xs mt-2 text-center {{ $currentStep >= 1 ? 'text-xblack font-semibold' : 'text-gray-500' }}">Información<br>Personal</span>
                </div>
                <div class="flex-1 h-1 {{ $currentStep > 1 ? 'bg-xblack' : 'bg-gray-300' }} mx-2"></div>

                <!-- Paso 2 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $currentStep >= 2 ? 'bg-xblack text-white' : 'bg-gray-300 text-gray-600' }} font-semibold">
                        2
                    </div>
                    <span class="text-xs mt-2 text-center {{ $currentStep >= 2 ? 'text-xblack font-semibold' : 'text-gray-500' }}">Contacto y<br>Asignación</span>
                </div>

                @if($type === 'ALUMNO' || !$type)
                    <div class="flex-1 h-1 {{ $currentStep > 2 ? 'bg-xblack' : 'bg-gray-300' }} mx-2"></div>

                    <!-- Paso 3 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $currentStep >= 3 ? 'bg-xblack text-white' : 'bg-gray-300 text-gray-600' }} font-semibold">
                            3
                        </div>
                        <span class="text-xs mt-2 text-center {{ $currentStep >= 3 ? 'text-xblack font-semibold' : 'text-gray-500' }}">Información<br>Médica</span>
                    </div>
                    <div class="flex-1 h-1 {{ $currentStep > 3 ? 'bg-xblack' : 'bg-gray-300' }} mx-2"></div>

                    <!-- Paso 4 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $currentStep >= 4 ? 'bg-xblack text-white' : 'bg-gray-300 text-gray-600' }} font-semibold">
                            4
                        </div>
                        <span class="text-xs mt-2 text-center {{ $currentStep >= 4 ? 'text-xblack font-semibold' : 'text-gray-500' }}">Documentos</span>
                    </div>
                @endif
            </div>
        </div>

        <form wire:submit.prevent="{{ $currentStep < $totalSteps ? 'nextStep' : 'update' }}">
            <!-- Paso 1: Información Personal -->
            @if($currentStep === 1)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-xblack mb-4 border-b pb-2">Información Personal</h3>
                    </div>

                    <div>
                        <x-label for="full_name" value="Nombre completo *" class="mb-1" />
                        <x-input type="text" id="full_name" wire:model.defer="full_name" placeholder="Juan Pérez García" maxlength="100"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                        @error('full_name') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="birth_date" value="Fecha de nacimiento *" class="mb-1" />
                        <x-input type="date" id="birth_date" wire:model.live="birth_date"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                        @error('birth_date') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="birth_place" value="Lugar de nacimiento *" class="mb-1" />
                        <x-input type="text" id="birth_place" wire:model.defer="birth_place" placeholder="Tijuana, Baja California" maxlength="150"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                        @error('birth_place') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="age" value="Edad *" class="mb-1" />
                        <x-input type="number" id="age" wire:model.defer="age" placeholder="10" min="0" max="120"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm bg-gray-50"
                                 readonly />
                        @error('age') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="gender" value="Género *" class="mb-1" />
                        <select wire:model.defer="gender" id="gender"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona el género</option>
                            <option value="F">Femenino</option>
                            <option value="M">Masculino</option>
                        </select>
                        @error('gender') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="type" value="Tipo *" class="mb-1" />
                        <select wire:model.live="type" id="type"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona el tipo</option>
                            <option value="ALUMNO">Alumno</option>
                            <option value="JUGADOR">Jugador</option>
                        </select>
                        @error('type') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                        @if($type)
                            <p class="text-xs text-gray-500 mt-1">
                                @if($type === 'ALUMNO')
                                    <span class="text-orange-600 font-medium">Requiere información médica y documentos</span>
                                @else
                                    <span class="text-green-600">✓ Solo información básica requerida</span>
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Paso 2: Contacto y Asignación -->
            @if($currentStep === 2)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-xblack mb-4 border-b pb-2">Información de Contacto</h3>
                    </div>

                    <div>
                        <x-label for="customer_search" value="Cliente (Padre/Tutor) *" class="mb-1" />
                        <div class="relative" x-data="{ open: @entangle('showCustomerDropdown') }">
                            <input
                                type="text"
                                id="customer_search"
                                wire:model.live.debounce.300ms="customerSearch"
                                @focus="$wire.showCustomerDropdown = true"
                                placeholder="Buscar por nombre o teléfono..."
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                                autocomplete="off"
                            />

                            @if($customer_id)
                                <button
                                    type="button"
                                    wire:click="clearCustomer"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif

                            <!-- Dropdown de resultados -->
                            @if(count($filteredCustomers) > 0)
                                <div
                                    x-show="open"
                                    @click.away="open = false"
                                    class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"
                                >
                                    @foreach($filteredCustomers as $customer)
                                        <div
                                            wire:click="selectCustomer('{{ $customer->id }}')"
                                            class="px-4 py-2 hover:bg-gray-100 cursor-pointer {{ $customer_id === $customer->id ? 'bg-blue-50' : '' }}"
                                        >
                                            <div class="font-medium text-gray-900">{{ $customer->full_name }}</div>
                                            @if($customer->phone)
                                                <div class="text-sm text-gray-500">{{ $customer->phone }}</div>
                                            @endif
                                            @if($customer->email)
                                                <div class="text-xs text-gray-400">{{ $customer->email }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @error('customer_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="relationship" value="Relación *" class="mb-1" />
                        <select wire:model.defer="relationship" id="relationship"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona la relación</option>
                            <option value="MADRE">Madre</option>
                            <option value="PADRE">Padre</option>
                            <option value="MAESTRO">Maestro</option>
                        </select>
                        @error('relationship') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="emergency_phone" value="Teléfono de emergencia *" class="mb-1" />
                        <x-input wire:model.defer="emergency_phone" type="text" id="emergency_phone" placeholder="6641234567" maxlength="12" pattern="[0-9]*"
                                 inputmode="numeric"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                                 oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                        @error('emergency_phone') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-xblack mb-4 border-b pb-2 mt-4">Asignación</h3>
                    </div>

                    <div>
                        <x-label for="business_unit_id" value="Unidad de negocio *" class="mb-1" />
                        <select wire:model.defer="business_unit_id" id="business_unit_id"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona una unidad de negocio</option>
                            @foreach($businessUnits as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        @error('business_unit_id') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    @if($type === 'ALUMNO')
                    <div>
                        <x-label for="group" value="Grupo" class="mb-1" />
                        <select wire:model.defer="group" id="group"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona un grupo (opcional)</option>
                            @foreach($groups as $grp)
                                <option value="{{ $grp->id }}">{{ $grp->name }}</option>
                            @endforeach
                        </select>
                        @error('group') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" wire:model.defer="is_active"
                               class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                        <x-label for="is_active" value="Activo" class="ml-2" />
                    </div>
                </div>
            @endif

            <!-- Paso 3: Información Médica -->
            @if($currentStep === 3)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-xblack mb-4 border-b pb-2">
                            Información Médica
                            @if($type === 'ALUMNO')
                                <span class="text-xred-600">*</span>
                            @else
                                <span class="text-xs font-normal text-gray-500">(Opcional)</span>
                            @endif
                        </h3>
                    </div>

                    <div>
                        <x-label for="height_cm" :value="$type === 'ALUMNO' ? 'Altura (cm) *' : 'Altura (cm)'" class="mb-1" />
                        <x-input type="number" id="height_cm" wire:model.defer="height_cm" placeholder="150" min="1" max="300"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                        @error('height_cm') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="weight_kg" :value="$type === 'ALUMNO' ? 'Peso (kg) *' : 'Peso (kg)'" class="mb-1" />
                        <x-input type="number" step="0.01" id="weight_kg" wire:model.defer="weight_kg" placeholder="45.5" min="0.1" max="500"
                                 class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                        @error('weight_kg') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <x-label for="blood_type" :value="$type === 'ALUMNO' ? 'Tipo de sangre *' : 'Tipo de sangre'" class="mb-1" />
                        <select wire:model.defer="blood_type" id="blood_type"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm">
                            <option value="">Selecciona el tipo de sangre</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                        @error('blood_type') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Lesión Ósea -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <input type="checkbox" id="bone_injury" wire:model.live="bone_injury"
                                       class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                                <x-label for="bone_injury" value="Lesión ósea" class="ml-2 font-medium" />
                            </div>
                            @if($bone_injury)
                                <textarea wire:model.defer="bone_injury_detail" id="bone_injury_detail" rows="3" placeholder="Describe la lesión ósea..." maxlength="255"
                                          class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm mt-2"></textarea>
                                @error('bone_injury_detail') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                            @endif
                        </div>

                        <!-- Lesión Muscular -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <input type="checkbox" id="muscle_injury" wire:model.live="muscle_injury"
                                       class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                                <x-label for="muscle_injury" value="Lesión muscular" class="ml-2 font-medium" />
                            </div>
                            @if($muscle_injury)
                                <textarea wire:model.defer="muscle_injury_detail" id="muscle_injury_detail" rows="3" placeholder="Describe la lesión muscular..." maxlength="255"
                                          class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm mt-2"></textarea>
                                @error('muscle_injury_detail') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                            @endif
                        </div>

                        <!-- Alergias -->
                        <div class="border border-gray-200 rounded-lg p-4 md:col-span-2">
                            <div class="flex items-center mb-2">
                                <input type="checkbox" id="has_allergy" wire:model.live="has_allergy"
                                       class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                                <x-label for="has_allergy" value="Tiene alergias" class="ml-2 font-medium" />
                            </div>
                            @if($has_allergy)
                                <textarea wire:model.defer="allergy_detail" id="allergy_detail" rows="3" placeholder="Describe las alergias..." maxlength="255"
                                          class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm mt-2"></textarea>
                                @error('allergy_detail') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Paso 4: Documentos -->
            @if($currentStep === 4)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-xblack mb-4 border-b pb-2">
                            Documentos
                            @if($type === 'ALUMNO')
                                <span class="text-xred-600">*</span>
                            @else
                                <span class="text-xs font-normal text-gray-500">(Opcional)</span>
                            @endif
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Formatos permitidos: PDF, JPG, JPEG, PNG. Tamaño máximo: 5MB por archivo.</p>
                    </div>

                    <!-- Acta de nacimiento -->
                    <div>
                        <x-label for="birth_certificate_file" value="Acta de nacimiento" class="mb-1" />
                        @if($existing_birth_certificate)
                            <div class="mb-2 p-3 bg-green-50 border border-green-200 rounded flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm text-green-800">Documento cargado</span>
                                    <a href="{{ Storage::url($existing_birth_certificate) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Ver</a>
                                </div>
                                <button type="button" wire:click="removeDocument('birth_certificate')" class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                        <input type="file" id="birth_certificate_file" wire:model="birth_certificate_file" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
                        @error('birth_certificate_file') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="birth_certificate_file" class="text-xs text-blue-600 mt-1">Subiendo archivo...</div>
                    </div>

                    <!-- CURP o credencial -->
                    <div>
                        <x-label for="curp_or_school_id_file" value="CURP o credencial escolar" class="mb-1" />
                        @if($existing_curp_or_school_id)
                            <div class="mb-2 p-3 bg-green-50 border border-green-200 rounded flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm text-green-800">Documento cargado</span>
                                    <a href="{{ Storage::url($existing_curp_or_school_id) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Ver</a>
                                </div>
                                <button type="button" wire:click="removeDocument('curp_or_school_id')" class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                        <input type="file" id="curp_or_school_id_file" wire:model="curp_or_school_id_file" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
                        @error('curp_or_school_id_file') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="curp_or_school_id_file" class="text-xs text-blue-600 mt-1">Subiendo archivo...</div>
                    </div>

                    <!-- Fotografías -->
                    <div>
                        <x-label for="photos_file" value="Fotografías" class="mb-1" />
                        @if($existing_photos)
                            <div class="mb-2 p-3 bg-green-50 border border-green-200 rounded flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm text-green-800">Documento cargado</span>
                                    <a href="{{ Storage::url($existing_photos) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Ver</a>
                                </div>
                                <button type="button" wire:click="removeDocument('photos')" class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                        <input type="file" id="photos_file" wire:model="photos_file" accept=".jpg,.jpeg,.png"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
                        @error('photos_file') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="photos_file" class="text-xs text-blue-600 mt-1">Subiendo archivo...</div>
                    </div>

                    <!-- Certificado médico -->
                    <div>
                        <x-label for="medical_certificate_file" value="Certificado médico" class="mb-1" />
                        @if($existing_medical_certificate)
                            <div class="mb-2 p-3 bg-green-50 border border-green-200 rounded flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm text-green-800">Documento cargado</span>
                                    <a href="{{ Storage::url($existing_medical_certificate) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Ver</a>
                                </div>
                                <button type="button" wire:click="removeDocument('medical_certificate')" class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                        <input type="file" id="medical_certificate_file" wire:model="medical_certificate_file" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
                        @error('medical_certificate_file') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="medical_certificate_file" class="text-xs text-blue-600 mt-1">Subiendo archivo...</div>
                    </div>
                </div>
            @endif

            <!-- Botones de navegación -->
            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <div>
                    @if($currentStep > 1)
                        <button type="button" wire:click="previousStep"
                                class="bg-xwhite py-2 px-6 border border-gray-300 rounded-md shadow-sm text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            ← ANTERIOR
                        </button>
                    @else
                        <a href="{{ route('kids.index') }}"
                           class="bg-xwhite py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50">
                            CANCELAR
                        </a>
                    @endif
                </div>

                <div>
                    @if($type === 'JUGADOR' && $currentStep === 2)
                        <button type="submit"
                                class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray">
                            ACTUALIZAR
                        </button>
                    @elseif($currentStep < $totalSteps)
                        <button type="submit"
                                class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray">
                            SIGUIENTE →
                        </button>
                    @else
                        <button type="submit"
                                class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray">
                            ACTUALIZAR
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
