<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Рецепты от друзей') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased bg-cream">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
            <div class="mb-6 text-center">
                <a href="/" class="font-serif text-3xl font-bold text-warm-600">
                    🍲 Рецепты от друзей
                </a>
                <p class="text-stone-500 text-sm mt-1">Делись вкусным с близкими</p>
            </div>

            <div class="w-full max-w-md bg-white shadow-xl shadow-warm-100/60 rounded-2xl p-8 border border-sand">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>