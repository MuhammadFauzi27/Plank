<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-lg font-semibold text-gray-900">Buat akun baru</h1>
        <p class="mt-1 text-sm text-gray-500">Daftar dulu, setelah itu Anda bisa masuk dan mulai membuat board.</p>
    </div>

    <x-auth-alert class="mb-4" :message="session('error')" />

    <form method="POST" action="{{ route('register') }}" x-data="{ password: '', confirmation: '', loading: false }" @submit="loading = true">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus minlength="2" maxlength="255" autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required maxlength="255" autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />

            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          x-model="password"
                          required minlength="8" autocomplete="new-password" />

            <p class="mt-1 text-xs" :class="password.length > 0 && password.length < 8 ? 'text-red-600' : 'text-gray-500'">
                Minimal 8 karakter.
            </p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation"
                          x-model="confirmation"
                          required minlength="8" autocomplete="new-password" />

            <p x-show="confirmation.length > 0 && confirmation !== password" style="display: none" class="mt-1 text-xs text-red-600">
                Konfirmasi kata sandi belum sama.
            </p>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full justify-center" x-bind:disabled="loading" x-bind:class="loading && 'opacity-60 cursor-not-allowed'">
            <span x-text="loading ? 'Memproses...' : 'Daftar'">Daftar</span>
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-gray-100 pt-5 text-center text-sm text-gray-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-orange-700 hover:text-orange-800 hover:underline">Masuk</a>
    </p>
</x-guest-layout>
