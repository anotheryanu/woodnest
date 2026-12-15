<x-layouts::landing title="Your Account – WoodNest">
    <x-landing.navbar />

    <main class="bg-beige-50 pt-28 pb-20 min-h-[70vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-widest text-wood-700 mb-1">Guest Portal</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-charcoal-900 font-sans">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="text-sm text-zinc-600 mt-2 font-light">
                    Manage your stays, payment and account details from one place.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <a href="{{ route('bookings.index') }}"
                   class="group bg-white rounded-2xl border border-wood-100 p-6 shadow-sm hover:shadow-lg hover:border-wood-300 transition-all">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-forest-900 text-wood-200 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <p class="text-2xl font-extrabold text-charcoal-900 font-sans">{{ $upcomingCount }}</p>
                    <p class="text-sm font-semibold text-forest-900 group-hover:text-forest-700">Upcoming stays</p>
                    <p class="text-xs text-zinc-500 mt-1">{{ $totalBookings }} {{ Str::plural('booking', $totalBookings) }} in total</p>
                </a>

                <a href="{{ route('cabins.index') }}"
                   class="group bg-white rounded-2xl border border-wood-100 p-6 shadow-sm hover:shadow-lg hover:border-wood-300 transition-all">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-wood-200 text-wood-900 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </span>
                    <p class="text-sm font-semibold text-forest-900 group-hover:text-forest-700">Browse cabins</p>
                    <p class="text-xs text-zinc-500 mt-1">Explore the WoodNest collection and book your next escape.</p>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="group bg-white rounded-2xl border border-wood-100 p-6 shadow-sm hover:shadow-lg hover:border-wood-300 transition-all">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-beige-100 text-wood-800 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <p class="text-sm font-semibold text-forest-900 group-hover:text-forest-700">Account settings</p>
                    <p class="text-xs text-zinc-500 mt-1">Update your profile, password and security options.</p>
                </a>
            </div>

            @if ($nextBooking)
                <div class="mt-8 bg-white rounded-2xl border border-wood-100 shadow-sm overflow-hidden">
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="w-full sm:w-28 h-24 rounded-xl overflow-hidden bg-forest-950 flex-shrink-0">
                            @php $cover = $nextBooking->cabin?->featured_image ?: $nextBooking->cabin?->images->first()?->image_url; @endphp
                            @if ($cover)
                                <img src="{{ $cover }}" alt="{{ $nextBooking->cabin?->name }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-wood-300/70">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-wood-700 mb-1">Next stay</p>
                            <h2 class="text-lg font-bold text-charcoal-900 font-sans">{{ $nextBooking->cabin?->name ?? 'Cabin' }}</h2>
                            <p class="text-xs text-zinc-500 mt-1">
                                {{ $nextBooking->check_in_date->format('D, M j, Y') }} → {{ $nextBooking->check_out_date->format('D, M j, Y') }}
                                · {{ $nextBooking->guests_count }} {{ Str::plural('guest', $nextBooking->guests_count) }}
                            </p>
                            <p class="text-xs font-mono text-zinc-500 mt-1">{{ $nextBooking->booking_code }}</p>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-lg font-extrabold text-forest-900 font-sans">{{ \App\Support\Money::format($nextBooking->total_amount) }}</p>
                            <a href="{{ route('bookings.index') }}"
                               class="inline-flex items-center gap-1.5 mt-2 text-xs font-semibold text-forest-800 hover:underline">
                                View booking
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <x-landing.footer />
</x-layouts::landing>
