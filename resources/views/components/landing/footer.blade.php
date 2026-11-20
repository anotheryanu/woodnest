<footer id="contact" class="bg-forest-950 text-wood-100 border-t border-forest-900/80 pt-16 pb-12 scroll-mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 mb-16">
            <!-- Brand Column (span 2) -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-wood-700/80 group-hover:bg-wood-600 transition-colors flex items-center justify-center border border-wood-400/30">
                        <x-app-logo-icon class="size-6 text-wood-100" />
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-bold tracking-tight text-white font-sans">WoodNest</span>
                        <span class="text-[10px] uppercase tracking-widest text-wood-300 -mt-1 font-medium">Luxury Cabins</span>
                    </div>
                </a>

                <p class="text-sm text-wood-200/75 leading-relaxed font-light max-w-sm">
                    WoodNest curates secluded luxury cabins surrounded by untouched nature. Experience world-class architecture, uninterrupted serenity, and bespoke comfort.
                </p>

                <!-- Social Icons -->
                <div class="flex items-center gap-3 pt-2">
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-lg bg-forest-900/80 hover:bg-wood-700 hover:text-white text-wood-300 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.13-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" aria-label="Pinterest" class="w-9 h-9 rounded-lg bg-forest-900/80 hover:bg-wood-700 hover:text-white text-wood-300 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.372-12 12 0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345-.09.375-.291 1.199-.332 1.357-.053.211-.174.268-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146 1.124.347 2.317.535 3.554.535 6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-lg bg-forest-900/80 hover:bg-wood-700 hover:text-white text-wood-300 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Explore Cabins -->
            <div class="space-y-3">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider font-sans">Explore</h4>
                <ul class="space-y-2 text-sm text-wood-200/80">
                    <li><a href="#cabins" class="hover:text-wood-300 transition-colors">All Mountain Cabins</a></li>
                    <li><a href="#cabins" class="hover:text-wood-300 transition-colors">Lakeside Havens</a></li>
                    <li><a href="#cabins" class="hover:text-wood-300 transition-colors">Nordic Glass Lofts</a></li>
                    <li><a href="#cabins" class="hover:text-wood-300 transition-colors">Couples Sanctuaries</a></li>
                    <li><a href="#cabins" class="hover:text-wood-300 transition-colors">Family & Group Lodges</a></li>
                </ul>
            </div>

            <!-- Col 3: About & Company -->
            <div class="space-y-3">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider font-sans">Company</h4>
                <ul class="space-y-2 text-sm text-wood-200/80">
                    <li><a href="#why-woodnest" class="hover:text-wood-300 transition-colors">About WoodNest</a></li>
                    <li><a href="#why-woodnest" class="hover:text-wood-300 transition-colors">Our Philosophy</a></li>
                    <li><a href="#" class="hover:text-wood-300 transition-colors">Sustainability Pledge</a></li>
                    <li><a href="#" class="hover:text-wood-300 transition-colors">Host a Luxury Cabin</a></li>
                    <li><a href="#" class="hover:text-wood-300 transition-colors">Press & Media</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact & Concierge -->
            <div class="space-y-3">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider font-sans">Concierge</h4>
                <div class="space-y-2.5 text-sm text-wood-200/80">
                    <p class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-wood-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>concierge@woodnest.com</span>
                    </p>
                    <p class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-wood-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+1 (800) 555-WOOD</span>
                    </p>
                    <p class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-wood-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>24/7 Dedicated Support</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Copyright Bottom Bar -->
        <div class="pt-8 border-t border-forest-900/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-wood-300/60 font-light">
            <p>&copy; {{ date('Y') }} WoodNest – Luxury Cabin Booking Platform. All rights reserved.</p>
            <div class="flex items-center space-x-6">
                <a href="#" class="hover:text-wood-200 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-wood-200 transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-wood-200 transition-colors">Cookie Preferences</a>
            </div>
        </div>
    </div>
</footer>
