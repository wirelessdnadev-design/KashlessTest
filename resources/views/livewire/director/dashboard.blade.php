<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600 mt-2">Selecciona un complejo para ver sus KPIs y métricas</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($complexes as $complex)
            <a href="{{ route('director.complex-detail', $complex->id) }}"
               class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all cursor-pointer border-2 border-gray-200 hover:border-blue-500 hover:scale-105 duration-200 block">

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        {{ $complex->name }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-4">
                        {{ $complex->address ?? 'Sin dirección' }}
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-3 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">
                                {{ $complex->business_units_count ?? 0 }}
                            </p>
                            <p class="text-xs text-gray-600">Unidades de Negocio</p>
                        </div>

                        <div class="text-center p-3 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">
                                {{ $complex->concessions_count ?? 0 }}
                            </p>
                            <p class="text-xs text-gray-600">Concesiones</p>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-12">
                <img src="{{ asset('icons/no-data.png') }}" alt="Sin datos" class="w-32 h-32 mx-auto mb-4 opacity-50">
                <p class="text-gray-500 text-lg">No hay complejos activos</p>
            </div>
        @endforelse
    </div>
</div>
