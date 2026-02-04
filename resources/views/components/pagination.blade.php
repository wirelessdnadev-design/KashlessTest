@if ($paginator->hasPages())
    <div class="inline-flex items-center rounded-lg border border-gray-300 overflow-hidden">
        {{-- Página anterior --}}
        @if ($paginator->onFirstPage())
            <span class="w-8 h-8 flex items-center justify-center text-gray-400 cursor-not-allowed bg-gray-50 border-r border-gray-300">
                <span class="material-symbols-outlined text-lg">chevron_left</span>
            </span>
        @else
            <button
                wire:click="gotoPage({{ $paginator->currentPage() - 1 }})"
                class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition-colors border-r border-gray-300"
            >
                <span class="material-symbols-outlined text-lg">chevron_left</span>
            </button>
        @endif

        {{-- Números de página --}}
        @foreach ($pages as $page)
            @if ($page == $paginator->currentPage())
                <span class="w-8 h-8 flex items-center justify-center bg-black text-white font-medium border-r border-gray-300">
                    {{ $page }}
                </span>
            @else
                <button
                    wire:click="gotoPage({{ $page }})"
                    class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition-colors font-medium border-r border-gray-300"
                >
                    {{ $page }}
                </button>
            @endif
        @endforeach

        {{-- Puntos suspensivos y última página --}}
        @if ($showDots)
            <span class="w-8 h-8 flex items-center justify-center text-gray-400 border-r border-gray-300">
                ...
            </span>

            <button
                wire:click="gotoPage({{ $lastPage }})"
                class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition-colors font-medium border-r border-gray-300"
            >
                {{ $lastPage }}
            </button>
        @endif

        {{-- Página siguiente --}}
        @if ($paginator->hasMorePages())
            <button
                wire:click="gotoPage({{ $paginator->currentPage() + 1 }})"
                class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition-colors"
            >
                <span class="material-symbols-outlined text-lg">chevron_right</span>
            </button>
        @else
            <span class="w-8 h-8 flex items-center justify-center text-gray-400 cursor-not-allowed bg-gray-50">
                <span class="material-symbols-outlined text-lg">chevron_right</span>
            </span>
        @endif
    </div>
@endif
