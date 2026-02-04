<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CANCHAS</h1>
        <p class="text-gray-500">Lista de canchas</p>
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
    <div class="bg-xwhite shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            @can('create', App\Models\PlayingField::class)
                <a href="{{ route('playing-fields.create') }}"
                   class="bg-xblack text-xwhite px-4 py-2 rounded-lg hover:bg-gray-800">Crear</a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Complejo</th>
                    <th class="py-2 px-4">Unidades de Negocio</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($fields as $field)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-xblack">{{ $field->name }}</td>
                        <td class="py-2 px-4">{{ $field->complex->name }}</td>
                        <td class="py-2 px-4">
                            @foreach($field->businessUnits as $bu)
                                @if($loop->last)
                                    <span class="text-xs">{{ $bu->name }}</span>
                                @else
                                    <span class="text-xs">{{ $bu->name }},</span>
                                @endif
                            @endforeach
                        </td>
                        <td class="py-2 px-4">
                            <span class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $field->is_active ? 'bg-xgreen' : 'bg-xred' }}"></span>
                                {{ $field->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            @can('update', $field)
                                <a href="{{ route('playing-fields.edit', $field) }}" title="Editar" class="text-xblack hover:text-xgray-light">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                            @can('deactivate', $field)
                                @if($field->is_active)
                                    <a wire:click="confirmDeactivate('{{ $field->id }}')"
                                       class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @else
                                    <a class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200 disabled">
                                        <span class="material-symbols-outlined">close</span>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 py-4">
                            No se encontrar&oacute;n resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-8 flex justify-between items-center text-sm">
            <div class="text-sm text-gray-500">
                Mostrando {{ $fields->count() }} de {{ $fields->total() }} resultados
            </div>
            <div class="flex">
                <x-pagination :paginator="$fields" />
            </div>
        </div>
        @if($confirmationDeactivate)
            <div class="fixed inset-0 flex items-center justify-center z-50">
                <div class="absolute inset-0 bg-xblack opacity-50"></div>
                <div class="relative bg-xwhite rounded-lg p-6 w-96 shadow-lg z-10">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">
                        ¿Est&aacute;s seguro de que deseas desactivar
                        <strong>{{ $fieldToDeactivate->name }}</strong>?
                    </p>
                    <div class="flex justify-end space-x-6">
                        <button wire:click="$set('confirmationDeactivate', false)"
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
</div>
