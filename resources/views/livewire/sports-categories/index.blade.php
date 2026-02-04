<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">CATEGORÍAS DEPORTIVAS</h1>
        <p class="text-xgray-light">Lista de categorías deportivas</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-end items-center mb-4">
            @can('create', App\Models\SportsCategory::class)
                <a href="{{ route('sports-categories.create') }}" class="bg-xblack text-white px-4 py-2 rounded-lg hover:bg-xgray transition">
                    Crear
                </a>
            @endcan
        </div>
        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Año</th>
                    <th class="py-2 px-4">U. Negocio</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Creador</th>
                    <th class="py-2 px-4">Acción</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($sportsCategories as $category)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $category->name }}</td>
                        <td class="py-2 px-4">{{ $category->year }}</td>
                        <td class="py-2 px-4">{{ $category->businessUnit->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                            <span class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $category->is_active ? 'bg-xgreen' : 'bg-xred-600' }}"></span>
                                    {{ $category->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-2 px-4">{{ $category->creator->name ?? '-' }}</td>
                        <td class="py-2 px-4 items-center">
                            @can('update', $category)
                                <a href="{{ route('sports-categories.edit', $category->id) }}" class="text-black hover:text-gray-700">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            @can('deactivate', $category)
                                @if($category->is_active)
                                    <a wire:click="confirmDeactivate('{{ $category->id }}')"
                                       class="text-xred-600 hover:text-xred-700 cursor-pointer transition-colors duration-200 ml-4">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a
                                        class="text-xred-400 cursor-not-allowed ml-4">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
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
            <div class="text-black">Mostrando {{ $sportsCategories->count() }} de {{ $sportsCategories->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$sportsCategories" />
            </div>
        </div>
    </div>
    @if($confirmingDeactivate)
        <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar esta categoria deportiva?</p>

                <div class="flex justify-end space-x-6">
                    <button wire:click="$set('confirmingDeactivate', false)"
                            class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button wire:click="deactivate"
                            class="px-4 py-2 bg-xred text-white rounded hover:bg-xred-600">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
