<div class="flex items-center justify-center min-h-screen bg-white">
    <div class="bg-white shadow-lg p-10 w-full max-w-sm rounded-2xl border border-gray-300">

        <div class="flex justify-center mb-6">
            <img src="{{ asset('storage/' . system_config('appearance.logo', 'logos/default.png')) }}"
                 alt="{{ system_config('appearance.company_name', 'Mi Empresa') }}"
                 class="h-32">
        </div>
        <h2 class="text-lg font-extrabold mb-6 text-center tracking-wide text-gray-900">
            INICIAR SESIÓN
        </h2>
        <x-auth-session-status class="mb-4 text-center text-sm text-green-600" :status="session('status')" />
        <form wire:submit.prevent="login" class="space-y-5 text-left">
            @csrf
            <div>
                <label class="block text-sm mb-1 font-medium text-gray-800" for="email">
                    Correo electrónico
                </label>
                <input
                    wire:model.defer="email"
                    id="email"
                    type="email"
                    required
                    autofocus
                    placeholder="correo@ejemplo.com"
                    class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                />
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1 font-medium text-gray-800" for="password">
                    Contraseña
                </label>
                <input
                    wire:model.defer="password"
                    id="password"
                    type="password"
                    required
                    placeholder="********"
                    class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                />
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-sm mt-2">
                <label class="flex items-center text-gray-700">
                    <input wire:model="remember" type="checkbox" class="mr-2 rounded border-gray-400">
                    Recuérdame
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-gray-700 underline hover:text-red-600 transition">
                        Recuperar contraseña
                    </a>
                @endif
            </div>
            <button
                type="submit"
                class="w-full bg-black text-white py-2 rounded-lg hover:bg-black transition font-semibold mt-4"
                wire:loading.attr="disabled"
            >
                Iniciar sesión
            </button>
        </form>
    </div>
</div>
