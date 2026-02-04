<nav class="flex-1 px-4 py-2 space-y-1 text-gray-800 font-medium overflow-y-auto custom-scroll">
    <a href="{{ route('dashboard') }}" wire:navigate
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">home</span>
        <span>INICIO</span>
    </a>

    <a wire:navigate href="{{ route('complexes.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">stadium</span>
        <span>COMPLEJOS</span>
    </a>

    <a wire:navigate href="{{ route('business-unit.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">domain</span>
        <span>U. NEGOCIOS</span>
    </a>

    <a wire:navigate href="{{ route('concessions.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">handshake</span>
        <span>CONCESIONES</span>
    </a>

    <a wire:navigate href="{{route('services.index')}}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">shopping_cart</span>
        <span>SERVICIOS</span>
    </a>

    <a wire:navigate href="{{route('products.index')}}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">shopping_bag</span>
        <span>PRODUCTOS</span>
    </a>

    <a wire:navigate href="{{ route('users.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">people</span>
        <span>USUARIOS</span>
    </a>

    <a wire:navigate href="{{ route('customers.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">people</span>
        <span>CLIENTES</span>
    </a>

    <a wire:navigate href="{{ route('playing-fields.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">groups</span>
        <span>CANCHAS</span>
    </a>

    <a wire:navigate href="{{ route('field-rentals.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">settings</span>
        <span>R. CANCHAS</span>
    </a>

    <a wire:navigate href="{{ route('system-configurations.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">groups</span>
        <span>C. SISTEMA</span>
    </a>

    <a wire:navigate href="{{ route('tournaments.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">sports_soccer</span>
        <span>TORNEOS</span>
    </a>

    <a wire:navigate href="{{ route('team-match-referee-fees.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">sports</span>
        <span>ARBITRAJES</span>
    </a>

    <a wire:navigate href="{{ route('team-fines.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">request_quote</span>
        <span>MULTAS</span>
    </a>

    <a wire:navigate href="{{ route('calendars.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2"> calendar_month</span>
        <span>CALENDARIO</span>
    </a>

    <a wire:navigate href="{{ route('notification-campaigns.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2"> notification_multiple</span>
        <span>NOTI CAMPAÑA</span>
    </a>

    <a wire:navigate href="{{ route('notification-templates.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2"> notifications_active</span>
        <span>NOTI EVENTO</span>
    </a>

    <a wire:navigate href="{{ route('roles.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2"> shield</span>
        <span>ROLES</span>
    </a>

    <a wire:navigate href="{{ route('tournament-registrations.index') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition">
        <span class="material-symbols-outlined mr-2">group_add</span>
        <span>I. EQUIPO T</span>
    </a>

    <div x-data="{ open: false }">
        <button @click="open = !open"
                class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-black hover:text-white transition"
                :class="{ 'bg-black text-white': open }">
            <div class="flex items-center">
                <span class="material-symbols-outlined mr-2">format_list_bulleted</span>
                <span>CATEGORÍAS</span>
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
             class="ml-6 mt-1">

            <a wire:navigate href="{{ route('service-categories.index') }}"
               class="flex items-center px-6 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                <span>SERVICIOS</span>
            </a>

            <a wire:navigate  href="{{ route('product-categories.index') }}"
               class="flex items-center px-6 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                <span>PRODUCTOS</span>
            </a>

            <a wire:navigate  href="{{ route('sports-categories.index') }}"
               class="flex items-center px-6 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                <span>DEPORTIVAS</span>
            </a>
        </div>

        <div x-data="{ open: false }">
            <!-- Botón principal del submenú -->
            <button @click="open = !open"
                    class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-black hover:text-white transition"
                    :class="{ 'bg-black text-white': open }">
                <div class="flex items-center">
                    <span class="material-symbols-outlined mr-2">receipt_long</span>
                    <span>TICKET</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200" :class="{ 'rotate-180': open }">
                            expand_more
                        </span>
            </button>

            <!-- Items del submenú -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('ticket-qr.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>QR</span>
                </a>
                <a wire:navigate href="{{ route('ticket-message.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>MENSAJE</span>
                </a>
                <a wire:navigate
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>POL&Iacute;TICAS</span>
                </a>
            </div>
        </div>

        <div x-data="{ open: false }">
            <!-- Botón principal del submenú -->
            <button @click="open = !open"
                    class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-black hover:text-white transition"
                    :class="{ 'bg-black text-white': open }">
                <div class="flex items-center">
                    <span class="material-symbols-outlined mr-2">sports_and_outdoors</span>
                    <span>FUT 7</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200"
                      :class="{ 'rotate-180': open }">
                            expand_more
                        </span>
            </button>

            <!-- Items del submenú -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('players-credentials.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>CREDENCIALES</span>
                </a>
                <a wire:navigate href="{{ route('teams.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>EQUIPOS</span>
                </a>
            </div>
        </div>

        <div x-data="{ open: false }">
            <!-- Botón principal del submenú -->
            <button @click="open = !open"
                    class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-black hover:text-white transition"
                    :class="{ 'bg-black text-white': open }">
                <div class="flex items-center">
                    <span class="material-symbols-outlined mr-2">school</span>
                    <span>CIX</span>
                </div>
                <span class="material-symbols-outlined text-xl transition-transform duration-200" :class="{ 'rotate-180': open }">
                            expand_more
                        </span>
            </button>

            <!-- Items del submenú -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="ml-6 mt-1 pl-2">

                <a wire:navigate href="{{ route('kids.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>NIÑOS</span>
                </a>
                <a wire:navigate href="{{ route('groups.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>GRUPOS</span>
                </a>
                <a wire:navigate href="{{ route('students-generate-records.generate-records') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>G REGISTROS</span>
                </a>
                <a wire:navigate href="{{ route('students-reinscriptions.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>REINSCRIPCIONES</span>
                </a>
                <a wire:navigate href="{{route('students-monthlies.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>MENSUALIDADES</span>
                </a>
                <a wire:navigate href="{{ route('students-credentials.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>CREDENCIALES</span>
                </a>

                <a wire:navigate href="{{ route('trainings.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>ENTRENAMIENTOS</span>
                </a>

                <a wire:navigate href="{{ route('students-inscriptions.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg hover:bg-black hover:text-white transition text-sm">
                    <span>INSCRIPCIONES</span>
                </a>
            </div>
        </div>

    </div>
</nav>
