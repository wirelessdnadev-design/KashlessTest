<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CATEGOR&Iacute;AS DE PRODUCTOS</h1>
        <p class="text-xgray-light">Lista de categor&iacute;as de productos</p>
    </div>

    <div class="bg-xwhite shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            @can('create' , App\Models\ProductCategory::class)
            <a href="{{ route('product-categories.create') }}"
               class="bg-xblack text-xwhite px-4 py-2 rounded-lg hover:bg-gray">Crear</a>
            @endcan
        </div>

        @if (session('error'))
            <div class="bg-red-100 text-xred-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Descripci&oacute;n</th>
                    <th class="py-2 px-4">Creador</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-xgray">
                        <td class="py-2 px-4 font-semibold text-xblack">{{ $category->name }}</td>
                        <td class="py-2 px-4">{{ $category->description ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $category->creator->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                                <span class="flex items-center">
                                    <span class="h-2 w-2 rounded-full mr-1 {{ $category->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                    {{ $category->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                        </td>
                        <td class="py-2 px-7">
                            @can('update', $category)
                            <a href="{{ route('product-categories.edit', $category->id) }}" title="Editar" class="text-xblack hover:text-xgray">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @endcan
                            @can('deactivate', $category)
                                @if($category->is_active)
                                    <a wire:click="confirmDeactivate('{{ $category->id }}')"
                                       class="text-xred hover:text-xred-600 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a
                                        class="text-xred hover:text-xred-600 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-4">
                            No hay categor&iacute;as registradas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">
                Mostrando {{ $categories->count() }} de {{ $categories->total() }} resultados
            </div>
            <div>
                <x-pagination :paginator="$categories" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
            <div class="bg-xwhite rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar esta categoria de producto?</p>

                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-xred text-xwhite rounded hover:bg-xred-600">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

