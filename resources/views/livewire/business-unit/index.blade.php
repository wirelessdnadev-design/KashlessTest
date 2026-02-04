<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">UNIDADES DE NEGOCIO</h1>
        <p class="text-gray-500">Lista de unidades de negocio</p>
    </div>
    <div class="mx-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-4">
                <a href="{{ route('business-unit.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-black text-black">
                    Unidades de Negocio
                </a>
                <a href="{{ route('business-type.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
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
    <!-- Lista de Unidades de Negocio -->
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            <a href="{{ route('business-unit.create') }}"
               class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Crear</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Complejo</th>
                    <th class="py-2 px-4">Nº de local</th>
                    <th class="py-2 px-4">Nº Tel&eacute;fono</th>
                    <th class="py-2 px-4">Correo</th>
                    <th class="py-2 px-4">Tipo u. negocio</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($businessUnits as $unit)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $unit->name }}</td>
                        <td class="py-2 px-4">{{ $unit->complex->name }}</td>
                        <td class="py-2 px-4">{{ $unit->store_number }}</td>
                        <td class="py-2 px-4">{{ $unit->phone }}</td>
                        <td class="py-2 px-4 truncate max-w-[150px]">{{ $unit->email }}</td>
                        <td class="py-2 px-4">{{ $unit->businessType->name ?? '-' }}</td>
                        <td class="py-2 px-4">
                        <span class="flex items-center">
                            <span class="h-2 w-2 rounded-full mr-1 {{ $unit->is_active ? 'bg-green-600' : 'bg-red-600' }}"></span>
                            {{ $unit->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            <a href="{{ route('business-unit.edit', $unit) }}" title="Editar" class="text-black hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @can('deactivate', $unit)
                                @if($unit->is_active)
                                    <a wire:click="confirmDeactivate('{{ $unit->id }}')"
                                       class="text-red-500 hover:text-red-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @else
                                    <a
                                        class="text-gray-500 hover:text-red-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 py-4">
                            No hay unidades de negocio registradas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-8 flex justify-between items-center text-sm">
            <div class="text-sm text-gray-500">
                Mostrando {{ $businessUnits->count() }} de {{ $businessUnits->total() }} resultados
            </div>
            <div class="flex">
                <x-pagination :paginator="$businessUnits" />
            </div>
        </div>
        @if($confirmationDeactivate)
            <div class="fixed inset-0 flex items-center justify-center z-50">
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative bg-white rounded-lg p-6 w-96 shadow-lg z-10">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">¿Est&oacute;s seguro de que deseas desactivar esta Unidad de Negocio?</p>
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
