<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">TIPO DE UNIDAD DE NEGOCIO</h1>
        <p class="text-gray-500">Lista tipos de unidad de negocio</p>
    </div>
    <div class="mx-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-4">
                <a href="{{ route('business-unit.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Unidades de Negocio
                </a>
                <a href="{{ route('business-type.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-black text-black">
                    Tipo Unidad de Negocio
                </a>
            </nav>
        </div>
    </div>
    <div class="m-8">
        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @elseif(session()->has('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            <a href="{{route('business-type.create')}}"
               class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Crear
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4 text-right">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                {{-- list business type --}}
                @forelse( $businessTypes as $type )
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $type->name }}</td>
                        <td class="py-2 px-4">
                        <span class="flex items-center">
                            <span class="h-2 w-2 rounded-full mr-2 {{$type->is_active ? 'bg-green-600' : 'bg-red-600'}}"></span>
                            {{ $type->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                        </td>
                        <td class="py-2 px-4 space-x-2 text-right">
                            <a href="{{ route('business-type.edit', $type->id) }}" title="Editar"
                               class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @can('deactivate', $type)
                                @if($type->is_active)
                                    <a wire:click="confirmDeactivate('{{ $type->id }}')"
                                       class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @else
                                    <a
                                        class="text-gray-500 hover:text-gray-400 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 px-4 text-center text-gray-500">
                            No hay tipos de unidad de negocio disponibles.
                        </td>
                    </tr>
                @endforelse
                {{-- end list business type --}}
                </tbody>
            </table>
        </div>
        {{-- ... Pagination ... --}}
        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            @if ($businessTypes->total() > 0)
                <div class="text-black">Mostrando {{ $businessTypes->lastItem() }} resultados de {{ $businessTypes->total() }} resultados</div>
            @else
                <div class="text-black">Mostrando 0 de 0 resultados</div>
            @endif
            <div class="flex">
                <x-pagination :paginator="$businessTypes" />
            </div>
        </div>
        @if($confirmationDeactivate)
            <div class="fixed inset-0 flex items-center justify-center z-50">
                <!-- Fondo oscuro (overlay) -->
                <div class="absolute inset-0 bg-black opacity-50"></div>

                <!-- Contenido del modal -->
                <div class="relative bg-white rounded-lg p-6 w-96 shadow-lg z-10">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">¿Est&oacute;s seguro de que deseas desactivar este tipo de unidad de negocio?</p>

                    <div class="flex justify-end space-x-6">
                        <button wire:click="$set('confirmationDeactivate', false)"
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
</div>
