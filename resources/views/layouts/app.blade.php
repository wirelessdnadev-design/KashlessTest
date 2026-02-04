<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles
</head>

<body class="min-h-screen bg-white"
      x-data="{ sidebarOpen: false, userMenuOpen: false }"
      x-on:keydown.escape.window="sidebarOpen = false; userMenuOpen = false"
      @click.away="userMenuOpen = false">

{{-- TOP BAR --}}
<div class="sticky top-0 z-50 bg-white border-b border-gray-200">
    <div class="flex items-center justify-between px-4 py-3">
        <div class="flex items-center gap-3">
            <button type="button"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-gray-700 hover:bg-gray-100 lg:hidden"
                    @click="sidebarOpen = true">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <div class="flex items-center gap-3 lg:hidden">
                <img src="{{ asset('storage/' . system_config('appearance.logo', 'logos/default.png')) }}"
                     alt="{{ system_config('appearance.company_name', 'Mi Empresa') }}"
                     class="h-8 w-auto">
                <span class="text-sm font-semibold text-gray-800 hidden sm:inline">
                    {{ system_config('appearance.company_name', 'Mi Empresa') }}
                </span>
            </div>
        </div>

        {{-- Menú de usuario --}}
        <div class="flex items-center gap-4">
            <div class="relative">
                <button @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center gap-2 focus:outline-none">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 text-gray-800 font-semibold">
                        {{ auth()->user()->initials() }}
                    </div>
                </button>

                <div x-show="userMenuOpen"
                     x-transition
                     class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-2">
                    <div class="px-3 py-2 border-b border-gray-100">
                        <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="#" wire:navigate
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fa-solid fa-gear mr-2"></i> Configuración
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div x-show="sidebarOpen"
     x-transition.opacity
     class="fixed inset-0 z-40 bg-black/40 lg:hidden"
     @click="sidebarOpen = false"
     aria-hidden="true"></div>

{{-- SIDEBAR --}}
<aside
    class="fixed top-0 left-0 z-50 h-full w-56 bg-white border-r border-gray-200 flex flex-col justify-between
           transform transition-transform duration-200
           -translate-x-full lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="flex p-3 border-b border-gray-200 justify-center">
            <img src="{{ asset('storage/' . system_config('appearance.logo', 'logos/default.png')) }}"
                 alt="{{ system_config('appearance.company_name', 'Mi Empresa') }}"
                 class="w-32 h-auto">
        </div>

        {{-- MENÚ DINÁMICO SEGÚN ROL --}}
        <nav class="flex-1 overflow-y-auto">
            @if (auth()->user()->role->name === 'DIRECTOR')
                @include('menus.director')
            @elseif (auth()->user()->role->name === 'GERENTE GUARIDA')
                @include('menus.gerente-guarida')
            @elseif (auth()->user()->role->name === 'COORDINADOR FUT7')
                @include('menus.coordinador-fut7')
            @elseif (auth()->user()->role->name === 'COORDINADOR CIX')
                @include('menus.coordinador-cix')
            @elseif (auth()->user()->role->name === 'IT')
                @include('menus.it')
            @endif
        </nav>
    </div>

    {{-- Logout móvil (adicional en sidebar) --}}
    <div class="border-t border-gray-200 px-4 py-2 lg:hidden">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center w-full px-4 py-2 text-red-600 hover:bg-red-100 rounded-lg transition">
                <span class="material-symbols-outlined mr-2">logout</span>
                <span>Cerrar sesión</span>
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="min-h-screen flex flex-col lg:ml-56">
    <main class="flex-1 overflow-x-auto">
        {{ $slot }}
    </main>
</div>

@livewireScripts
@stack('scripts')
<x-toast/>
</body>
</html>
