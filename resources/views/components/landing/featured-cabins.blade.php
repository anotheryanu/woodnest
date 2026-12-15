@php
use App\Models\Cabin;

try {
    $featuredCabins = Cabin::active()->featured()->with(['amenities', 'images'])->take(3)->get();
    if ($featuredCabins->isEmpty()) {
        $featuredCabins = Cabin::active()->with(['amenities', 'images'])->take(3)->get();
    }
} catch (\Throwable $e) {
    $featuredCabins = collect();
}
@endphp

<section id="cabins" class="py-24 sm:py-32 bg-beige-50 scroll-mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-bold text-forest-700 uppercase tracking-widest mb-3">
                    <span class="w-2.5 h-0.5 bg-wood-500"></span>
                    <span>Handcrafted Retreats</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-charcoal-900 tracking-tight font-sans">
                    Featured Luxury Cabins
                </h2>
                <p class="mt-4 text-base sm:text-lg text-zinc-600 max-w-2xl font-normal">
                    Each property is carefully verified for seclusion, architectural elegance, and immersive connection with nature.
                </p>
            </div>

            <div class="flex-shrink-0">
                <a href="{{ route('cabins.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-forest-800 hover:text-wood-600 transition-colors group">
                    <span>Explore All Cabins</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Cabin Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
            @forelse ($featuredCabins as $cabin)
                @php
                    $coverImage = $cabin->featured_image ?: $cabin->images->first()?->image_url;
                @endphp
                <article class="bg-white rounded-2xl overflow-hidden border border-wood-100 shadow-md hover:shadow-2xl hover:border-wood-300 transition-all duration-300 flex flex-col group transform hover:-translate-y-1">
                    <!-- Cabin Image Container -->
                    <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-forest-950">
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
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80"></div>

                        <!-- Top Badges -->
                        <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-forest-950/85 text-wood-100 backdrop-blur-md border border-wood-400/30 shadow">
                                Luxury Featured
                            </span>
                            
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

                        <!-- Price Overlay Bottom Left -->
                        <div class="absolute bottom-4 left-4 text-white">
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight font-sans">{{ \App\Support\Money::format($cabin->price_per_night) }}</span>
                                <span class="text-xs sm:text-sm text-wood-200 font-medium">/ night</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cabin Details Content -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Location -->
                            <div class="flex items-center gap-1.5 text-xs text-wood-700 font-medium mb-1.5">
                                <svg class="w-4 h-4 text-wood-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $cabin->location }}</span>
                            </div>

                            <!-- Cabin Title -->
                            <h3 class="text-xl font-bold text-charcoal-900 group-hover:text-forest-800 transition-colors font-sans mb-3 line-clamp-1">
                                <a href="{{ route('cabins.show', $cabin->slug) }}">
                                    {{ $cabin->name }}
                                </a>
                            </h3>

                            <!-- Guest & Bedroom Meta -->
                            <div class="flex items-center gap-4 text-xs text-zinc-500 mb-4 pb-4 border-b border-zinc-100">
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
                                    {{ $cabin->bedrooms }} Bedrooms
                                </span>
                            </div>

                            <!-- Amenities Tags -->
                            <div class="flex flex-wrap gap-1.5 mb-6">
                                @foreach ($cabin->amenities->take(3) as $amenity)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-beige-100/80 text-forest-900 border border-beige-200">
                                        {{ $amenity->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="pt-2">
                            <a href="{{ route('cabins.show', $cabin->slug) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-forest-900 hover:bg-forest-800 active:bg-forest-950 transition-colors shadow group/btn">
                                <span>View Details</span>
                                <svg class="w-4 h-4 text-wood-300 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-zinc-500">
                    No cabins are available right now. Please check back soon.
                </div>
            @endforelse
        </div>
    </div>
</section>
