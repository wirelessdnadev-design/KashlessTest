<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold text-gray-800">CREAR QR PARA TICKET</h1>
        <p class="text-gray-500">Crea un QR para el ticket</p>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6 m-8">
        {{-- Form --}}
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:col-span-2 gap-x-8 gap-y-6">
                    <!-- Name -->
                    <div>
                        <x-label for="name" value="Nombre"/>
                        <x-input
                            type="text"
                            id="name"
                            wire:model.defer="name"
                            placeholder="Ticket QR Nombre"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                        />
                        @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Url -->
                    <div>
                        <x-label for="url" value="Url"/>
                        <x-input
                            type="text"
                            id="url"
                            wire:model.defer="url"
                            placeholder="https://example.com"
                            class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm"
                        />
                        @error('url')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Unidad de Negocio -->
                    <div>
                        <x-label for="business_unit_id" value="Unidad de Negocio"/>
                        <select wire:model.live="business_unit_id"
                                @disabled($concession_id)
                                class="mt-1 block w-full text-gray-700 px-3 py-2 border border-gray-300 rounded-md
                               focus:ring-gray-500 focus:border-gray-500 sm:text-sm
                               {{ $concession_id ? 'bg-gray-100 cursor-not-allowed opacity-70' : 'bg-white' }}">
                            <option value="">Seleccionar...</option>
                            @foreach ($businessUnits as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        @error('business_unit_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <!-- Concesión -->
                    <div>
                        <x-label for="concession_id" value="Concesión"/>
                        <select wire:model.live="concession_id"
                                @disabled($business_unit_id)
                                class="mt-1 block w-full text-gray-700 px-3 py-2 border border-gray-300 rounded-md
                               focus:ring-gray-500 focus:border-gray-500 sm:text-sm
                               {{ $business_unit_id ? 'bg-gray-100 cursor-not-allowed opacity-70' : 'bg-white' }}">
                            <option value="">Seleccionar...</option>
                            @foreach ($concessions as $concession)
                                <option value="{{ $concession->id }}">{{ $concession->name }}</option>
                            @endforeach
                        </select>
                        @error('concession_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <!-- Status -->
                    <div>
                        <x-label for="is_active" value="Estado"/>
                        <div class="mt-2 flex items-center">
                            <button type="button" wire:click="$toggle('is_active')"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    duration-200 {{ $is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200
                                {{ $is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                            <span
                                class="text-sm font-medium ml-3 {{ $is_active ? 'text-green-700' : 'text-gray-500' }}">
                                {{ $is_active ? 'Activo' : 'Inactivo' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8">
                <a href="{{ route('ticket-qr.index') }}"
                   class="bg-white py-2 px-6 border border-red-500 rounded-md shadow-sm text-sm font-semibold text-red-500 hover:bg-red-50 focus:outline-none">
                    CANCELAR
                </a>
                <button type="submit"
                        class="ml-3 inline-flex justify-center py-2 px-8 border border-transparent shadow-sm text-sm font-semibold rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none">
                    GUARDAR
                </button>
            </div>
        </form>
    </div>
</div>
