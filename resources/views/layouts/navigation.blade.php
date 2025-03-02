<nav x-data="{ open: false }" class="bg-white border-r border-gray-100 h-screen fixed sm:w-48 w-full">
    <!-- Primary Navigation Menu -->
    <div class="w-full px-3 sm:px-4 lg:px-5">
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="flex items-center justify-center py-4 mt-2">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-6 w-auto fill-current text-gray-800"/>
                    </a>
                </div>
            </div>

            <!-- Top Navigation Links -->
            <div class="flex-grow mt-8 flex flex-col space-y-2">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center">
                    {{ __('Dashboard') }}
                </x-nav-link>
                <x-nav-link :href="route('project.index')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center">
                    {{ __('Projects') }}
                </x-nav-link>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = ! open" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center w-full flex items-center justify-between">
                        {{ __('Roles') }}
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="ml-4 mt-2 space-y-1">
                        <x-nav-link :href="route('roles.settings')" :active="request()->routeIs('roles.settings')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center">
                            {{ __('Settings Roles') }}
                        </x-nav-link>
                        <x-nav-link :href="route('roles')" :active="request()->routeIs('roles.overview')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center">
                            {{ __('Roles Overview') }}
                        </x-nav-link>
                    </div>
                </div>
            </div>

            <!-- Bottom Navigation Links (Profile and Logout) -->
            <div class="mt-64 py-4 border-t border-gray-200">
                <!-- Profile Link -->
                <div class="mb-4">
                    <x-nav-link :href="route('profile.edit')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                        <div class="flex items-center justify-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ __('Profile') }}</span>
                        </div>
                    </x-nav-link>
                </div>

                <!-- Logout Link -->
                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();"
                                class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                            <div class="flex items-center justify-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <span>{{ __('Log Out') }}</span>
                            </div>
                        </x-nav-link>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('project.index')" :active="request()->routeIs('project.index')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                {{ __('Projects') }}
            </x-responsive-nav-link>
            <div x-data="{ open: false }" class="relative">
                <button @click="open = ! open" class="block w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out flex items-center justify-between">
                    {{ __('Roles') }}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="open" @click.away="open = false" class="ml-4 mt-2 space-y-1">
                    <x-nav-link :href="route('roles.settings')" :active="request()->routeIs('roles.settings')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900 text-center">
                        {{ __('Settings Roles') }}
                    </x-nav-link>
                    <x-responsive-nav-link :href="route('roles')" :active="request()->routeIs('roles.overview')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                        {{ __('Roles Overview') }}
                    </x-responsive-nav-link>
                </div>
            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="block py-2.5 px-3 rounded transition duration-200 hover:bg-gray-100 text-gray-700 hover:text-gray-900">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>