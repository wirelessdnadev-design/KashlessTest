<div>

    <div class="flex flex-col m-8">
        <h2 class="text-2xl font-bold">TIPO CONSECI&Oacute;N</h2>
        <p class="text-gray-500">Lista de tipo concesi&oacute;n</p>
    </div>
    <div class="mx-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-4">
                <a href="{{ route('concessions.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Concesiones
                </a>
                <a href="{{ route('concessions-type.index') }}"
                   wire:navigate
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                      border-black text-black">
                    Tipo de Concesi&oacute;n
                </a>
            </nav>
        </div>
    </div>
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-end items-center mb-4">
            <a href="{{ route('concessions-type.create') }}" wire:navigate class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                Crear
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead>
                <tr>
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2 text-center">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @foreach($concessionsType as $concessionType)
                    <tr class="border-b hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-gray-900 whitespace-nowrap">
                            {{ $concessionType->name }}
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($concessionType->is_active)
                                    <span class="inline-block h-2 w-2 bg-green-500 rounded-full mr-1" title="Activo"></span>
                                    <span class="text-sm text-gray-900">Activo</span>
                                @else
                                    <span class="inline-block h-2 w-2 bg-red-500 rounded-full mr-1" title="Inactivo"></span>
                                    <span class="text-sm text-gray-900">Inactivo</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-2 px-4 whitespace-nowrap text-center">
                            <a href="{{ route('concessions-type.edit', $concessionType) }}"
                               class="text-black font-semibold inline-flex items-center hover:text-gray-700">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between px-2.5 py-4">
            <div class="text-sm text-gray-700 mt-5">
                Mostrando
                <span class="font-medium">{{ $concessionsType->firstItem() ?? 0 }}</span>
                a
                <span class="font-medium">{{ $concessionsType->lastItem() ?? 0 }}</span>
                de
                <span class="font-medium">{{ $concessionsType->total() }}</span>
                resultados
            </div>

            <div>
                <x-pagination :paginator="$concessionsType" />
            </div>
        </div>
    </div>
</div>
