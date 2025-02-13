<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CompliManager</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file.exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */
                /* ...existing styles... */
            </style>
        @endif
    </head>
    <body class="font-sans antialiased bg-gray-200 min-h-screen flex flex-col">
        <!-- First Section: White background with logo -->
        <div class="bg-white flex justify-between items-center h-48 px-8 shadow-md">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-500 w-auto mt-24" />

            <!-- Login and Register buttons -->
            @if (Route::has('login'))
                <nav class="flex space-x-2 mt-10">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="rounded-md px-6 py-3 bg-white text-black ring-1 ring-gray-400 hover:ring-black transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-md ml-8 px-10 py-3 bg-white text-black ring-1 ring-gray-400 hover:ring-black transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="rounded-md ml-8 px-10 py-3 bg-white text-black ring-1 ring-gray-400 hover:ring-black transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>

        <!-- Second Section: Gray background with description -->
        <div class="flex-grow bg-gray-200 py-8">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-4">CompliManager</h2>
                    <p class="text-lg">
                        CompliManager è una piattaforma che aiuta le aziende a gestire la conformità normativa nel settore medico in modo efficiente e sicuro. 
                        Con strumenti avanzati per la gestione dei documenti, il monitoraggio delle normative e la gestione del personale.
                        CompliManager semplifica il processo di conformità e riduce il rischio di non conformità.
                    </p>
                </div>
            </div>
        </div>

        <footer class="py-16 text-center text-sm text-black">
            Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
        </footer>

    </body>
</html>