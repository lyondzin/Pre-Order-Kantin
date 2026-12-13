<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kantin') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased text-slate-800">
    <div class="min-h-screen bg-slate-50 relative overflow-x-hidden">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-[32rem] h-[32rem] rounded-full bg-indigo-200/40 blur-3xl"></div>
            <div class="absolute top-1/2 -left-40 w-[28rem] h-[28rem] rounded-full bg-violet-200/30 blur-3xl"></div>
        </div>

        <div class="relative">
            @include('layouts.navigation')

            @isset($header)
                <header>
                    <div class="max-w-7xl mx-auto pt-8 pb-2 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>{{ $slot }}</main>
        </div>
    </div>
       <x-confirm-modal />
</body>
</html>