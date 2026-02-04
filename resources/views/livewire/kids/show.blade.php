<div>
    <div class="flex flex-col m-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">DETALLE DEL ALUMNO</h1>
                <p class="text-xgray-light">Información completa del alumno</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('kids.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Información General -->
    <div class="bg-white shadow rounded-lg p-6 m-8">
        <div class="flex justify-between items-start mb-4">
            <h2 class="text-lg font-bold border-b pb-2 flex-1">Información General</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                {{ $kid->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $kid->is_active ? 'ACTIVO' : 'INACTIVO' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-600">Nombre Completo</p>
                <p class="font-semibold text-gray-900">{{ $kid->full_name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Tipo</p>
                <p class="font-semibold text-gray-900">{{ $kid->type }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Tutor/Responsable</p>
                <p class="font-semibold text-gray-900">{{ $kid->customer->full_name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Fecha de Nacimiento</p>
                <p class="font-semibold text-gray-900">{{ $kid->birth_date?->format('d/m/Y') ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Edad</p>
                <p class="font-semibold text-gray-900">{{ $kid->age }} años</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Género</p>
                <p class="font-semibold text-gray-900">{{ $kid->gender }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Lugar de Nacimiento</p>
                <p class="font-semibold text-gray-900">{{ $kid->birth_place ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Relación con Tutor</p>
                <p class="font-semibold text-gray-900">{{ $kid->relationship ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Teléfono de Emergencia</p>
                <p class="font-semibold text-gray-900">{{ $kid->emergency_phone ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Unidad de Negocio</p>
                <p class="font-semibold text-gray-900">{{ $kid->businessUnit->name ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Grupo de Entrenamiento -->
    @if($kid->groupRelation)
        <div class="bg-white shadow rounded-lg p-6 m-8">
            <h2 class="text-lg font-bold mb-4 border-b pb-2">Grupo de Entrenamiento</h2>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-blue-600">Nombre del Grupo</p>
                        <p class="font-semibold text-blue-900 text-lg">{{ $kid->groupRelation->name }}</p>
                    </div>

                    @if($kid->groupRelation->category)
                        <div>
                            <p class="text-sm text-blue-600">Categoría</p>
                            <p class="font-semibold text-blue-900">{{ $kid->groupRelation->category->name }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-sm text-blue-600">Estado del Grupo</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $kid->groupRelation->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $kid->groupRelation->is_active ? 'ACTIVO' : 'INACTIVO' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white shadow rounded-lg p-6 m-8">
            <h2 class="text-lg font-bold mb-4 border-b pb-2">Grupo de Entrenamiento</h2>
            <div class="text-center py-8 text-gray-400">
                <span class="material-symbols-outlined text-4xl">group_off</span>
                <p class="mt-2">No tiene grupo de entrenamiento asignado</p>
            </div>
        </div>
    @endif

    <!-- Tabs -->
    <div class="bg-white shadow rounded-lg m-8">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button
                    wire:click="setTab('inscriptions')"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'inscriptions' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Inscripciones ({{ $kid->reinscriptions->count() + ($kid->studentInscription ? 1 : 0) }})
                </button>
                <button
                    wire:click="setTab('monthlies')"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'monthlies' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Mensualidades ({{ $kid->monthlies->count() }})
                </button>
                <button
                    wire:click="setTab('credentials')"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'credentials' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Credenciales ({{ $kid->credentials->count() }})
                </button>
            </nav>
        </div>

        <div class="p-6">
            @if($activeTab === 'inscriptions')
                <!-- Historial de Inscripciones -->
                <div class="space-y-4">
                    <!-- Inscripción Inicial -->
                    @if($kid->studentInscription)
                        <div class="border border-blue-200 bg-blue-50 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-blue-900">Inscripción Inicial</h3>
                                    <p class="text-sm text-blue-700 mt-1">
                                        Fecha: {{ $kid->studentInscription->enrolled_at->format('d/m/Y') }}
                                    </p>
                                    <p class="text-lg font-semibold text-blue-900 mt-2">
                                        ${{ number_format($kid->studentInscription->amount, 2) }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $kid->studentInscription->status === 'PAGADO' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ $kid->studentInscription->status }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <!-- Reinscripciones -->
                    @if($kid->reinscriptions->count() > 0)
                        <h3 class="font-semibold text-gray-700 mt-4">Reinscripciones</h3>
                        @foreach($kid->reinscriptions as $reinscription)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-gray-900">Año {{ $reinscription->year }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Vencimiento: {{ $reinscription->expires_at->format('d/m/Y') }}
                                        </p>
                                        @if($reinscription->paid_at)
                                            <p class="text-sm text-gray-600">
                                                Pagado: {{ $reinscription->paid_at->format('d/m/Y') }}
                                            </p>
                                        @endif
                                        <p class="text-lg font-semibold text-gray-900 mt-2">
                                            ${{ number_format($reinscription->amount, 2) }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $reinscription->status === 'PAGADO' ? 'bg-green-100 text-green-800' :
                                            ($reinscription->isExpired() ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800') }}">
                                            {{ $reinscription->status }}
                                        @if($reinscription->isExpired())
                                            (Vencida)
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if(!$kid->studentInscription && $kid->reinscriptions->count() === 0)
                        <div class="text-center py-8 text-gray-400">
                            <span class="material-symbols-outlined text-4xl">assignment</span>
                            <p class="mt-2">No tiene inscripciones registradas</p>
                        </div>
                    @endif
                </div>
            @endif

            @if($activeTab === 'monthlies')
                <!-- Historial de Mensualidades -->
                @if($kid->monthlies->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left">
                            <thead class="border-b border-gray-300">
                            <tr>
                                <th class="py-2 px-4">Período</th>
                                <th class="py-2 px-4">Grupo</th>
                                <th class="py-2 px-4">Monto</th>
                                <th class="py-2 px-4">Vencimiento</th>
                                <th class="py-2 px-4">Fecha Pago</th>
                                <th class="py-2 px-4">Estado</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($kid->monthlies as $monthly)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-2 px-4 font-semibold">
                                        {{ \Carbon\Carbon::parse($monthly->period)->format('m/Y') }}
                                    </td>
                                    <td class="py-2 px-4">{{ $monthly->group->name ?? '-' }}</td>
                                    <td class="py-2 px-4 font-semibold">
                                        ${{ number_format($monthly->amount, 2) }}
                                    </td>
                                    <td class="py-2 px-4">{{ $monthly->expires_at->format('d/m/Y') }}</td>
                                    <td class="py-2 px-4">{{ $monthly->paid_at?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="py-2 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $monthly->status === 'PAGADO' ? 'bg-green-100 text-green-800' :
                                               ($monthly->isExpiredAndPending() ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800') }}">
                                            {{ $monthly->status }}
                                            @if($monthly->isExpiredAndPending())
                                                (Vencida)
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined text-4xl">payments</span>
                        <p class="mt-2">No tiene mensualidades registradas</p>
                    </div>
                @endif
            @endif

                @if($activeTab === 'credentials')
                    <!-- Historial de Credenciales -->
                    @if($kid->credentials->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm text-left">
                                <thead class="border-b border-gray-300">
                                <tr>
                                    <th class="py-2 px-4">Año</th>
                                    <th class="py-2 px-4">Monto</th>
                                    <th class="py-2 px-4">Vencimiento</th>
                                    <th class="py-2 px-4">Fecha Pago</th>
                                    <th class="py-2 px-4">Estado</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($kid->credentials as $credential)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-2 px-4 font-semibold">
                                            {{ $credential->year }}
                                        </td>
                                        <td class="py-2 px-4 font-semibold">
                                            ${{ number_format($credential->amount, 2) }}
                                        </td>
                                        <td class="py-2 px-4">
                                            {{ $credential->expires_at?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="py-2 px-4">
                                            {{ $credential->paid_at?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="py-2 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $credential->status === 'PAGADO' ? 'bg-green-100 text-green-800' :
                                               ($credential->isExpired() ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800') }}">
                                            {{ $credential->status }}
                                            @if($credential->isExpired())
                                                (Vencida)
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <span class="material-symbols-outlined text-4xl">badge</span>
                            <p class="mt-2">No tiene credenciales registradas</p>
                        </div>
                    @endif
                @endif
        </div>
    </div>
</div>
