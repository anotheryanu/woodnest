<div>
    {{-- Header Navbar --}}
    <x-landing.navbar />

    {{-- Catalog Hero Banner --}}
    <section class="relative bg-forest-950 pt-32 pb-20 overflow-hidden text-white">
        <!-- Subtle Glows & Forest Texture -->
        <div class="absolute inset-0 bg-gradient-to-b from-forest-950 via-forest-900 to-forest-950 opacity-90"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-wood-700/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/3 w-80 h-80 bg-forest-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-forest-900/80 border border-wood-400/40 text-wood-200 text-xs font-semibold tracking-widest uppercase mb-4 shadow-inner">
                <span class="w-2 h-2 rounded-full bg-wood-400 animate-pulse"></span>
                <span>The WoodNest Sanctuary Collection</span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight font-sans text-white mb-4">
                Explore Our Luxury Cabins
            </h1>

            <p class="max-w-2xl mx-auto text-base sm:text-lg text-wood-100/80 font-light leading-relaxed">
                Filter our handpicked mountain chalets, lakeside retreats, and Nordic glass lofts. Each sanctuary is independently verified for ultimate privacy and comfort.
            </p>
        </div>
    </section>

    {{-- Filter & Search Toolbar --}}
    <section class="sticky top-20 z-40 bg-white/95 backdrop-blur-md border-b border-wood-100 shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                <!-- Search Box (3 cols on lg) -->
                <div class="lg:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Search cabin, location, keyword..."
                           aria-label="Search cabins"
                           class="w-full pl-10 pr-9 py-2.5 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-forest-800 focus:border-transparent transition-all shadow-inner" />

                    @if ($search)
                        <button type="button"
                                wire:click="$set('search', '')"
                                aria-label="Clear search"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-400 hover:text-zinc-600 cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    @endif
                </div>

                <!-- Location Filter (2 cols on lg) -->
                <div class="lg:col-span-2">
                    <select wire:model.live="location"
                            aria-label="Filter by location"
                            class="w-full py-2.5 px-3 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 focus:outline-none focus:ring-2 focus:ring-forest-800 transition-all cursor-pointer">
                        <option value="">All Locations</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc }}">{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Guests Filter (2 cols on lg) -->
                <div class="lg:col-span-2">
                    <select wire:model.live="guests"
                            aria-label="Filter by guests"
                            class="w-full py-2.5 px-3 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 focus:outline-none focus:ring-2 focus:ring-forest-800 transition-all cursor-pointer">
                        <option value="">Any Guests</option>
                        <option value="1">1+ Guest</option>
                        <option value="2">2+ Guests (Couples)</option>
                        <option value="4">4+ Guests</option>
                        <option value="6">6+ Guests (Family)</option>
                        <option value="8">8+ Guests (Large Lodge)</option>
                    </select>
                </div>

                <!-- Price Min/Max (2 cols on lg) -->
                <div class="lg:col-span-2 flex items-center gap-1.5">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-[10px] font-semibold text-zinc-400">Rp</span>
                        <input type="number"
                               wire:model.live.debounce.400ms="minPrice"
                               placeholder="Min"
                               aria-label="Minimum price per night"
                               min="0"
                               step="25"
                               class="w-full pl-6 pr-2 py-2.5 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-forest-800" />
                    </div>
                    <span class="text-zinc-400 text-xs font-bold">-</span>
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-[10px] font-semibold text-zinc-400">Rp</span>
                        <input type="number"
                               wire:model.live.debounce.400ms="maxPrice"
                               placeholder="Max"
                               aria-label="Maximum price per night"
                               min="0"
                               step="25"
                               class="w-full pl-6 pr-2 py-2.5 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-forest-800" />
                    </div>
                </div>

                <!-- Rating & Sorting (3 cols on lg) -->
                <div class="lg:col-span-3 flex items-center gap-2">
                    @if ($hasRatings)
                        <select wire:model.live="minRating"
                                aria-label="Filter by minimum rating"
                                class="w-1/2 py-2.5 px-2.5 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 focus:outline-none focus:ring-2 focus:ring-forest-800 transition-all cursor-pointer">
                            <option value="">Any Rating</option>
                            <option value="4.0">4.0+ ★</option>
                            <option value="4.5">4.5+ ★</option>
                            <option value="4.8">4.8+ ★</option>
                        </select>
                    @endif

                    <select wire:model.live="sort"
                            aria-label="Sort cabins"
                            class="{{ $hasRatings ? 'w-1/2' : 'w-full' }} py-2.5 px-3 rounded-xl border border-zinc-200 bg-beige-50/70 focus:bg-white text-sm text-charcoal-900 focus:outline-none focus:ring-2 focus:ring-forest-800 transition-all cursor-pointer">
                        <option value="recommended">Recommended</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        @if ($hasRatings)
                            <option value="rating_desc">Highest Rating</option>
                        @endif
                        <option value="newest">Newest</option>
                    </select>

                    @if ($hasActiveFilters)
                        <button type="button"
                                wire:click="clearFilters"
                                title="Reset all filters"
                                aria-label="Reset all filters"
                                class="p-2.5 rounded-xl border border-wood-200 bg-wood-50 text-wood-700 hover:bg-wood-100 hover:text-wood-900 transition-colors flex-shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Active Date Filter Banner (when dates are selected) --}}
            @if ($checkIn || $checkOut)
                <div class="mt-3 pt-3 border-t border-zinc-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-forest-800">Availability Dates:</span>
                        <input type="date"
                               wire:model.live="checkIn"
                               min="{{ date('Y-m-d') }}"
                               aria-label="Check-in date"
                               class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-beige-50 text-xs text-charcoal-900" />
                        <span class="text-zinc-400">to</span>
                        <input type="date"
                               wire:model.live="checkOut"
                               min="{{ $checkIn ?: date('Y-m-d', strtotime('+1 day')) }}"
                               aria-label="Check-out date"
                               class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-beige-50 text-xs text-charcoal-900" />
                        <button type="button"
                                wire:click="clearDates"
                                class="text-wood-700 hover:text-wood-900 underline cursor-pointer">
                            Clear dates
                        </button>
                    </div>
                    @if ($dateFilterError)
                        <span class="text-red-600 font-medium">{{ $dateFilterError }}</span>
                    @endif
                </div>
            @endif

            <!-- Active Filter Summary & Dynamic Amenity Pills -->
            <div class="mt-3 pt-3 border-t border-zinc-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                <!-- Dynamic Amenity Pills from Database -->
                <div class="flex flex-wrap items-center gap-1.5 py-0.5">
                    <span class="text-zinc-500 font-medium mr-1">Amenities:</span>
                    <button type="button"
                            wire:click="clearAmenities"
                            class="px-2.5 py-1 rounded-full transition-colors cursor-pointer {{ count($selectedAmenities) === 0 ? 'bg-forest-900 text-white font-semibold' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200' }}">
                        All
                    </button>
                    @foreach ($amenitiesList as $amenityItem)
                        @php $isSelected = in_array($amenityItem->slug, $selectedAmenities, true); @endphp
                        <button type="button"
                                wire:key="amenity-filter-{{ $amenityItem->id }}"
                                wire:click="toggleAmenity('{{ $amenityItem->slug }}')"
                                class="px-2.5 py-1 rounded-full transition-colors cursor-pointer {{ $isSelected ? 'bg-forest-900 text-white font-semibold shadow-sm' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200' }}">
                            {{ $amenityItem->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Result Counter & Loading Indicator -->
                <div class="text-zinc-500 flex-shrink-0">
                    <span wire:loading.remove>Showing <strong class="text-charcoal-900 font-semibold">{{ $totalCount }}</strong> luxury {{ Str::plural('cabin', $totalCount) }}</span>
                    <span wire:loading class="text-forest-700 font-medium inline-flex items-center gap-1.5">
                        <svg class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Updating results...
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Cabins Catalog Grid Section --}}
    <main class="py-12 sm:py-16 bg-beige-50 min-h-[50vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" wire:loading.class="opacity-50 pointer-events-none transition-opacity duration-200">
            @if ($cabins->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-9">
                    @foreach ($cabins as $cabin)
                        @php
                            $coverImage = $cabin->featured_image ?: $cabin->images->first()?->image_url;
                        @endphp
                        <article wire:key="cabin-{{ $cabin->id }}"
                                 class="bg-white rounded-2xl overflow-hidden border border-wood-100 shadow-sm hover:shadow-xl hover:border-wood-300 transition-all duration-300 flex flex-col group transform hover:-translate-y-1">

                            <!-- Image Container -->
                            <a href="{{ route('cabins.show', $cabin->slug) }}" class="relative h-64 sm:h-72 w-full overflow-hidden bg-forest-950 block">
                                @if ($coverImage)
                                    <img src="{{ $coverImage }}"
                                         alt="{{ $cabin->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                                         loading="lazy" />
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-forest-900 to-forest-950 text-wood-300/70">
                                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                        <span class="text-xs uppercase tracking-widest font-medium">WoodNest Sanctuary</span>
                                    </div>
                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80"></div>

                                <!-- Top Badges -->
                                <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                                    @if ($cabin->is_featured)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-forest-950/85 text-wood-100 backdrop-blur-md border border-wood-400/30 shadow">
                                            Featured
                                        </span>
                                    @else
                                        <span></span>
                                    @endif

                                    <!-- Rating Pill -->
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 text-charcoal-900 shadow backdrop-blur-sm">
                                        <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        @if ($cabin->reviews_count > 0)
                                            <span>{{ number_format((float) $cabin->rating_cache, 2) }}</span>
                                            <span class="text-zinc-500 font-normal">({{ $cabin->reviews_count }})</span>
                                        @else
                                            <span>New</span>
                                        @endif
                                    </span>
                                </div>

                                <!-- Price Overlay -->
                                <div class="absolute bottom-4 left-4 text-white">
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-2xl sm:text-3xl font-extrabold tracking-tight font-sans">{{ \App\Support\Money::format($cabin->price_per_night) }}</span>
                                        <span class="text-xs sm:text-sm text-wood-200 font-medium">/ night</span>
                                    </div>
                                </div>
                            </a>

                            <!-- Card Body -->
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <!-- Location -->
                                    <div class="flex items-center gap-1.5 text-xs text-wood-700 font-medium mb-1.5">
                                        <svg class="w-4 h-4 text-wood-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>{{ $cabin->location }}</span>
                                    </div>

                                    <!-- Cabin Title -->
                                    <h2 class="text-xl font-bold text-charcoal-900 group-hover:text-forest-800 transition-colors font-sans mb-2">
                                        <a href="{{ route('cabins.show', $cabin->slug) }}">
                                            {{ $cabin->name }}
                                        </a>
                                    </h2>

                                    <!-- Short Description -->
                                    <p class="text-xs text-zinc-600 line-clamp-2 mb-4 leading-relaxed font-light">
                                        {{ $cabin->short_description ?: Str::limit($cabin->description, 110) }}
                                    </p>

                                    <!-- Meta Info -->
                                    <div class="flex items-center gap-3 text-xs text-zinc-500 mb-4 pb-4 border-b border-zinc-100">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            Up to {{ $cabin->max_guests }} guests
                                        </span>
                                        <span>•</span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                            </svg>
                                            {{ $cabin->bedrooms }} {{ Str::plural('bedroom', $cabin->bedrooms) }}
                                        </span>
                                        <span>•</span>
                                        <span class="flex items-center gap-1">
                                            {{ (float) $cabin->bathrooms }} {{ Str::plural('bath', (float) $cabin->bathrooms) }}
                                        </span>
                                    </div>

                                    <!-- Top Amenities Badges -->
                                    <div class="flex flex-wrap gap-1.5 mb-6">
                                        @foreach ($cabin->amenities->take(3) as $amenity)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-beige-100 text-forest-900 border border-beige-200">
                                                {{ $amenity->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- CTA Action -->
                                <div class="pt-2">
                                    <a href="{{ route('cabins.show', $cabin->slug) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-forest-900 hover:bg-forest-800 active:bg-forest-950 transition-colors shadow group/btn">
                                        <span>View Sanctuary</span>
                                        <svg class="w-4 h-4 text-wood-300 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="mt-12 pt-8 border-t border-zinc-200">
                    {{ $cabins->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="max-w-md mx-auto text-center py-16 px-4">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-wood-100 flex items-center justify-center text-wood-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-charcoal-900 mb-2 font-sans">
                        No Cabins Match Your Search
                    </h3>

                    <p class="text-sm text-zinc-500 mb-6 font-light">
                        We couldn't find any luxury cabins matching your current filters. Try relaxing your price range, guest count, or clearing search keywords.
                    </p>

                    <button type="button"
                            wire:click="clearFilters"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-forest-900 hover:bg-forest-800 transition-colors shadow cursor-pointer">
                        <svg class="w-4 h-4 text-wood-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Reset All Filters</span>
                    </button>
                </div>
            @endif
        </div>
    </main>

    {{-- Footer --}}
    <x-landing.footer />
</div>
