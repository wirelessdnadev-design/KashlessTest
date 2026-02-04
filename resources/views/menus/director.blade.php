<nav class="flex-1 px-4 py-2 space-y-1 text-gray-800 font-medium overflow-y-auto custom-scroll">
    <a wire:navigate href="{{ route('director.dashboard') }}"
       class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        <img src="{{ asset('icons/grafica.png') }}" alt="Dashboard" class="w-5 h-5 mr-2">
        <span>Dashboard KPIs</span>
    </a>
</nav>
