<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">PRODUCTOS</h1>
        <p class="text-gray-500">Lista de productos</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        @can('create' , App\Models\Product::class)
            <div class="flex justify-end items-center mb-4">
                <a href="{{ route('products.create') }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    Crear
                </a>
            </div>
        @endcan

        <div class="flex gap-4 mb-6">
            <div>
                <select wire:model.live="filter_status" class="border rounded-md px-3 py-2 text-sm">
                    <option value="">Activo/Inactivo</option>
                    <option value="active">Activo</option>
                    <option value="inactive">Inactivo</option>
                </select>
            </div>
            <div>
                <select wire:model.live="filter_concession" class="border rounded-md px-3 py-2 text-sm">
                    <option value="">Concesión</option>
                    @foreach($concessions as $concession)
                        <option value="{{ $concession->id }}">{{ $concession->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4 font-semibold">Nombre</th>
                    <th class="py-2 px-4 font-semibold">SKU</th>
                    <th class="py-2 px-4 font-semibold">Descripción</th>
                    <th class="py-2 px-4 font-semibold">Precio Compra</th>
                    <th class="py-2 px-4 font-semibold">Precio Venta</th>
                    <th class="py-2 px-4 font-semibold">Categoría</th>
                    <th class="py-2 px-4 font-semibold">Usuario</th>
                    <th class="py-2 px-4 font-semibold">Concesión</th>
                    <th class="py-2 px-4 font-semibold">Fecha de creación</th>
                    <th class="py-2 px-4 font-semibold">Estado</th>
                    <th class="py-2 px-4 font-semibold text-center">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($products as $product)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $product->name }}</td>
                        <td class="py-2 px-4">{{ $product->sku ?? '-' }}</td>
                        <td class="py-2 px-4">{{ Str::limit($product->description, 60, '...') }}</td>
                        <td class="py-2 px-4">$ {{ number_format($product->cost, 2) }}</td>
                        <td class="py-2 px-4">$ {{ number_format($product->sale_price, 2) }}</td>
                        <td class="py-2 px-4">{{ optional($product->category)->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ optional($product->creator)->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ optional($product->concession)->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $product->created_at->format('d/m/Y') }}</td>
                        <td class="py-2 px-4">
                            @if ($product->is_active)
                                <span class="flex items-center">
                                        <span class="h-2 w-2 bg-green-600 rounded-full mr-1"></span> Activo
                                    </span>
                            @else
                                <span class="flex items-center">
                                        <span class="h-2 w-2 bg-red-600 rounded-full mr-1"></span> Inactivo
                                    </span>
                            @endif
                        </td>
                        <td class="py-2 px-4 space-x-2 text-center">
                            @can('update', $product)
                            <a href="{{ route('products.edit', $product->id) }}" class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @endcan
                            @can('deactivate', $product)
                                @if ($product->is_active)
                                    <button wire:click="confirmDeactivate('{{ $product->id }}')" class="text-red-500 hover:text-red-700">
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
                        <td colspan="11" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-black">
                Mostrando {{ $products->count() }} de {{ $products->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$products" />
            </div>
        </div>
    </div>

    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                <p class="mb-6">
                    ¿Est&aacute;s seguro de que deseas desactivar el producto
                    <strong>{{ $productToDeactivate?->name }}</strong>?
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
