<section id="home" class="relative min-h-screen flex items-center justify-center pt-20 pb-28 md:pb-36 overflow-hidden">
    <!-- Hero Background Image with Natural Forest Cabin -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=2400&q=85"
             alt="Luxury Cabin in Forest"
             class="w-full h-full object-cover object-center scale-105 transform motion-safe:animate-[pulse_10s_ease-in-out_infinite]"
             loading="eager" />
        <!-- Multi-layered Luxury Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/60 to-forest-950/80 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-radial from-transparent via-forest-950/40 to-forest-950/90"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-6">
        <!-- Luxury Pill Tag -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-forest-900/80 border border-wood-400/40 text-wood-200 text-xs sm:text-sm font-medium tracking-wide backdrop-blur-md mb-8 shadow-inner">
            <span class="w-2 h-2 rounded-full bg-wood-400 animate-ping"></span>
            <span>Handpicked Mountain & Forest Sanctuaries</span>
        </div>

        <!-- Main Headline -->
        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-[1.1] mb-6 font-sans drop-shadow-md">
            Escape to Nature, <br class="hidden sm:inline" />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-wood-200 via-wood-300 to-wood-100">
                Stay in Comfort.
            </span>
        </h1>

        <!-- Subheadline / Description -->
        <p class="max-w-2xl mx-auto text-lg sm:text-xl text-wood-100/90 leading-relaxed font-light mb-10 drop-shadow">
            Discover handpicked luxury cabins nestled in breathtaking forests. Unplug from the chaos and reconnect with serenity without compromising on world-class comfort.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-5">
            <a href="#cabins"
               class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-xl text-base font-semibold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 shadow-xl shadow-wood-900/30 transform hover:-translate-y-0.5 transition-all duration-200">
                <span>Explore Cabins</span>
                <svg class="ml-2 w-5 h-5 text-wood-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>

            <a href="#why-woodnest"
               class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-xl text-base font-medium text-wood-100 bg-forest-900/70 hover:bg-forest-800/80 border border-forest-700/60 backdrop-blur-md transition-all duration-200">
                <span>Why WoodNest</span>
            </a>
        </div>

        <!-- Trust Badges -->
        <div class="mt-14 pt-8 border-t border-forest-800/60 max-w-3xl mx-auto grid grid-cols-3 gap-4 text-center">
            <div class="flex flex-col items-center">
                <span class="text-2xl sm:text-3xl font-bold text-white font-sans">150+</span>
                <span class="text-xs sm:text-sm text-wood-200/80 mt-1">Curated Cabins</span>
            </div>
            <div class="flex flex-col items-center border-x border-forest-800/60">
                <span class="text-2xl sm:text-3xl font-bold text-wood-300 font-sans">4.98★</span>
                <span class="text-xs sm:text-sm text-wood-200/80 mt-1">Guest Satisfaction</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="text-2xl sm:text-3xl font-bold text-white font-sans">100%</span>
                <span class="text-xs sm:text-sm text-wood-200/80 mt-1">Verified Privacy</span>
            </div>
        </div>
    </div>
</section>
