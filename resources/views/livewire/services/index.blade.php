<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">SERVICIOS</h1>
        <p class="text-gray-500">Lista de servicios</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-end items-center mb-4">
        @can('create',App\Models\Service::class)
            <div class="flex items-center gap-4">
                <a href="{{ route('services.create') }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    Crear
                </a>
            </div>
        @endcan
        </div>

        <div class="flex gap-4 mb-6">
            <div>
                <select wire:model.live="filter_status" class="border rounded-md px-3 py-2 text-sm">
                    <option value="">Activo/Inactivo</option>
                    <option value="active">Activo</option>
                    <option value="inactive">Inactivo</option>
                </select>
            </div>
            <div>
                <select wire:model.live="filter_category" class="border rounded-md px-3 py-2 text-sm">
                    <option value="">Categor&iacute;a</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="border-b border-gray-300">
            <tr>
                <th class="py-2 px-4">Nombre</th>
                <th class="py-2 px-4">Descripción</th>
                <th class="py-2 px-4">Precio</th>
                <th class="py-2 px-4">Categoría</th>
                <th class="py-2 px-4">Estado</th>
                <th class="py-2 px-4">Acción</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($services as $service)
                <tr class="border-b hover:bg-gray-50 text-gray-700 border-gray-300">
                    <td class="py-2 px-4 font-semibold text-black">{{ $service->name }}</td>
                    <td class="py-2 px-4">{{ $service->description }}</td>
                    <td class="py-2 px-4">$ {{ number_format($service->price, 2) }}</td>
                    <td class="py-2 px-4">
                        {{ optional($service->category)->name ?? '-' }}
                    </td>
                    <td class="py-2 px-4">
                        @if ($service->is_active)
                            <span class="flex items-center">
                                    <span class="h-2 w-2 bg-green-600 rounded-full mr-1"></span> Activo
                                </span>
                        @else
                            <span class="flex items-center">
                                    <span class="h-2 w-2 bg-red-600 rounded-full mr-1"></span> Inactivo
                                </span>
                        @endif
                    </td>
                    <td class="py-2 px-4 space-x-2">
                        @can('update', $service)
                            <a href="{{ route('services.edit', $service->id) }}" class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        @endcan
                        @can('deactivate', $service)
                            @if ($service->is_active)
                                <button wire:click="confirmDeactivate('{{ $service->id }}')" class="text-red-500 hover:text-red-700">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            @else
                                <button class="text-red-500 hover:text-red-700 disabled">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            @endif
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-400">
                        No se encontraron resultados.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
        <div class="text-black">Mostrando {{ $services->count() }} de {{ $services->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$services" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar este servicio
                    <strong>{{ $serviceToDeactivate?->name }}</strong>?
                </p>
                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
