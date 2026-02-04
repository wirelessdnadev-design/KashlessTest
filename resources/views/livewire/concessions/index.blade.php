<div>
    <div class="flex flex-col m-8">
        <h1 class="text-2xl font-bold">CONCESIONES</h1>
        <p class="text-gray-500">Lista de concesiones</p>
    </div>
    <div class="mx-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-4">
                <a href="{{ route('concessions.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-black text-black">
                    Concesiones
                </a>
                <a href="{{ route('concessions-type.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Tipo de Concesi&oacute;n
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
            <a href="{{ route('concessions.create') }}" wire:navigate
               class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                Crear
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead>
                <tr>
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Complejo</th>
                    <th class="px-4 py-2">N&uacute;mero de local</th>
                    <th class="px-4 py-2">N&uacute;mero de tel&eacute;fono</th>
                    <th class="px-4 py-2">Tipo de concesi&oacute;n</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2 text-center">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse($concessions as $concession)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-gray-900 whitespace-nowrap">
                            {{ $concession->name }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            {{ $concession->complex->name }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            {{ $concession->store_number ?? '' }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            {{ $concession->phone ?? '' }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            {{ $concession->concessionType->name ?? '' }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="h-2 w-2 rounded-full mr-1 {{ $concession->is_active ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                {{ $concession->is_active ? 'Activo' : 'Inactivo' }}
                            </div>
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap text-center">
                            <a href="{{ route('concessions.edit', $concession) }}"
                               class="text-black font-semibold inline-flex items-center hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @can('deactivate', $concession)
                                @if($concession->is_active)
                                    <a wire:click="confirmDeactivate('{{ $concession->id }}')"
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
                            No hay concesiones registradas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Mostrando
                <span class="font-medium">{{ $concessions->firstItem() ?? 0 }}</span>
                a
                <span class="font-medium">{{ $concessions->lastItem() ?? 0 }}</span>
                de
                <span class="font-medium">{{ $concessions->total() }}</span>
                resultados
            </div>

            <div>
                <x-pagination :paginator="$concessions" />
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
