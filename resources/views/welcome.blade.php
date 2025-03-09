<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>RegOps</title>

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

    <body class="font-sans antialiased bg-white">

        <!-- Main Content -->
        <div class="flex flex-col justify-between min-h-screen">
            <!-- Header -->
            <header class="w-full">
               
            </header>

            <!-- Contenuto principale centrato -->
            <main class="flex-grow flex justify-center items-center">
                <div class="flex justify-between items-center w-full max-w-5xl mx-auto px-6 py-3">
                    <div class="flex justify-start">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-1000 -ml-72">
                    </div>

                    <div class="flex items-center space-x-4">
                        @if (Route::has('dashboard'))
                            @auth
                                <div class="flex justify-center w-full">
                                    <a href="{{ url('/dashboard') }}"
                                        class="px-8 py-3 text-white rounded-xl font-bold bg-blue-900 hover:bg-blue-700 transition text-lg mt-5 mr-8 -ml-32 whitespace-nowrap flex items-center space-x-2">
                                        <span>Go to Dashboard</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6"> 
                                            <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                                        </svg>
                                    </a>
                                </div>
                            @else
                                <div class="bg-gray-100 p-6 rounded-lg shadow-lg -ml-72">
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf

                                        <!-- Email Address -->
                                        <div>
                                            <x-input-label for="email" :value="__('Email')" />
                                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                        </div>

                                        <!-- Password -->
                                        <div class="mt-4">
                                            <x-input-label for="password" :value="__('Password')" />

                                            <x-text-input id="password" class="block mt-1 w-full"
                                                            type="password"
                                                            name="password"
                                                            required autocomplete="current-password" />

                                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                        </div>

                                        <!-- Remember Me -->
                                        <div class="block mt-4">
                                            <label for="remember_me" class="inline-flex items-center">
                                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                            </label>
                                        </div>

                                        <div class="flex flex-col items-center justify-center mt-4 space-y-4">
                                            @if (Route::has('password.request'))
                                                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                                    {{ __('Forgot your password?') }}
                                                </a>
                                            @endif

                                            <x-primary-button class="px-10 text-lg">
                                                {{ __('Log in') }}
                                            </x-primary-button>
                                        </div>
                                        <div class="mt-4 text-center">
                                            @if (Route::has('register'))
                                                Don’t have an account yet? <br>
                                                <a href="{{ route('register') }}" class="font-bold text-black underline">
                                                Sign up now!
                                            </a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            @endauth
                        @endif
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-4 text-center text-sm text-white bg-blue-900">
                © 2025 RegOps <em>by Collab</em>. All rights reserved.
            </footer>
        </div>

    </body>
</html>