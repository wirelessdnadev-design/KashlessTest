<div class="flex flex-col m-8">
    <div>
        <h1 class="text-2xl font-bold">CLIENTES</h1>
        <p class="text-xgray-light">Lista de clientes</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <div class="flex flex-wrap gap-4">
                <select wire:model.live="filter_business_unit" class="border rounded px-3 py-2 text-sm text-gray-600 min-w-[150px] border-gray-300">
                    <option value="">Unidad de negocio</option>
                    @foreach($businessUnits as $businessUnit)
                        <option value="{{ $businessUnit->id }}">{{ $businessUnit->name }}</option>
                    @endforeach
                </select>
                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Búsqueda"
                       class="border rounded px-3 py-2 text-sm min-w-[180px] border-gray-300"  />
            </div>
            @can('create',App\Models\Customer::class)
                <a href="{{route('customers.create')}}" class="bg-xblack text-white px-4 py-2 rounded-lg hover:bg-xgray transition ">
                    Crear
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-gray-300">
                <tr>
                    <th class="py-2 px-4">Nombre</th>
                    <th class="py-2 px-4">Nº Tel&eacute;fono</th>
                    <th class="py-2 px-4">Correo</th>
                    <th class="py-2 px-4">U. Negocio</th>
                    <th class="py-2 px-4">Direcci&oacute;n</th>
                    <th class="py-2 px-4">Acci&oacute;n</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($customers as $customer)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 text-gray-700">
                        <td class="py-2 px-4 font-semibold text-black">{{ $customer->full_name }}</td>
                        <td class="py-2 px-4">{{ $customer->phone ?? '-' }}</td>
                        <td class="py-2 px-4 truncate max-w-[150px]">{{ $customer->email }}</td>
                        <td class="py-2 px-4">{{ $customer->businessUnit->name ?? '-' }}</td>
                        <td class="py-2 px-4">{{ $customer->address ?? '-' }}</td>
                        <td class="py-2 px-4 text-center flex gap-1">
                            @can('update', $customer)
                                <a href="{{route('customers.edit', $customer->id)}}" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                            @endcan
                                <a href="{{ route('customers.show', $customer->id) }}" title="Ver detalle" class="text-xblack hover:text-xgray">
                                    <span class="material-symbols-outlined">visibility</span>
                                </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-4 text-center text-gray-400">
                            No se encontraron resultados.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-8 flex justify-between items-center text-sm text-gray-500">
            <div class="text-xblack">Mostrando {{ $customers->count() }} de {{ $customers->total() }} resultados</div>
            <div>
                <x-pagination :paginator="$customers" />
            </div>
        </div>
    </div>
</div>
