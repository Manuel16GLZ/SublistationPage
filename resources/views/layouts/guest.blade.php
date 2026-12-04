<!DOCTYPE html>
<html lang="es-MX">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sublistation') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-b from-primary-50 to-ink-50 px-4 py-10">
            <a href="/" aria-label="Ir al inicio">
                <img src="{{ asset('images/logo.png') }}" alt="Sublistation" class="h-24 w-auto rounded-2xl shadow-soft">
            </a>

            <div class="mt-6 w-full overflow-hidden rounded-3xl border border-primary-100 bg-white px-6 py-6 shadow-soft sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
