<div>
    <div class="flex flex-col m-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">DETALLE DEL CLIENTE</h1>
                <p class="text-xgray-light">Información completa del cliente</p>
            </div>
            <a href="{{ route('customers.index') }}"
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                Volver
            </a>
        </div>
    </div>

    <!-- Información del Cliente -->
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <h2 class="text-lg font-bold mb-4 border-b pb-2">Información General</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-600">Nombre Completo</p>
                <p class="font-semibold text-gray-900">{{ $customer->full_name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Email</p>
                <p class="font-semibold text-gray-900">{{ $customer->email ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Teléfono</p>
                <p class="font-semibold text-gray-900">{{ $customer->phone ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Dirección</p>
                <p class="font-semibold text-gray-900">{{ $customer->address ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Unidad de Negocio</p>
                <p class="font-semibold text-gray-900">{{ $customer->businessUnit->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Fecha de Registro</p>
                <p class="font-semibold text-gray-900">{{ $customer->created_at->format('d/m/Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Registrado por</p>
                <p class="font-semibold text-gray-900">{{ $customer->creator->name ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white shadow rounded-lg m-8">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button
                    wire:click="setTab('kids')"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'kids' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Hijos Inscritos ({{ count($kids) }})
                </button>
                <button
                    wire:click="setTab('tournaments')"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'tournaments' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Torneos Organizados ({{ count($organizedTournaments) }})
                </button>
            </nav>
        </div>

        <div class="p-6">
            @if($activeTab === 'kids')
                <!-- Lista de Hijos -->
                @if(count($kids) > 0)
                    <div class="space-y-4">
                        @foreach($kids as $kid)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-bold text-lg text-gray-900">{{ $kid->full_name }}</h3>
                                        <div class="flex gap-4 mt-1 text-sm text-gray-600">
                                            @if($kid->groupRelation)
                                                <span>Grupo: {{ $kid->groupRelation->name }}</span>
                                            @endif
                                            @if($kid->businessUnit)
                                                <span>• {{ $kid->businessUnit->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $kid->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $kid->is_active ? 'ACTIVO' : 'INACTIVO' }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4 pt-4 border-t border-gray-100">
                                    <!-- Inscripción -->
                                    <div class="bg-blue-50 rounded p-3">
                                        <p class="text-xs text-blue-600 font-medium mb-1">Inscripción</p>
                                        @if($kid->studentInscription)
                                            <p class="text-sm font-semibold text-blue-900">
                                                ${{ number_format($kid->studentInscription->amount, 2) }}
                                            </p>
                                            <p class="text-xs text-blue-700">
                                                {{ $kid->studentInscription->enrolled_at->format('d/m/Y') }}
                                            </p>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                {{ $kid->studentInscription->status === 'PAGADO' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                                {{ $kid->studentInscription->status }}
                                            </span>
                                        @else
                                            <p class="text-xs text-blue-700">Sin inscripción</p>
                                        @endif
                                    </div>

                                    <!-- Reinscripciones -->
                                    <div class="bg-purple-50 rounded p-3">
                                        <p class="text-xs text-purple-600 font-medium mb-1">Reinscripciones</p>
                                        @if($kid->reinscriptions->count() > 0)
                                            @foreach($kid->reinscriptions as $reinscription)
                                                <div class="text-xs text-purple-900 mb-1">
                                                    <span class="font-semibold">{{ $reinscription->year }}:</span>
                                                    ${{ number_format($reinscription->amount, 2) }}
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                        {{ $reinscription->status === 'PAGADO' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                                        {{ $reinscription->status }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-xs text-purple-700">Sin reinscripciones</p>
                                        @endif
                                    </div>

                                    <!-- Mensualidades -->
                                    <div class="bg-green-50 rounded p-3">
                                        <p class="text-xs text-green-600 font-medium mb-1">Mensualidades Recientes</p>
                                        @if($kid->monthlies->count() > 0)
                                            @foreach($kid->monthlies as $monthly)
                                                <div class="text-xs text-green-900 mb-1">
                                                    <span class="font-semibold">{{ \Carbon\Carbon::parse($monthly->period)->format('m/Y') }}:</span>
                                                    ${{ number_format($monthly->amount, 2) }}
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                        {{ $monthly->status === 'PAGADO' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                                        {{ $monthly->status }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-xs text-green-700">Sin mensualidades</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined text-4xl">person_off</span>
                        <p class="mt-2">No tiene hijos inscritos</p>
                    </div>
                @endif
            @endif

            @if($activeTab === 'tournaments')
                <!-- Lista de Torneos Organizados -->
                @if(count($organizedTournaments) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left">
                            <thead class="border-b border-gray-300">
                            <tr>
                                <th class="py-2 px-4">Nombre</th>
                                <th class="py-2 px-4">Categoría</th>
                                <th class="py-2 px-4">Fechas</th>
                                <th class="py-2 px-4">Estado</th>
                                <th class="py-2 px-4">Pago</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($organizedTournaments as $tournament)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-2 px-4 font-semibold text-black">{{ $tournament->name }}</td>
                                    <td class="py-2 px-4">{{ $tournament->category->name ?? '-' }}</td>
                                    <td class="py-2 px-4">
                                        @if($tournament->start_date)
                                            <div class="text-xs">
                                                <div>{{ $tournament->start_date->format('d/m/Y') }}</div>
                                                @if($tournament->end_date)
                                                    <div class="text-gray-500">{{ $tournament->end_date->format('d/m/Y') }}</div>
                                                @endif
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-2 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $tournament->status === 'PENDIENTE' ? 'bg-gray-100 text-gray-800' : '' }}
                                            {{ $tournament->status === 'ACTIVO' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $tournament->status === 'FINALIZADO' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $tournament->status === 'CANCELADO' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ $tournament->status }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4">
                                        @if($tournament->service_sale_id)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                PAGADO
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                NO PAGADO
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined text-4xl">trophy</span>
                        <p class="mt-2">No ha organizado torneos</p>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
