<x-guest-layout>
    <div class="mb-8">
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-ink">Selamat datang</h1>
        <div class="mt-3 h-[3px] w-10 rounded bg-gradient-to-r from-brass-deep to-brass"></div>
        <p class="mt-4 text-[15px] text-gray-500">Masuk untuk melanjutkan ke sistem kasir RAHAYU GEMILANG SEJAHTERA.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" value="Kata sandi" />

            <x-text-input id="password" class="mt-1.5 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me + Forgot -->
        <div class="mt-5 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-line-strong text-ink focus:ring-brass" name="remember">
                <span class="ms-2 text-sm font-normal text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="rounded-md text-sm font-semibold text-brass-deep hover:text-ink focus:outline-none focus:ring-2 focus:ring-brass focus:ring-offset-2" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-primary-button class="mt-7 w-full py-3">
            Masuk
        </x-primary-button>
    </form>
</x-guest-layout>
