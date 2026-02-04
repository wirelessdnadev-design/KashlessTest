<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">COMPLEJOS</h1>
        <p class="text-xgray-light">Lista de complejos</p>
    </div>

    <div class="bg-xwhite shadow rounded-lg p-6 mt-6">
        <div class="flex justify-end items-center mb-4">
            @can('create' , App\Models\Complex::class)
            <a href="{{ route('complexes.create') }}" class="bg-xblack text-xwhite px-4 py-2 rounded-lg hover:bg-xgray transition">
                Crear
            </a>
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
                    <th class="py-2 px-4">Direcci&oacute;n</th>
                    <th class="py-2 px-4">Nº Tel&eacute;fono</th>
                    <th class="py-2 px-4">Correo</th>
                    <th class="py-2 px-4">IVA</th>
                    <th class="py-2 px-4">Estado</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($complexes as $complex)
                    <tr class="border-b hover:bg-gray-50 text-xgray border-gray-300">
                        <td class="py-2 px-4 font-semibold text-xblack">{{ $complex->name }}</td>
                        <td class="py-2 px-4">{{ $complex->address }}</td>
                        <td class="py-2 px-4">{{ $complex->phone }}</td>
                        <td class="py-2 px-4 truncate max-w-[150px]">{{ $complex->email }}</td>
                        <td class="py-2 px-4">{{ $complex->tax }}%</td>
                        <td class="py-2 px-4">
                            @if ($complex->is_active)
                                <span class="flex items-center">
                                        <span class="h-2 w-2 bg-xgreen rounded-full mr-1"></span> Activo
                                    </span>
                            @else
                                <span class="flex items-center">
                                        <span class="h-2 w-2 bg-xred-600 rounded-full mr-1"></span> Inactivo
                                    </span>
                            @endif
                        </td>
                        <td class="py-2 px-4 space-x-2">
                            @can('update', $complex)
                            <a  href="{{ route('complexes.update', $complex->id) }}" class="text-xblack hover:text-xgray">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @endcan
                            @can('deactivate', $complex)
                            @if($complex->is_active)
                                <a wire:click="confirmDeactivate('{{ $complex->id }}')"
                                   class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200">
                                    <span class="material-symbols-outlined">close</span>
                                </a>
                                @else
                                <a
                                   class="text-xred hover:text-xred-700 cursor-pointer transition-colors duration-200 disabled">
                                    <span class="material-symbols-outlined">close</span>
                                </a>
                            @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-between items-center text-sm text-gray-400">
            <div class="text-xblack">Mostrando {{ $complexes->count() }} de {{ $complexes->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$complexes" />
            </div>
        </div>
        @if($confirmingDeactivate)
            <div class="fixed inset-0 bg-opacity-100 flex items-center justify-center z-50">
                <div class="bg-xwhite rounded-lg p-6 w-96">
                    <h2 class="text-lg font-bold mb-4">Confirmar desactivaci&oacute;n</h2>
                    <p class="mb-6">¿Est&aacute;s seguro de que deseas desactivar este complejo?</p>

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
</div>
