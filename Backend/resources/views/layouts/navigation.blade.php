<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Contenedor principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                </a>
            </div>

            <!-- Menú principal (desktop) -->
            <div class="hidden sm:flex sm:items-center sm:space-x-6">
                <!-- Dashboard -->
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>

                <!-- Municipalities -->
                <!-- Div que usa Alpine.js para abrirse al pasar el mouse y cerrarse al salir -->
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <!-- Botón con texto "Municipalities" y un ícono de flecha hacia abajo, con estilos de hover y foco -->
                    <button
                        class="inline-flex items-center px-3 py-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        {{ __('Municipality') }}
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" />
                        </svg>
                    </button>
                    <!-- Menú desplegable que se muestra cuando `open` es true, con transición y estilos de fondo y sombra -->
                    <div x-show="open" x-transition
                        class="absolute left-0 mt-1 bg-white border border-gray-200 rounded shadow-lg z-10">
                        <!-- Enlace al listado de Municipalities -->
                        <x-nav-link :href="route('municipalityCRUD.index')"
                            :active="request()->routeIs('municipalityCRUD.index')">
                            {{ __('Municipalities') }}
                        </x-nav-link>
                        <!-- Enlace para crear un nuevo Municipality -->
                        <x-nav-link :href="route('municipalityCRUD.create')"
                            :active="request()->routeIs('municipalityCRUD.create')">
                            {{ __('Municipality [New]') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- Interesting Places -->
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        class="inline-flex items-center px-3 py-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        {{ __('Interesting Place') }}
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition
                        class="absolute left-0 mt-1 bg-white border border-gray-200 rounded shadow-lg z-10">
                        <x-nav-link :href="route('interestingPlaceCRUD.index')"
                            :active="request()->routeIs('interestingPlaceCRUD.index')">
                            {{ __('Interesting Places') }}
                        </x-nav-link>
                        <x-nav-link :href="route('interestingPlaceCRUD.create')"
                            :active="request()->routeIs('interestingPlaceCRUD.create')">
                            {{ __('Interesting Place [New]') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- Trek -->
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        class="inline-flex items-center px-3 py-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        {{ __('Trek') }}
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition
                        class="absolute left-0 mt-1 bg-white border border-gray-200 rounded shadow-lg z-10">
                        <x-nav-link :href="route('trekCRUD.index')" :active="request()->routeIs('trekCRUD.index')">
                            {{ __('Treks') }}
                        </x-nav-link>
                        <x-nav-link :href="route('trekCRUD.create')" :active="request()->routeIs('trekCRUD.create')">
                            {{ __('Trek [New]') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- Meeting -->
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        class="inline-flex items-center px-3 py-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        {{ __('Meeting') }}
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition
                        class="absolute left-0 mt-1 bg-white border border-gray-200 rounded shadow-lg z-10">
                        <x-nav-link :href="route('meetingCRUD.index')"
                            :active="request()->routeIs('meetingCRUD.index')">
                            {{ __('Meetings') }}
                        </x-nav-link>
                        <x-nav-link :href="route('meetingCRUD.create')"
                            :active="request()->routeIs('meetingCRUD.create')">
                            {{ __('Meeting [New]') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- User -->
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        class="inline-flex items-center px-3 py-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        {{ __('User') }}
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.27a.75.75 0 010-1.06z" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition
                        class="absolute left-0 mt-1 bg-white border border-gray-200 rounded shadow-lg z-10">
                        <x-nav-link :href="route('userCRUD.index')" :active="request()->routeIs('userCRUD.index')">
                            {{ __('Users') }}
                        </x-nav-link>
                        <x-nav-link :href="route('userCRUD.create')" :active="request()->routeIs('userCRUD.create')">
                            {{ __('User [New]') }}
                        </x-nav-link>
                    </div>
                </div>

                <!-- Comment -->
                <x-nav-link :href="route('commentCRUD.index')"
                    :active="request()->routeIs('commentCRUD.index|commentCRUD.edit|commentCRUD.show')">
                    {{ __('Comments') }}
                </x-nav-link>
            </div>

            <!-- Configuración usuario y hamburger -->
            <div class="flex items-center space-x-4">
                <!-- User dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>
    </div>
</nav>