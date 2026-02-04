<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">MODIFICAR CLIENTE</h1>
        <p class="text-gray-500 mb-4">Actualizar los datos del cliente</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 m-8">

        @if(session()->has('message'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit.prevent="save" class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                <!-- Nombre -->
                <div>
                    <x-label for="full_name" value="Nombre completo" class="mb-1" />
                    <x-input type="text" id="full_name" wire:model.defer="full_name"
                             placeholder="Juan Pérez"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md
                             focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                    @error('full_name') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <x-label for="phone" value="Número de teléfono" class="mb-1" />
                    <x-input wire:model="phone" type="text" id="phone" placeholder="664123200" maxlength="11" pattern="[0-9]*"
                             inputmode="numeric"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"
                             oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                    @error('phone') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <x-label for="email" value="Correo electrónico" class="mb-1" />
                    <x-input type="email" id="email" wire:model.defer="email"
                             placeholder="cliente@correo.com"
                             class="block w-full px-3 py-2 border border-gray-300 rounded-md
                             focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm" />
                    @error('email') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Dirección -->
                <div>
                    <x-label for="address" value="Dirección" class="mb-1" />
                    <input type="text" id="address" wire:model.defer="address"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black sm:text-sm"/>
                    @error('address') <span class="text-xred-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Business Unit (solo lectura) -->
                <div>
                    <x-label for="business_unit_id" value="Unidad de negocio" class="mb-1" />
                    <select id="business_unit_id"
                            disabled
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed
                            sm:text-sm">
                        <option value="">{{ $businessUnitName }}</option>
                    </select>
                    <span class="text-gray-400 text-xs">Este campo no se puede modificar.</span>
                </div>

            </div>

            <!-- Botones -->
            <div class="lg:col-span-2 flex justify-end space-x-6 mt-4">
                <a href="{{ route('customers.index') }}"
                   class="bg-white py-2 px-6 border border-xred-600 rounded-md shadow-sm text-sm font-semibold text-xred-600 hover:bg-red-50">
                    CANCELAR
                </a>

                <button type="submit"
                        class="inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-xwhite bg-xblack hover:bg-xgray">
                    GUARDAR
                </button>
            </div>

        </form>
    </div>
</div>

