<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kantin') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <style>body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased text-slate-800">
    <div class="min-h-screen grid lg:grid-cols-2">

        {{-- Panel brand --}}
        <div class="hidden lg:flex flex-col justify-between p-12 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 text-white relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 -left-20 w-[28rem] h-[28rem] rounded-full bg-white/10"></div>

            <a href="/" class="relative flex items-center gap-3">
                <span class="w-11 h-11 rounded-2xl bg-white/20 grid place-items-center text-xl">🍱</span>
                <span class="text-xl font-extrabold tracking-tight">KantinPO</span>
            </a>

            <div class="relative">
                <h1 class="text-5xl font-extrabold leading-tight">Pesan makan,<br>tanpa antre.</h1>
                <p class="mt-4 text-indigo-100 text-lg max-w-md">Pre-order dari penjual favoritmu, bayar lewat QRIS atau Cash, dan pantau estimasi pesananmu langsung.</p>
            </div>

            <p class="relative text-sm text-indigo-200">&copy; {{ date('Y') }} KantinPO</p>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center p-6 bg-slate-50">
            <div class="w-full max-w-md">
                <a href="/" class="lg:hidden flex items-center justify-center gap-2 mb-6">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 grid place-items-center">🍱</span>
                    <span class="font-extrabold text-slate-900 text-lg">Kantin<span class="text-indigo-600">PO</span></span>
                </a>
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>