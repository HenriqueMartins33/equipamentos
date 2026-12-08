<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EquiHub') }}</title>

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-700">
        <div x-data="{ sidebar: false }" class="min-h-screen bg-slate-100">
            @include('layouts.navigation')

            <div class="lg:pl-64 flex flex-col min-h-screen">
                @include('layouts.topbar')

                @isset($header)
                    <header>
                        <div class="max-w-7xl mx-auto pt-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>

                <footer class="border-t border-slate-200 bg-white">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-sm text-slate-500">
                        EquiHub · Programação Web 2026/2027
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>