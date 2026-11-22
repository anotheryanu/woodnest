<nav x-data="{ mobileMenuOpen: false, scrolled: false }"
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="{ 'bg-forest-950/90 backdrop-blur-md shadow-lg border-forest-800/50': scrolled, 'bg-forest-950/60 backdrop-blur-sm border-forest-900/30': !scrolled }"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-wood-300 rounded-lg p-1">
                <div class="w-10 h-10 rounded-xl bg-wood-700/80 group-hover:bg-wood-600 transition-colors flex items-center justify-center border border-wood-400/30 shadow-md">
                    <x-app-logo-icon class="size-6 text-wood-100" />
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-bold tracking-tight text-white group-hover:text-wood-200 transition-colors font-sans">WoodNest</span>
                    <span class="text-[10px] uppercase tracking-widest text-wood-300 -mt-1 font-medium">Luxury Cabins</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-md text-sm font-medium text-wood-100 hover:text-white hover:bg-forest-900/60 transition-colors">Home</a>
                <a href="{{ url('/cabins') }}" class="px-3 py-2 rounded-md text-sm font-medium text-wood-200 hover:text-white hover:bg-forest-900/60 transition-colors {{ request()->is('cabins*') ? 'text-white bg-forest-900/70 border border-forest-700/50' : '' }}">Explore Cabins</a>
                <a href="{{ route('home') }}#about" class="px-3 py-2 rounded-md text-sm font-medium text-wood-200 hover:text-white hover:bg-forest-900/60 transition-colors">About</a>
                <a href="{{ route('home') }}#contact" class="px-3 py-2 rounded-md text-sm font-medium text-wood-200 hover:text-white hover:bg-forest-900/60 transition-colors">Contact</a>
            </div>

            <!-- Auth Buttons (Desktop) -->
            <div class="hidden md:flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-wood-200 hover:text-white hover:bg-forest-900/60 transition-colors {{ request()->is('bookings*') ? 'text-white bg-forest-900/70 border border-forest-700/50' : '' }}">
                            My Bookings
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-forest-800 hover:bg-forest-700 border border-forest-600/50 shadow-sm transition-all duration-200">
                            <span>Dashboard</span>
                            <svg class="w-4 h-4 text-wood-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-wood-200 hover:text-white hover:bg-forest-900/50 transition-colors">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-wood-950 bg-wood-300 hover:bg-wood-200 transition-colors shadow-md shadow-wood-900/20 font-semibold">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex md:hidden items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        aria-label="Toggle navigation menu"
                        class="p-2 rounded-lg text-wood-200 hover:text-white hover:bg-forest-900 focus:outline-none focus:ring-2 focus:ring-wood-400">
                    <svg class="h-6 w-6" :class="{ 'hidden': mobileMenuOpen, 'block': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6" :class="{ 'block': mobileMenuOpen, 'hidden': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-forest-950/95 border-b border-forest-800/80 px-4 pt-3 pb-6 space-y-3"
         style="display: none;">
        <div class="flex flex-col space-y-1">
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}" class="px-3 py-2 rounded-md text-base font-medium text-wood-100 hover:bg-forest-900">Home</a>
            <a @click="mobileMenuOpen = false" href="{{ url('/cabins') }}" class="px-3 py-2 rounded-md text-base font-medium text-wood-200 hover:bg-forest-900">Explore Cabins</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#about" class="px-3 py-2 rounded-md text-base font-medium text-wood-200 hover:bg-forest-900">About</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#contact" class="px-3 py-2 rounded-md text-base font-medium text-wood-200 hover:bg-forest-900">Contact</a>
        </div>

        <div class="pt-4 border-t border-forest-800/60 flex flex-col gap-2">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('bookings.index') }}" class="w-full text-center py-2.5 px-4 rounded-lg text-sm font-semibold text-wood-950 bg-wood-300 hover:bg-wood-200 shadow">
                        My Bookings
                    </a>
                    <a href="{{ route('dashboard') }}" class="w-full text-center py-2.5 px-4 rounded-lg text-sm font-semibold text-white bg-forest-800 hover:bg-forest-700 border border-forest-600/50">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 px-4 rounded-lg text-sm font-medium text-wood-200 hover:text-white bg-forest-900/60">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="w-full text-center py-2.5 px-4 rounded-lg text-sm font-semibold text-wood-950 bg-wood-300 hover:bg-wood-200 shadow">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</nav>
