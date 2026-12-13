<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Kantin') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <style>body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-800">
    <div class="relative overflow-hidden min-h-screen">
        <div class="absolute -top-40 -right-32 w-[36rem] h-[36rem] rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="absolute top-1/3 -left-40 w-[30rem] h-[30rem] rounded-full bg-violet-200/40 blur-3xl"></div>

        <header class="relative max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 grid place-items-center shadow-lg shadow-indigo-200">🍱</span>
                <span class="font-extrabold text-slate-900 text-lg tracking-tight">Kantin<span class="text-indigo-600">PO</span></span>
            </a>
            @if (Route::has('login'))
                <nav class="flex items-center gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-black transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-white transition">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">Daftar</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="relative max-w-6xl mx-auto px-6 pt-16 pb-24 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-indigo-600 shadow-sm">
                ✨ Pre-order kantin kampus
            </span>
            <h1 class="mt-6 text-5xl sm:text-7xl font-extrabold tracking-tight text-slate-900 leading-[1.05]">
                Pesan makan,<br><span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">tanpa antre.</span>
            </h1>
            <p class="mt-6 text-lg text-slate-500 max-w-xl mx-auto">
                Pilih menu dari penjual favoritmu, bayar dengan QRIS atau Cash, lalu pantau estimasi pesananmu langsung dari ponsel.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row gap-3 justify-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 rounded-2xl bg-indigo-600 text-white font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition">Buka Aplikasi</a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-4 rounded-2xl bg-indigo-600 text-white font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition">Masuk Sekarang</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl bg-white text-slate-700 font-bold border border-slate-200 hover:bg-slate-50 transition">Buat Akun</a>
                    @endif
                @endauth
            </div>

            <div class="mt-20 grid sm:grid-cols-3 gap-5 text-left">
                @foreach([
                    ['🍽️', 'Banyak Pilihan', 'Menu dari berbagai penjual dalam satu tempat, stok tampil real-time.'],
                    ['💳', 'Bayar Fleksibel', 'QRIS untuk semua, Cash khusus civitas Pradita yang terverifikasi.'],
                    ['⏱️', 'Estimasi & Chat', 'Lihat perkiraan waktu selesai dan chat langsung dengan penjual.'],
                ] as [$icon, $title, $desc])
                    <div class="bg-white/80 backdrop-blur rounded-3xl border border-slate-100 p-6 shadow-sm">
                        <span class="w-12 h-12 rounded-2xl bg-indigo-50 grid place-items-center text-2xl">{{ $icon }}</span>
                        <h3 class="mt-4 font-bold text-slate-900">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
</body>
</html>