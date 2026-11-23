<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OBENGPLUS') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/obengplus-mark.svg') }}">

        <!-- Font lokal + token desain OBENGPLUS -->
        <link rel="stylesheet" href="{{ asset('css/obengplus.css') }}?v={{ @filemtime(public_path('css/obengplus.css')) }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased bg-canvas">
        <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">

            {{-- Panel merek --}}
            <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-ink px-14 py-12 text-white">
                <div class="pointer-events-none absolute -right-40 -top-40 h-[28rem] w-[28rem] rounded-full border border-brass/20"></div>
                <div class="pointer-events-none absolute -right-24 -top-24 h-[22rem] w-[22rem] rounded-full border border-brass/10"></div>
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60rem_40rem_at_0%_110%,rgba(201,165,92,.16),transparent_60%)]"></div>

                <a href="/" class="relative flex items-center gap-3">
                    <img src="{{ asset('images/obengplus-mark.svg') }}" alt="" class="h-10 w-10">
                    <span class="font-serif text-xl font-bold tracking-[.18em] text-brass-light">OBENGPLUS</span>
                </a>

                <div class="relative max-w-md">
                    <div class="mb-6 h-[3px] w-12 rounded bg-gradient-to-r from-brass-deep to-brass"></div>
                    <h2 class="font-serif text-4xl font-semibold leading-tight tracking-tight">
                        Kelola toko aksesoris mobil Anda dengan rapi dan tenang.
                    </h2>
                    <p class="mt-5 text-lg leading-relaxed text-white/60">
                        Penjualan, persediaan, pembelian, dan laporan laba dalam satu tempat.
                    </p>
                </div>

                <p class="relative text-sm text-white/40">&copy; {{ date('Y') }} OBENGPLUS &middot; Sistem Kasir &amp; Inventori</p>
            </aside>

            {{-- Formulir --}}
            <main class="flex min-h-screen flex-col items-center justify-center px-6 py-10 lg:min-h-0">
                <a href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                    <img src="{{ asset('images/obengplus-mark.svg') }}" alt="" class="h-10 w-10">
                    <span class="font-serif text-xl font-bold tracking-[.18em] text-ink">OBENGPLUS</span>
                </a>

                <div class="w-full max-w-md rounded-2xl border border-line bg-white p-8 shadow-[0_1px_2px_rgba(21,24,30,.04),0_24px_48px_-24px_rgba(21,24,30,.2)] sm:p-10">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
