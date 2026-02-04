<div class="p-6 space-y-6"
     x-data="{
        q: '',
        matches(text){ return !this.q || (text || '').toLowerCase().includes(this.q.toLowerCase()); }
     }">

    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('director.dashboard') }}"
           class="inline-flex items-center gap-2 font-medium text-gray-600 hover:text-gray-900">
            <span class="text-lg">←</span> Volver a Complejos
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div class="flex items-center gap-4 min-w-0">
                @if($complex->logo)
                    <img src="{{ asset('storage/' . $complex->logo) }}"
                         alt="{{ $complex->name }}"
                         class="h-16 w-16 md:h-20 md:w-20 object-contain rounded-xl bg-gray-50 border border-gray-100">
                @else
                    <div class="h-16 w-16 md:h-20 md:w-20 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center">
                        <span class="text-gray-400 font-bold text-xl">
                            {{ strtoupper(substr($complex->name, 0, 1)) }}
                        </span>
                    </div>
                @endif

                <div class="min-w-0">
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 truncate">
                        {{ $complex->name }}
                    </h1>
                    <p class="text-sm text-gray-600 truncate">
                        {{ $complex->address }}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                            Unidades: {{ $complex->businessUnits->count() }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-100">
                            Concesiones: {{ $complex->concessions->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-96">
                <label class="block text-xs font-semibold text-gray-600 mb-2">
                    Buscar dentro del complejo
                </label>
                <div class="relative">
                    <input type="text"
                           x-model.debounce.150ms="q"
                           placeholder="Ej: Snack, Taquilla, Estacionamiento..."
                           class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    <button type="button"
                            x-show="q.length"
                            @click="q=''"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Filtra por nombre o tipo.
                </p>
            </div>

        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-extrabold text-gray-900">
                    Unidades de Negocio
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse($complex->businessUnits as $unit)
                    <a href="{{ route('director.kpis.unit', ['complexId' => $complex->id, 'unitId' => $unit->id]) }}"
                       x-show="matches('{{ addslashes($unit->name) }} {{ addslashes($unit->businessType->name ?? '') }}')"
                       class="group bg-white rounded-2xl border border-gray-100 p-6 hover:border-blue-300 hover:shadow-md transition">

                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center">
                                <span class="text-blue-600 text-xl font-extrabold">
                                    {{ strtoupper(substr($unit->name, 0, 1)) }}
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="font-extrabold text-gray-900 truncate">
                                    {{ $unit->name }}
                                </h3>
                                <p class="text-sm text-gray-600 truncate">
                                    {{ $unit->businessType->name ?? 'Sin tipo' }}
                                </p>

                                <div class="mt-4 flex justify-between items-center">
                                    <span class="text-xs font-semibold text-gray-500">
                                        Ver KPIs
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center p-10 bg-gray-50 rounded-xl">
                        <p class="font-semibold text-gray-700">
                            No hay unidades de negocio activas
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="border-t border-dashed border-gray-200 my-10"></div>

        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">
                    Concesiones
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse($complex->concessions as $concession)
                    <a href="{{ route('director.kpis.concession', ['complexId' => $complex->id, 'concessionId' => $concession->id]) }}"
                       x-show="matches('{{ addslashes($concession->name) }} {{ addslashes($concession->concessionType->name ?? '') }}')"
                       class="group bg-white rounded-2xl border border-gray-100 p-6 hover:border-green-300 hover:shadow-md transition">

                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-xl bg-green-50 border border-green-100 flex items-center justify-center">
                                <span class="text-green-600 text-xl font-extrabold">
                                    {{ strtoupper(substr($concession->name, 0, 1)) }}
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="font-extrabold text-gray-900 truncate">
                                    {{ $concession->name }}
                                </h3>
                                <p class="text-sm text-gray-600 truncate">
                                    {{ $concession->concessionType->name ?? 'Sin tipo' }}
                                </p>

                                <div class="mt-4 flex justify-between items-center">
                                    <span class="text-xs font-semibold text-gray-500">
                                        Ver KPIs
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center p-10 bg-gray-50 rounded-xl">
                        <p class="font-semibold text-gray-700">
                            No hay concesiones registradas
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
