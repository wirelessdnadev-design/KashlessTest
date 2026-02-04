<header class="w-full border-b border-gray-200 bg-white flex items-center justify-between px-4 py-3">
    <button class="lg:hidden text-gray-700 focus:outline-none">
        <i class="fa-solid fa-bars text-xl"></i>
    </button>
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 lg:ms-0" wire:navigate>
    </a>
    <div class="flex items-center gap-4">
        <a href="#" class="hidden lg:inline-block text-gray-600 hover:text-black">
            <i class="fa-solid fa-magnifying-glass"></i>
        </a>
        <a href="https://github.com/laravel/livewire-starter-kit" target="_blank"
           class="hidden lg:inline-block text-gray-600 hover:text-black">
            <i class="fa-solid fa-folder-open"></i>
        </a>
        <a href="https://laravel.com/docs/starter-kits#livewire" target="_blank"
           class="hidden lg:inline-block text-gray-600 hover:text-black">
            <i class="fa-solid fa-book-open"></i>
        </a>
        <div class="relative">
            <button id="userMenuButton" class="flex items-center gap-2 focus:outline-none">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 text-gray-800  font-semibold">
                    {{ auth()->user()->initials() }}
                </div>
            </button>
            <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-2">
                <div class="px-3 py-2 border-b border-gray-100 ">
                    <p class="text-sm font-semibold text-gray-800 ">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('settings.profile') }}" wire:navigate
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 ">
                    <i class="fa-solid fa-gear mr-2"></i> Configuración
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 ">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
<script>
    document.getElementById('userMenuButton')?.addEventListener('click', () => {
        document.getElementById('userMenu').classList.toggle('hidden');
    });
</script>
