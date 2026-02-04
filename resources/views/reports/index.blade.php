<x-app-layout>
    <div class="py-12">
        <div class="sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h1 class="text-3xl font-bold mb-8">Reportes</h1>
                    {{-- Reporte de Ventas de Servicios --}}
                    @can('reports.service-sales')
                        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h2 class="text-xl font-semibold mb-2">Ventas de Servicios</h2>
                                <p class="text-gray-600 text-sm">
                                    Reporte completo de ventas por unidad de negocio con resumen y detalle
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('reports.service-sales.export') }}" method="POST" class="space-y-4">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                {{-- Unidad de Negocio --}}
                                <div>
                                    <label for="business_unit_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Unidad de Negocio
                                    </label>
                                    <select name="business_unit_id" id="business_unit_id"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="all">Todas las Unidades</option>
                                        @foreach($allBusinessUnits as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Fecha Inicio --}}
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Inicio
                                    </label>
                                    <input type="date" name="start_date" id="start_date"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                {{-- Fecha Fin --}}
                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Fin
                                    </label>
                                    <input type="date" name="end_date" id="end_date"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t">
                                <div class="text-sm text-gray-600">
                                    <strong>Incluye:</strong> Resumen por unidad, Detalle de ventas, Detalle por servicio
                                </div>
                                <button type="submit"
                                        class="flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                                    <span class="material-symbols-outlined">download</span>
                                    Descargar Excel
                                </button>
                            </div>
                        </form>
                    </div>
                    @endcan

                    @can('reports.students-payments')
                    {{-- Reporte de Pagos de Alumnos --}}
                        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h2 class="text-xl font-semibold mb-2">Pagos de Alumnos y Equipos</h2>
                                <p class="text-gray-600 text-sm">
                                    Inscripciones, mensualidades, reinscripciones, torneos y multas
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('reports.students-payments.export') }}" method="POST" class="space-y-4">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                {{-- Unidad de Negocio --}}
                                <div>
                                    <label for="business_unit_id_students" class="block text-sm font-medium text-gray-700 mb-2">
                                        Unidad de Negocio
                                    </label>
                                    <select name="business_unit_id" id="business_unit_id_students"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="all">Todas las Unidades</option>
                                        @foreach($schoolBusinessUnits as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Fecha Inicio --}}
                                <div>
                                    <label for="start_date_students" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Inicio
                                    </label>
                                    <input type="date" name="start_date" id="start_date_students"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>

                                {{-- Fecha Fin --}}
                                <div>
                                    <label for="end_date_students" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Fin
                                    </label>
                                    <input type="date" name="end_date" id="end_date_students"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t">
                                <div class="text-sm text-gray-600">
                                    <strong>Incluye:</strong> Inscripciones, Mensualidades, Reinscripciones, Torneos, Multas
                                </div>
                                <button type="submit"
                                        class="flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                                    <span class="material-symbols-outlined">download</span>
                                    Descargar Excel
                                </button>
                            </div>
                        </form>
                    </div>
                    @endcan

                    @can('reports.organizer-tournament-payments')
                    {{-- Reporte Organizadora Torneos --}}
                        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h2 class="text-xl font-semibold mb-2">Organizadora de Torneos</h2>
                                <p class="text-gray-600 text-sm">
                                    Inscripciones, arbitrajes, multas, rentas de cancha
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('reports.organizer-tournament.export') }}" method="POST" class="space-y-4">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                {{-- Unidad de Negocio --}}
                                <div>
                                    <label for="business_unit_id_org" class="block text-sm font-medium text-gray-700 mb-2">
                                        Unidad de Negocio
                                    </label>
                                    <select name="business_unit_id" id="business_unit_id_org"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="all">Todas las Unidades</option>
                                        @foreach($organizerTournamentsBusinessUnits as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Torneo --}}
                                <div>
                                    <label for="tournament_id_org" class="block text-sm font-medium text-gray-700 mb-2">
                                        Torneo
                                    </label>
                                    <select name="tournament_id" id="tournament_id_org"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="all">Todos</option>
                                        @foreach($tournaments as $t)
                                            <option value="{{ $t->id }}" data-unit="{{ $t->business_unit_id }}">
                                                {{ $t->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Día --}}
                                <div>
                                    <label for="weekday_org" class="block text-sm font-medium text-gray-700 mb-2">
                                        Día
                                    </label>
                                    <select name="weekday" id="weekday_org"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="">Todos</option>
                                        <option value="1">Lunes</option>
                                        <option value="2">Martes</option>
                                        <option value="3">Miércoles</option>
                                        <option value="4">Jueves</option>
                                        <option value="5">Viernes</option>
                                        <option value="6">Sábado</option>
                                        <option value="7">Domingo</option>
                                    </select>
                                </div>

                                {{-- Fecha Inicio --}}
                                <div>
                                    <label for="start_date_org" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Inicio
                                    </label>
                                    <input type="date" name="start_date" id="start_date_org"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>

                                {{-- Fecha Fin --}}
                                <div>
                                    <label for="end_date_org" class="block text-sm font-medium text-gray-700 mb-2">
                                        Fecha Fin
                                    </label>
                                    <input type="date" name="end_date" id="end_date_org"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t">
                                <div class="text-sm text-gray-600">
                                    <strong>Incluye:</strong> Inscripción, Arbitraje, Multa, Torneo, Credencial, C. Horario, Estacionamiento, Renta Cancha
                                </div>

                                <button type="submit"
                                        class="flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                                    <span class="material-symbols-outlined">download</span>
                                    Descargar Excel
                                </button>
                            </div>
                        </form>
                    </div>
                    @endcan

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const businessUnitSelect = document.getElementById('business_unit_id_org');
                            const tournamentSelect = document.getElementById('tournament_id_org');

                            const allTournaments = Array.from(tournamentSelect.options).slice(1);

                            businessUnitSelect.addEventListener('change', function() {
                                const selectedUnit = this.value;

                                tournamentSelect.innerHTML = '<option value="all">Todos</option>';

                                if (selectedUnit === 'all') {
                                    allTournaments.forEach(option => {
                                        tournamentSelect.appendChild(option.cloneNode(true));
                                    });
                                } else {
                                    allTournaments.forEach(option => {
                                        if (option.dataset.unit === selectedUnit) {
                                            tournamentSelect.appendChild(option.cloneNode(true));
                                        }
                                    });
                                }
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
