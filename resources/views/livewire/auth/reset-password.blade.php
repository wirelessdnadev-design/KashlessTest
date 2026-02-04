<div class="bg-white flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md p-8 w-full max-w-sm rounded-2xl border border-gray-400">
        <div class="flex justify-center mb-6">
            <img src="/images/club_logo.png" alt="Club Tijuana" class="h-32">
        </div>

        <h2 class="text-lg font-extrabold text-center mb-1">NUEVA CONTRASEÑA</h2>
        <p class="text-sm text-gray-400 mb-6 text-center">Ingresa tu nueva contraseña.</p>

        @if (session('status'))
            <div class="mb-4 text-green-700 bg-green-100 px-4 py-2 rounded text-center text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" wire:submit.prevent="resetPassword" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-sm mb-1" for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    wire:model="email"
                    class="w-full border border-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                    required
                    autocomplete="email"
                >
                @error('email')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1" for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    wire:model="password"
                    class="w-full border border-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                    required
                    autocomplete="new-password"
                >
                @error('password')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1" for="password_confirmation">Confirmar contraseña</label>
                <input
                    type="password"
                    id="password_confirmation"
                    wire:model="password_confirmation"
                    class="w-full border border-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                    required
                    autocomplete="new-password"
                >
                @error('password_confirmation')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800 transition text-center"
            >
                Confirmar
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-sm text-black underline">Volver a iniciar sesión</a>
        </div>
    </div>
</div>
