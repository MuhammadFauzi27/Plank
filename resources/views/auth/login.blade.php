<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-lg font-semibold text-gray-900">Masuk ke akun</h1>
        <p class="mt-1 text-sm text-gray-500">Gunakan email dan kata sandi yang sudah terdaftar.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-auth-alert class="mb-4" :message="session('error')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus maxlength="255" autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />

            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mt-4 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-orange-700 hover:text-orange-800 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full justify-center" x-bind:disabled="loading" x-bind:class="loading && 'opacity-60 cursor-not-allowed'">
            <span x-text="loading ? 'Memproses...' : 'Masuk'">Masuk</span>
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-gray-100 pt-5 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-orange-700 hover:text-orange-800 hover:underline">Daftar sekarang</a>
    </p>
</x-guest-layout>
