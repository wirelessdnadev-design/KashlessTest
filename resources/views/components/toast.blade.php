<div class="fixed inset-0 flex flex-col items-end px-4 py-6 space-y-3 pointer-events-none sm:p-6 sm:items-end z-50">
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition:enter="transform ease-out duration-300 transition"
        x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-init="setTimeout(() => show = false, {{ $timeout }})"
        class="max-w-sm w-full {{ $colors['bg'] }} {{ $colors['border'] }} border rounded-lg shadow-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden"
    >
        <div class="p-4 flex items-start">
            <!-- Icono -->
            <span class="material-symbols-outlined text-2xl mr-3 {{ $colors['icon'] }}">
            {{ $icon }}
        </span>

            <!-- Mensaje -->
            <div class="flex-1 text-sm {{ $colors['text'] }}">
                <strong class="font-semibold capitalize">{{ $type }}:</strong>
                {{ $message }}
            </div>

            <!-- Botón de cerrar -->
            <button @click="show = false" class="ml-3 {{ $colors['icon'] }} hover:opacity-70">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
    </div>
</div>
