<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CREAR GRUPO</h1>
        <p class="text-xgray-light">Crea un grupo deportivo</p>
    </div>

    <div class="bg-xwhite rounded-xl shadow-md p-6 m-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <x-label for="name" value="Nombre" />
                    <x-input
                        id="name"
                        type="text"
                        wire:model.defer="name"
                        placeholder="Ej: Fútbol Sub-15 Grupo A"
                        maxlength="50"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('name')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="category_id" value="Categoría Deportiva" />
                    <select wire:model.defer="category_id"
                            id="category_id"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona una categoría</option>
                        @foreach($sportsCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="coach_id" value="Entrenador" />
                    <select wire:model.defer="coach_id"
                            id="coach_id"
                            class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm">
                        <option value="">Selecciona un entrenador</option>
                        @foreach($coaches as $coach)
                            <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                        @endforeach
                    </select>
                    @error('coach_id')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="max_capacity" value="Capacidad Máxima" />
                    <x-input
                        id="max_capacity"
                        type="number"
                        wire:model.defer="max_capacity"
                        placeholder="Ej: 25"
                        min="1"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('max_capacity')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <x-label for="training_days" value="Días de Entrenamiento" />
                    <div class="mt-2 space-y-2">
                        @foreach($availableDays as $day)
                            <label class="inline-flex items-center mr-4">
                                <input type="checkbox"
                                       wire:model.defer="training_days"
                                       value="{{ $day }}"
                                       class="rounded border-gray-300 text-xblack focus:ring-xgray-light">
                                <span class="ml-2 text-sm">{{ $day }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('training_days')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="start_time" value="Hora de Inicio" />
                    <x-input
                        id="start_time"
                        type="time"
                        wire:model.defer="start_time"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('start_time')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-label for="end_time" value="Hora de Fin" />
                    <x-input
                        id="end_time"
                        type="time"
                        wire:model.defer="end_time"
                        class="mt-1 block w-full px-3 py-2 bg-xwhite border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-xgray-light focus:border-xgray-light sm:text-sm"
                    />
                    @error('end_time')
                    <span class="text-xred-600 text-xs">{{ $message }}</span>
                    @enderror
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
                <a href="{{ route('groups.index') }}"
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
