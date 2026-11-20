<x-layouts::landing :title="$cabin->name . ' – Luxury Cabin Sanctuary'">
    {{-- Navbar --}}
    <x-landing.navbar />

    <main class="pt-24 pb-20 bg-beige-50" x-data="{ activeImage: '{{ $cabin->featured_image }}' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Breadcrumb Navigation --}}
            <nav class="flex items-center gap-2 text-xs text-zinc-500 py-4 font-light">
                <a href="{{ route('home') }}" class="hover:text-forest-900 transition-colors">Home</a>
                <span>/</span>
                <a href="{{ url('/cabins') }}" class="hover:text-forest-900 transition-colors">Cabins</a>
                <span>/</span>
                <span class="text-charcoal-900 font-medium truncate max-w-xs">{{ $cabin->name }}</span>
            </nav>

            {{-- Title Header Section --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if ($cabin->is_featured)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-forest-900 text-wood-100">
                                Featured Sanctuary
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-charcoal-900 border border-zinc-200">
                            <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span>{{ number_format($cabin->rating_cache > 0 ? $cabin->rating_cache : 5.0, 2) }}</span>
                            <span class="text-zinc-500 font-normal">({{ $cabin->reviews_count }} verified {{ Str::plural('review', $cabin->reviews_count) }})</span>
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-charcoal-900 tracking-tight font-sans">
                        {{ $cabin->name }}
                    </h1>

                    <p class="mt-2 flex items-center gap-1.5 text-sm text-wood-700 font-medium">
                        <svg class="w-4 h-4 text-wood-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $cabin->address ?: $cabin->location }}</span>
                    </p>
                </div>

                {{-- Price Callout --}}
                <div class="flex items-baseline gap-2 bg-white px-5 py-3 rounded-2xl border border-wood-100 shadow-sm">
                    <span class="text-3xl font-extrabold text-forest-900 font-sans">${{ number_format($cabin->price_per_night, 0) }}</span>
                    <span class="text-sm text-zinc-500">/ night</span>
                </div>
            </div>

            {{-- Photo Gallery Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4 rounded-3xl overflow-hidden mb-12 shadow-md">
                <!-- Main Featured Photo (2 cols on md) -->
                <div class="md:col-span-2 relative h-72 sm:h-96 md:h-[480px] bg-forest-950 overflow-hidden">
                    <img :src="activeImage"
                         src="{{ $cabin->featured_image }}"
                         alt="{{ $cabin->name }}"
                         class="w-full h-full object-cover transition-all duration-500" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                </div>

                <!-- Side Gallery Thumbnails (1 col on md) -->
                <div class="flex md:flex-col gap-3 sm:gap-4 h-auto md:h-[480px]">
                    @forelse ($cabin->images->take(2) as $image)
                        <div @click="activeImage = '{{ $image->image_url }}'"
                             class="flex-1 relative h-36 sm:h-44 md:h-full overflow-hidden bg-forest-950 cursor-pointer group">
                            <img src="{{ $image->image_url }}"
                                 alt="{{ $image->caption ?: $cabin->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                        </div>
                    @empty
                        <div class="flex-1 relative h-44 md:h-full overflow-hidden bg-forest-950">
                            <img src="{{ $cabin->featured_image }}"
                                 alt="{{ $cabin->name }}"
                                 class="w-full h-full object-cover" />
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- 2-Column Content Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                
                {{-- Left Content Column (8 cols) --}}
                <div class="lg:col-span-8 space-y-10">

                    <!-- Capacity & Room Specs Strip -->
                    <div class="bg-white rounded-2xl p-6 border border-zinc-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-forest-900/10 flex items-center justify-center text-forest-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs text-zinc-400 uppercase font-semibold">Capacity</span>
                                <span class="text-sm font-bold text-charcoal-900">Up to {{ $cabin->max_guests }} Guests</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-wood-700/10 flex items-center justify-center text-wood-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs text-zinc-400 uppercase font-semibold">Bedrooms</span>
                                <span class="text-sm font-bold text-charcoal-900">{{ $cabin->bedrooms }} Bedrooms</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-forest-900/10 flex items-center justify-center text-forest-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs text-zinc-400 uppercase font-semibold">Beds</span>
                                <span class="text-sm font-bold text-charcoal-900">{{ $cabin->beds }} Beds</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-wood-700/10 flex items-center justify-center text-wood-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs text-zinc-400 uppercase font-semibold">Baths</span>
                                <span class="text-sm font-bold text-charcoal-900">{{ (float) $cabin->bathrooms }} Bathrooms</span>
                            </div>
                        </div>
                    </div>

                    <!-- Luxury Highlights -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-zinc-200/80 flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-lg bg-wood-100 text-wood-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-charcoal-900 font-sans">Self Smart Check-In</h4>
                                <p class="text-xs text-zinc-500 mt-0.5 font-light">Keyless entry via secure digital keypad pin.</p>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-zinc-200/80 flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-lg bg-wood-100 text-wood-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-charcoal-900 font-sans">Pristine Hygiene</h4>
                                <p class="text-xs text-zinc-500 mt-0.5 font-light">Hospital-grade cleaning before every guest arrival.</p>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-zinc-200/80 flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-lg bg-wood-100 text-wood-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-charcoal-900 font-sans">100% Forest Seclusion</h4>
                                <p class="text-xs text-zinc-500 mt-0.5 font-light">Zero neighboring buildings within sight.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sanctuary Description -->
                    <div class="bg-white rounded-3xl p-8 border border-zinc-200/80 shadow-sm space-y-4">
                        <h3 class="text-2xl font-bold text-charcoal-900 font-sans">
                            About This Sanctuary
                        </h3>
                        <div class="text-zinc-600 text-base leading-relaxed font-light space-y-4">
                            <p>{{ $cabin->description }}</p>
                            @if ($cabin->short_description)
                                <p class="italic text-wood-800 bg-wood-50 p-4 rounded-xl border border-wood-200 font-normal">
                                    "{{ $cabin->short_description }}"
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Amenities Section -->
                    <div class="bg-white rounded-3xl p-8 border border-zinc-200/80 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-2xl font-bold text-charcoal-900 font-sans">
                                    What This Place Offers
                                </h3>
                                <p class="text-xs text-zinc-500 mt-1">Curated luxury amenities included in your stay</p>
                            </div>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-forest-900/10 text-forest-800">
                                {{ $cabin->amenities->count() }} Amenities
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($cabin->amenities as $amenity)
                                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-beige-50/70 border border-beige-200/60">
                                    <div class="w-8 h-8 rounded-lg bg-forest-900 text-wood-200 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-charcoal-900">{{ $amenity->name }}</span>
                                        @if ($amenity->category)
                                            <span class="text-[10px] uppercase tracking-wider text-wood-600 font-medium">{{ $amenity->category }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Verified Reviews Section -->
                    <div class="bg-white rounded-3xl p-8 border border-zinc-200/80 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-100">
                            <div>
                                <h3 class="text-2xl font-bold text-charcoal-900 font-sans flex items-center gap-2">
                                    <span>Verified Guest Reviews</span>
                                    <span class="text-amber-500">★</span>
                                    <span>{{ number_format($cabin->rating_cache > 0 ? $cabin->rating_cache : 5.0, 2) }}</span>
                                </h3>
                                <p class="text-xs text-zinc-500 mt-1">Authentic experiences from completed bookings</p>
                            </div>
                        </div>

                        <!-- Rating Sub-Categories -->
                        <div class="grid grid-cols-3 gap-4 my-6 py-4 bg-beige-50 rounded-2xl p-4 text-center">
                            <div>
                                <span class="block text-xl font-bold text-forest-900">5.0</span>
                                <span class="text-xs text-zinc-500">Cleanliness</span>
                            </div>
                            <div class="border-x border-zinc-200">
                                <span class="block text-xl font-bold text-forest-900">5.0</span>
                                <span class="text-xs text-zinc-500">Comfort</span>
                            </div>
                            <div>
                                <span class="block text-xl font-bold text-forest-900">4.9</span>
                                <span class="text-xs text-zinc-500">Location</span>
                            </div>
                        </div>

                        <!-- Reviews List -->
                        <div class="space-y-6">
                            @forelse ($cabin->reviews as $review)
                                <div class="border-b border-zinc-100 pb-6 last:border-b-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-wood-700 text-wood-100 font-bold flex items-center justify-center text-sm shadow">
                                                {{ $review->user ? Str::substr($review->user->name, 0, 1) : 'G' }}
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-charcoal-900">{{ $review->user->name ?? 'Verified Guest' }}</h4>
                                                <span class="text-xs text-zinc-400">{{ $review->created_at ? $review->created_at->format('F Y') : 'Recent stay' }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center text-amber-500 text-xs">
                                            @for ($i = 0; $i < $review->rating; $i++)
                                                ★
                                            @endfor
                                        </div>
                                    </div>

                                    <p class="text-sm text-zinc-600 leading-relaxed font-light">
                                        {{ $review->comment }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-sm text-zinc-500 italic py-4">
                                    No public reviews yet for this cabin. Be the first to experience this sanctuary!
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Right Sticky Booking Widget Column (4 cols) --}}
                <div class="lg:col-span-4 sticky top-28">
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-wood-200/80 shadow-xl shadow-forest-950/5">
                        
                        <!-- Header Price Inside Widget -->
                        <div class="flex items-baseline justify-between pb-6 border-b border-zinc-100">
                            <div>
                                <span class="text-3xl font-extrabold text-charcoal-900 font-sans">${{ number_format($cabin->price_per_night, 0) }}</span>
                                <span class="text-sm text-zinc-500">/ night</span>
                            </div>
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-charcoal-900">
                                <span class="text-amber-500">★</span>
                                <span>{{ number_format($cabin->rating_cache > 0 ? $cabin->rating_cache : 5.0, 2) }}</span>
                            </span>
                        </div>

                        <!-- Date & Guest Selector Box -->
                        <div class="my-6 rounded-2xl border border-zinc-200 overflow-hidden divide-y divide-zinc-200 bg-beige-50/60">
                            <div class="grid grid-cols-2 divide-x divide-zinc-200">
                                <div class="p-3">
                                    <label class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Check-in</label>
                                    <input type="date"
                                           value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                                           min="{{ date('Y-m-d') }}"
                                           class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer" />
                                </div>
                                <div class="p-3">
                                    <label class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Check-out</label>
                                    <input type="date"
                                           value="{{ date('Y-m-d', strtotime('+6 days')) }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                           class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer" />
                                </div>
                            </div>
                            <div class="p-3">
                                <label class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Guests</label>
                                <select class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer">
                                    @for ($g = 1; $g <= $cabin->max_guests; $g++)
                                        <option value="{{ $g }}" {{ $g == 2 ? 'selected' : '' }}>
                                            {{ $g }} {{ Str::plural('Guest', $g) }} (Max {{ $cabin->max_guests }})
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Cost Summary Table -->
                        @php
                            $sampleNights = 3;
                            $nightlyTotal = $cabin->price_per_night * $sampleNights;
                            $cleaningFee = $cabin->cleaning_fee;
                            $serviceFee = 45.00;
                            $grandTotal = $nightlyTotal + $cleaningFee + $serviceFee;
                        @endphp
                        <div class="space-y-3 text-xs text-zinc-600 mb-6">
                            <div class="flex justify-between">
                                <span class="underline decoration-dotted">${{ number_format($cabin->price_per_night, 0) }} x {{ $sampleNights }} nights</span>
                                <span class="font-semibold text-charcoal-900">${{ number_format($nightlyTotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="underline decoration-dotted">Cleaning fee</span>
                                <span class="font-semibold text-charcoal-900">${{ number_format($cleaningFee, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="underline decoration-dotted">WoodNest concierge fee</span>
                                <span class="font-semibold text-charcoal-900">${{ number_format($serviceFee, 2) }}</span>
                            </div>
                            <div class="pt-3 border-t border-zinc-200 flex justify-between text-sm font-bold text-forest-900">
                                <span>Estimated Total</span>
                                <span>${{ number_format($grandTotal, 2) }}</span>
                            </div>
                        </div>

                        <!-- Primary CTA Button -->
                        <button type="button"
                                onclick="alert('Ready for Tahap 5: Sistem Booking! Data cabin ' + '{{ addslashes($cabin->name) }}' + ' siap diproses.');"
                                class="w-full py-4 px-6 rounded-2xl font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 active:scale-[0.99] transition-all shadow-lg shadow-wood-900/15 cursor-pointer text-center block">
                            Reserve Sanctuary
                        </button>

                        <p class="text-center text-[11px] text-zinc-400 mt-3 font-light">
                            You won't be charged until booking confirmation.
                        </p>

                        <!-- Reassurance Badges -->
                        <div class="mt-6 pt-5 border-t border-zinc-100 space-y-2 text-xs text-zinc-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-forest-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Free cancellation up to 48 hours</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-forest-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Instant contactless check-in</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Similar Cabins Recommendations --}}
            @if ($similarCabins->count() > 0)
                <div class="mt-24 pt-12 border-t border-zinc-200">
                    <div class="flex items-end justify-between mb-8">
                        <div>
                            <span class="text-xs font-bold text-forest-700 uppercase tracking-widest">More Escapes</span>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-charcoal-900 font-sans mt-1">
                                Similar Luxury Sanctuaries
                            </h3>
                        </div>
                        <a href="{{ url('/cabins') }}" class="text-sm font-semibold text-forest-800 hover:text-wood-700 transition-colors">
                            View All &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($similarCabins as $sim)
                            <a href="{{ route('cabins.show', $sim->slug) }}"
                               class="bg-white rounded-2xl overflow-hidden border border-wood-100 shadow-sm hover:shadow-md transition-all group block">
                                <div class="relative h-48 bg-forest-950 overflow-hidden">
                                    <img src="{{ $sim->featured_image }}"
                                         alt="{{ $sim->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                                    <div class="absolute bottom-3 left-3 text-white">
                                        <span class="text-lg font-bold">${{ number_format($sim->price_per_night, 0) }}</span>
                                        <span class="text-xs text-wood-200">/ night</span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h4 class="font-bold text-charcoal-900 group-hover:text-forest-800 transition-colors text-base truncate font-sans">
                                        {{ $sim->name }}
                                    </h4>
                                    <p class="text-xs text-zinc-500 mt-1">{{ $sim->location }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </main>

    {{-- Footer --}}
    <x-landing.footer />
</x-layouts::landing>
