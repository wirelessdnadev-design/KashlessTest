<style>
    nav::-webkit-scrollbar {
        display: none;
    }
</style>

<nav class="flex-1 px-4 py-2 space-y-1 text-gray-800 font-medium overflow-y-auto">
    <div class="mb-2" >
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">CIX</p>

        <div x-data="{ open: false }">
            <button @click="open = !open"
                    class="text-black flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-gray-300 transition gap-3"
                    :class="{ 'bg-gray-300': open }">

                <div class="flex items-center min-w-0">
                    <img src="{{ asset('icons/cix/cix.png') }}" alt="Cix" class="w-5 h-5 mr-2 shrink-0">
                    <span class="truncate">Cix</span>
                </div>

                <span class="material-symbols-outlined text-xl transition-transform duration-200 shrink-0"
                      :class="{ 'rotate-180': open }">
                    expand_more
                </span>
            </button>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('kids.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/ninos.png') }}" alt="Niños" class="w-4 h-4 mr-2">
                    <span>Niños</span>
                </a>

                <a wire:navigate href="{{ route('students-inscriptions.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/inscripcion.png') }}" alt="Inscripciones" class="w-4 h-4 mr-2">
                    <span>Inscripciones</span>
                </a>

                <a wire:navigate href="{{ route('students-reinscriptions.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/reinscripcion.png') }}" alt="Reinscripción" class="w-4 h-4 mr-2">
                    <span>Reinscripción</span>
                </a>

                <a wire:navigate href="{{ route('students-monthlies.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/mensualidades.png') }}" alt="Mensualidades" class="w-4 h-4 mr-2">
                    <span>Mensualidades</span>
                </a>

                <a wire:navigate href="{{ route('students-credentials.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/credenciales.png') }}" alt="Credenciales" class="w-4 h-4 mr-2">
                    <span>Credenciales</span>
                </a>

                <a wire:navigate href="{{ route('groups.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/grupos.png') }}" alt="Grupos" class="w-4 h-4 mr-2">
                    <span>Grupos</span>
                </a>

                <a wire:navigate href="{{ route('trainings.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/entrenamientos.png') }}" alt="Entrenamientos" class="w-4 h-4 mr-2">
                    <span>Entrenamientos</span>
                </a>

                <a wire:navigate href="{{ route('students-generate-records.generate-records') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/cix/generacion-registros.png') }}" alt="Generación registros" class="w-4 h-4 mr-2">
                    <span>Gene registros</span>
                </a>
            </div>
        </div>
    </div>

    <div class="mb-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">TORNEOS</p>

        <div x-data="{ open: false }">
            <button @click="open = !open"
                    class="text-black flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-gray-300 transition"
                    :class="{ 'bg-gray-300': open }">
                <div class="flex items-center">
                    <img src="{{ asset('icons/torneos/torneo-principal.png') }}" alt="Torneos" class="w-5 h-5 mr-2">
                    <span>Torneos</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200"
                      :class="{ 'rotate-180': open }">
                    expand_more
                </span>
            </button>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('tournaments.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/torneos/torneo-secundario.png') }}" alt="Torneos" class="w-4 h-4 mr-2">
                    <span>Torneos</span>
                </a>

                <a wire:navigate href="{{ route('team-match-referee-fees.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/torneos/arbitraje.png') }}" alt="Arbitraje" class="w-4 h-4 mr-2">
                    <span>Arbitraje</span>
                </a>

                <a wire:navigate href="{{ route('team-fines.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/torneos/multa.png') }}" alt="Multas" class="w-4 h-4 mr-2">
                    <span>Multas</span>
                </a>

                <a wire:navigate href="{{ route('tournament-registrations.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/torneos/inscripcion-equipo.png') }}" alt="Incripciones" class="w-4 h-4 mr-2">
                    <span>Incripciones</span>
                </a>

                <a wire:navigate href="{{ route('players-credentials.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/torneos/credenciales.png') }}" alt="Credenciales" class="w-4 h-4 mr-2">
                    <span>Credenciales</span>
                </a>

            </div>
        </div>
    </div>

    <div class="mb-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">TICKETS</p>

        <div x-data="{ open: false }">
            <button @click="open = !open"
                    class="text-black flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-gray-300 transition"
                    :class="{ 'bg-gray-300': open }">
                <div class="flex items-center">
                    <img src="{{ asset('icons/tickets/ticket.png') }}" alt="Tickets" class="w-5 h-5 mr-2">
                    <span>Tickets</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200"
                      :class="{ 'rotate-180': open }">
                    expand_more
                </span>
            </button>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('ticket-qr.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/tickets/qr.png') }}" alt="QR" class="w-4 h-4 mr-2">
                    <span>QR</span>
                </a>

                <a wire:navigate href="{{ route('ticket-message.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/tickets/mensajes.png') }}" alt="Mensajes" class="w-4 h-4 mr-2">
                    <span>Mensajes</span>
                </a>

                <a wire:navigate href="#"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/tickets/politicas.png') }}" alt="Políticas" class="w-4 h-4 mr-2">
                    <span>Políticas</span>
                </a>
            </div>
        </div>
    </div>

        <div class="mb-2">
            <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">NOTIFICACIONES</p>

            <div x-data="{ open: false }">
                <button @click="open = !open"
                        class="text-black flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-gray-300 transition"
                        :class="{ 'bg-gray-300 ': open }">
                    <div class="flex items-center">
                        <img src="{{ asset('icons/notificaciones/notificacion.png') }}" alt="Notificaciones" class="w-5 h-5 mr-2">
                        <span>Notificaciones</span>
                    </div>
                    <span class="material-symbols-outlined text-xl transition-transform duration-200"
                          :class="{ 'rotate-180': open }">
                        expand_more
                    </span>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="ml-6 mt-1 pl-2">

                    <a wire:navigate href="{{ route('notification-campaigns.index') }}"
                       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                        <img src="{{ asset('icons/notificaciones/campana.png') }}" alt="Campaña" class="w-4 h-4 mr-2">
                        <span>Campaña</span>
                    </a>

                    <a wire:navigate href="{{ route('notification-templates.index') }}"
                       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                        <img src="{{ asset('icons/notificaciones/evento.png') }}" alt="Evento" class="w-4 h-4 mr-2">
                        <span>Evento</span>
                    </a>
                </div>
            </div>
        </div>

    <div class="mb-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">CATEGORIAS</p>

        <div x-data="{ open: false }">
            <button @click="open = !open"
                    class="text-black flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-gray-300 transition"
                    :class="{ 'bg-gray-300 ': open }">
                <div class="flex items-center">
                    <img src="{{ asset('icons/categorias/principal.png') }}" alt="Categorias" class="w-5 h-5 mr-2">
                    <span>Categorias</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200"
                      :class="{ 'rotate-180': open }">
                        expand_more
                    </span>
            </button>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('sports-categories.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/categorias/deportivas.png') }}" alt="Deportivas" class="w-4 h-4 mr-2">
                    <span>Deportivas</span>
                </a>

                <a wire:navigate href="{{ route('service-categories.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                    <img src="{{ asset('icons/categorias/servicios.png') }}" alt="Servicios" class="w-4 h-4 mr-2">
                    <span>Servicios</span>
                </a>
            </div>
        </div>
    </div>

    <a wire:navigate href="{{ route('business-unit.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/estadio.png') }}" alt="Complejo" class="w-5 h-5 mr-2">
        <span>Complejo</span>
    </a>

    <a wire:navigate href="{{ route('business-unit.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/unidad-de-negocio.png') }}" alt="Unidades de negocio" class="w-5 h-5 mr-2">
        <span>U. Negocio</span>
    </a>

    <a wire:navigate href="{{ route('calendars.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/calendario.png') }}" alt="Calendario" class="w-5 h-5 mr-2">
        <span>Calendario</span>
    </a>

    <a wire:navigate href="{{ route('reports.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/reportes.png') }}" alt="Reportes" class="w-5 h-5 mr-2">
        <span>Reportes</span>
    </a>

    <a wire:navigate href="{{ route('users.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/usuarios.png') }}" alt="Usuarios" class="w-5 h-5 mr-2">
        <span>Usuarios</span>
    </a>

    <a wire:navigate href="{{ route('services.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/servicios.png') }}" alt="Servicios" class="w-5 h-5 mr-2">
        <span>Servicios</span>
    </a>

    <a wire:navigate href="{{ route('playing-fields.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/canchas.png') }}" alt="Canchas" class="w-5 h-5 mr-2">
        <span>Canchas</span>
    </a>

    <a wire:navigate href="{{ route('field-rentals.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/renta-canchas.png') }}" alt="Renta canchas" class="w-5 h-5 mr-2">
        <span>Renta de canchas</span>
    </a>

    <a wire:navigate href="{{ route('customers.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/clientes.png') }}" alt="Clientes" class="w-5 h-5 mr-2">
        <span>Clientes</span>
    </a>

</nav>

