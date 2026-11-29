<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-neutral-950 tracking-tight">Masuk ke Akun</h1>
        <p class="mt-1 text-sm text-neutral-500">
            Masukkan email dan kata sandi Anda untuk mengakses portal.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-neutral-800 mb-1.5">
                {{ __('Email') }}
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="block w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 bg-neutral-50 text-neutral-900 placeholder-neutral-400 text-sm focus:bg-white focus:border-neutral-950 focus:ring-1 focus:ring-neutral-950 transition outline-none" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-neutral-800">
                    {{ __('Password') }}
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-neutral-500 hover:text-neutral-950 underline underline-offset-2 transition"
                       href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="block w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 bg-neutral-50 text-neutral-900 placeholder-neutral-400 text-sm focus:bg-white focus:border-neutral-950 focus:ring-1 focus:ring-neutral-950 transition outline-none" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-neutral-300 text-neutral-950 shadow-sm focus:ring-neutral-950">
                <span class="ms-2 text-sm text-neutral-600">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-neutral-950 hover:bg-neutral-800 active:bg-black text-white text-sm font-semibold tracking-wide shadow-sm focus:outline-none focus:ring-2 focus:ring-neutral-950 focus:ring-offset-2 transition">
            {{ __('Masuk') }}
        </button>

        @if (Route::has('register'))
            <p class="pt-2 text-center text-xs text-neutral-500 border-t border-neutral-100">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-neutral-950 hover:underline">
                    Daftar sekarang
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
