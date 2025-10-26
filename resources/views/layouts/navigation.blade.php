<nav x-data="{ open: false }" class="relative z-50 bg-gray-800/80 backdrop-blur-md border-b border-gray-700/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo + Links -->
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-10 w-auto fill-white" />
                    </a>
                </div>

                <div class="hidden sm:flex sm:ml-10 space-x-6">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                                class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-3 py-2 rounded-lg font-medium text-sm transition-all duration-200">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Dropdown User -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600/80 text-white text-sm font-semibold shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500/50 transition-all duration-200 transform hover:scale-[1.01]">
                            <div class="truncate max-w-[150px]">{{ Auth::user()->name }}</div>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="absolute right-0 mt-2 w-48 bg-gray-800/90 backdrop-blur-md rounded-lg shadow-lg border border-gray-700/30 z-50 overflow-hidden">
                            <x-dropdown-link :href="route('profile.edit')" 
                                            class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700/70 hover:text-white transition-all duration-200">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600/80 hover:text-white transition-all duration-200">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" 
                        class="inline-flex items-center justify-center p-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-700/50 focus:ring-2 focus:ring-indigo-500/50 transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden bg-gray-800/90 backdrop-blur-md border-t border-gray-700/30">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                                  class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700/70 hover:text-white transition-all duration-200">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <div class="py-4 border-t border-gray-700/30">
            <div class="px-4 mb-3">
                <div class="font-medium text-base text-white truncate">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" 
                                      class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700/70 hover:text-white transition-all duration-200">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                                          onclick="event.preventDefault(); this.closest('form').submit();"
                                          class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600/80 hover:text-white transition-all duration-200">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>