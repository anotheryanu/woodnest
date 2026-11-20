<section class="relative z-20 -mt-16 sm:-mt-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-forest-950/20 border border-wood-200/60 p-4 sm:p-6 lg:p-7">
        <form onsubmit="event.preventDefault(); document.getElementById('cabins').scrollIntoView({ behavior: 'smooth' });"
              class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">

            <!-- Check-In Input -->
            <div class="relative bg-beige-50/80 hover:bg-beige-50 rounded-xl p-3 border border-beige-200 transition-colors group">
                <label for="check-in-date" class="block text-xs font-semibold text-wood-700 uppercase tracking-wider mb-1">
                    Check-in
                </label>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-wood-500 group-hover:text-wood-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <input type="date"
                           id="check-in-date"
                           name="check_in"
                           value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full bg-transparent border-0 p-0 text-sm font-medium text-charcoal-900 focus:ring-0 focus:outline-none cursor-pointer" />
                </div>
            </div>

            <!-- Check-Out Input -->
            <div class="relative bg-beige-50/80 hover:bg-beige-50 rounded-xl p-3 border border-beige-200 transition-colors group">
                <label for="check-out-date" class="block text-xs font-semibold text-wood-700 uppercase tracking-wider mb-1">
                    Check-out
                </label>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-wood-500 group-hover:text-wood-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <input type="date"
                           id="check-out-date"
                           name="check_out"
                           value="{{ date('Y-m-d', strtotime('+6 days')) }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full bg-transparent border-0 p-0 text-sm font-medium text-charcoal-900 focus:ring-0 focus:outline-none cursor-pointer" />
                </div>
            </div>

            <!-- Guests Selection -->
            <div class="relative bg-beige-50/80 hover:bg-beige-50 rounded-xl p-3 border border-beige-200 transition-colors group">
                <label for="guests-count" class="block text-xs font-semibold text-wood-700 uppercase tracking-wider mb-1">
                    Guests
                </label>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-wood-500 group-hover:text-wood-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <select id="guests-count"
                            name="guests"
                            class="w-full bg-transparent border-0 p-0 text-sm font-medium text-charcoal-900 focus:ring-0 focus:outline-none cursor-pointer">
                        <option value="1">1 Guest (Solo Retreat)</option>
                        <option value="2" selected>2 Guests (Couples Escape)</option>
                        <option value="4">4 Guests (Small Group)</option>
                        <option value="6">6+ Guests (Family Lodge)</option>
                    </select>
                </div>
            </div>

            <!-- Search Button -->
            <div class="md:h-full flex items-end">
                <button type="submit"
                        class="w-full h-[52px] inline-flex items-center justify-center gap-2 px-6 rounded-xl font-semibold text-white bg-forest-900 hover:bg-forest-800 active:bg-forest-950 shadow-lg shadow-forest-900/25 transition-all duration-200 cursor-pointer group">
                    <svg class="w-5 h-5 text-wood-300 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Search Availability</span>
                </button>
            </div>
        </form>
    </div>
</section>
