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

    <body class="font-sans antialiased bg-white">

        <!-- Scroll to Top Button -->
        <button 
            x-data 
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })" 
            class="fixed bottom-4 right-4 bg-blue-900 text-white px-4 py-2 rounded-full shadow-md hover:bg-blue-700 transition"
        >
            ↑ Top
        </button>

        <!-- Navigation Bar -->
        <nav class="bg-blue-900 shadow-lg fixed w-full top-4 left-1/2 transform -translate-x-1/2 z-10 rounded-xl px-6 py-3 max-w-5xl">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center py-2">

                    <!-- Navigation Links -->
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-300 hover:text-white transition">Home</a>
                        <a href="#about" class="text-gray-300 hover:text-white transition">About Us</a>
                        <a href="#services" class="text-gray-300 hover:text-white transition">Our Services</a>
                        <a href="#contacts" class="text-gray-300 hover:text-white transition">Contacts</a>
                    </div>

                    <!-- Login and Register buttons -->
                    <div>
                        @if (Route::has('login'))
                            <div class="flex space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}"
                                    class="px-6 py-2 text-white rounded-xl font-bold ring-2 ring-white hover:bg-yellow-500 hover:ring-yellow-500 transition">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                    class="px-6 py-2 text-white rounded-xl font-bold ring-2 ring-white hover:bg-yellow-500 hover:ring-yellow-500 transition">
                                        Log in
                                    </a>
                                    <!-- Sign Up -->
                                    @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                    class="px-6 py-2 text-white rounded-xl font-bold ring-2 ring-white hover:bg-yellow-500 hover:ring-yellow-500 transition">
                                        Sign up
                                    </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>


        <!-- First Section: White background with logo -->
        <div id="#" class="flex justify-center items-center h-48 px-8 shadow-md mt-16">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-500 w-auto mt-24" />
        </div>

        <!-- Second Sectionwith description -->
        <div id="about" class="flex-grow  min-h-screen flex flex-col bg-gradient-to-b from-blue-200 to-white py-8">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-blue-900 p-6 rounded-lg shadow-md text-center mt-10">
                    <h2 class="text-2xl font-bold mb-4 text-white">About Us</h2>
                    <p class="text-lg text-white">
                        CompliManager is a platform that helps companies manage regulatory compliance in the medical industry efficiently and securely. 
                        With advanced tools for document management, regulatory monitoring, and personnel management.
                        CompliManager simplifies the compliance process and reduces the risk of noncompliance.
                    </p>
                </div>

                <!-- New Section with text on the left and image on the right -->
                <div class="bg-white p-6 rounded-lg shadow-md mt-8 flex items-center">
                    <div class="w-1/2 pr-4">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">What is SaMD?</h2>
                        <p class="text-lg">
                        Software as a Medical Device (SaMD) compliance involves adhering to regulatory frameworks such as the European Medical Device Regulation (EU MDR 2017/745) to ensure safety, performance, and quality. 
                        Key ISO standards supporting compliance include ISO 13485, which outlines quality management system requirements for medical devices, ISO 14971, which focuses on risk management, and IEC 62304, which defines the software development life cycle processes. 
                        Additionally, ISO 14155 covers clinical investigations, while ISO 27001 may be relevant for information security. These standards help manufacturers demonstrate conformity with EU MDR requirements, ensuring patient safety and regulatory approval.
                        </p>
                    </div>
                    <div class="w-1/2 pl-4">
                        <img src="{{ asset('images/mdr.png') }}" alt="MDR" class="w-full h-auto rounded-lg">
                    </div>
                </div>                
            </div>
        </div>

        <!-- Our Services Section -->
        <div id="services" class="py-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                @include('components.navbox', [
                    'title' => 'Our Solutions', 
                    'description' => 'Discover the range of services we offer to help you achieve regulatory compliance and streamline your processes.',
                    'boxes' => [
                        ['image' => 'images/service1.png', 'title' => 'Service 1', 'description' => 'Detailed description for Service 1.'],
                        ['image' => 'images/service2.png', 'title' => 'Service 2', 'description' => 'Detailed description for Service 2.'],
                        ['image' => 'images/service3.png', 'title' => 'Service 3', 'description' => 'Detailed description for Service 3.'],
                        ['image' => 'images/service4.png', 'title' => 'Service 4', 'description' => 'Detailed description for Service 4.'],
                        ['image' => 'images/service5.png', 'title' => 'Service 5', 'description' => 'Detailed description for Service 5.'],
                        ['image' => 'images/service6.png', 'title' => 'Service 6', 'description' => 'Detailed description for Service 6.'],
                    ]
                ])
            </div>
        </div>

        <!-- Contacts Section -->
        <div id="contacts" class="bg-white py-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Contacts</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-gray-800">
                    <!-- Address -->
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/pin.png') }}" alt="Location" class="w-12 h-12 mb-4">
                        <p>Via Orabona, 4<br>Department of Computer Science<br>6th floor<br>70125 Bari, Italy</p>
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/email.png') }}" alt="Email" class="w-12 h-12 mb-4">
                        <p><a href="mailto:emaildiprova" class="text-blue-600 font-semibold">emaildiprova.com</a></p>
                    </div>

                    <!-- Other Section -->
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/info.png') }}" alt="Info" class="w-12 h-12 mb-4">
                        <strong>info</strong>info</p>
                    </div>
                </div>

                <!-- University Logo -->
                <div class="flex justify-center my-8">
                    <img src="{{ asset('images/uniba-logo.png') }}" alt="Università di Bari" class="w-48">
                </div>

                <!-- Follow Button -->
                <div class="mt-4">
                    <p class="text-gray-800">Follow us on Collab</p>
                    <a href="https://collab.di.uniba.it" target="_blank"
                    class="mt-2 inline-flex items-center px-10 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                        <img src="{{ asset('images/follow-us.png') }}" alt="Collab" class="w-5 h-5 mr-3 ml-3">
                    </a>
                </div>
            </div>
        </div>


        <footer class="py-4 text-center text-sm text-white bg-blue-900">
        © 2025 CompliManager. All rights reserved.
        </footer>

    </body>
</html>
