<div>
    <x-landing.navbar />

    {{-- Page Header --}}
    <section class="relative bg-forest-950 pt-32 pb-16 overflow-hidden text-white">
        <div class="absolute inset-0 bg-gradient-to-b from-forest-950 via-forest-900 to-forest-950 opacity-90"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-wood-700/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-forest-900/80 border border-wood-400/40 text-wood-200 text-xs font-semibold tracking-widest uppercase mb-4">
                <span class="w-2 h-2 rounded-full bg-wood-400 animate-pulse"></span>
                <span>Guest Portal</span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-sans text-white mb-3">
                        My Bookings
                    </h1>
                    <p class="max-w-xl text-sm sm:text-base text-wood-100/80 font-light leading-relaxed">
                        Review your upcoming stays, past escapes and cancellations. Everything is tied to your WoodNest account.
                    </p>
                </div>

                <a href="{{ route('cabins.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-wood-950 bg-wood-300 hover:bg-wood-200 transition-colors shadow-lg shadow-wood-900/20 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Find a Cabin</span>
                </a>
            </div>
        </div>
    </section>

    <main class="py-10 sm:py-14 bg-beige-50 min-h-[60vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Flash feedback --}}
            @if (session('booking_status'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-forest-200 bg-forest-50 px-4 py-3.5 text-sm text-forest-900">
                    <svg class="w-5 h-5 flex-shrink-0 text-forest-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('booking_status') }}</span>
                </div>
            @endif

            {{-- Cancellation error --}}
            @error('cancellation')
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
                    <svg class="w-5 h-5 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3.75h.008M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            {{-- Tabs --}}
            <div class="flex flex-wrap items-center gap-2 mb-7" role="tablist" aria-label="Booking filters">
                @foreach ([
                    'upcoming' => 'Upcoming',
                    'past' => 'Past Stays',
                    'cancelled' => 'Cancelled',
                    'all' => 'All',
                ] as $key => $label)
                    <button type="button"
                            wire:key="tab-{{ $key }}"
                            wire:click="setTab('{{ $key }}')"
                            role="tab"
                            aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-colors cursor-pointer border
                                {{ $tab === $key
                                    ? 'bg-forest-900 text-white border-forest-900 shadow'
                                    : 'bg-white text-charcoal-900 border-zinc-200 hover:border-wood-300 hover:bg-beige-100' }}">
                        <span>{{ $label }}</span>
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-[11px] font-bold
                            {{ $tab === $key ? 'bg-white/20 text-white' : 'bg-beige-100 text-wood-800' }}">
                            {{ $counts[$key] }}
                        </span>
                    </button>
                @endforeach

                <span wire:loading class="ml-auto inline-flex items-center gap-1.5 text-xs font-medium text-forest-700">
                    <svg class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    Loading…
                </span>
            </div>

            @if ($bookings->count() > 0)
                <div class="space-y-5" wire:loading.class="opacity-50 pointer-events-none transition-opacity duration-200">
                    @foreach ($bookings as $booking)
                        @php
                            $cabin = $booking->cabin;
                            $cover = $cabin?->featured_image ?: $cabin?->images->first()?->image_url;

                            $badge = match ($booking->status) {
                                'confirmed' => ['label' => 'Confirmed', 'class' => 'bg-forest-100 text-forest-900 border-forest-200'],
                                'pending' => ['label' => 'Pending Payment', 'class' => 'bg-amber-100 text-amber-900 border-amber-200'],
                                'completed' => ['label' => 'Completed', 'class' => 'bg-zinc-100 text-zinc-700 border-zinc-200'],
                                'cancelled' => ['label' => 'Cancelled', 'class' => 'bg-red-50 text-red-700 border-red-200'],
                                default => ['label' => ucfirst($booking->status), 'class' => 'bg-zinc-100 text-zinc-700 border-zinc-200'],
                            };

                            $canCancel = $booking->canBeCancelled();
                        @endphp

                        <article wire:key="booking-{{ $booking->id }}"
                                 class="bg-white rounded-2xl border border-wood-100 shadow-sm hover:shadow-lg hover:border-wood-300 transition-all duration-300 overflow-hidden">
                            <div class="flex flex-col sm:flex-row">
                                {{-- Cabin thumbnail --}}
                                <div class="relative sm:w-56 h-44 sm:h-auto flex-shrink-0 bg-forest-950 overflow-hidden">
                                    @if ($cover)
                                        <img src="{{ $cover }}"
                                             alt="{{ $cabin?->name ?? 'Cabin' }}"
                                             class="w-full h-full object-cover"
                                             loading="lazy" />
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-forest-900 to-forest-950 text-wood-300/70">
                                            <svg class="w-8 h-8 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                            </svg>
                                            <span class="text-[10px] uppercase tracking-widest font-medium">WoodNest</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Booking content --}}
                                <div class="flex-1 p-5 sm:p-6 flex flex-col justify-between gap-4">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badge['class'] }}">
                                                    {{ $badge['label'] }}
                                                </span>
                                                <span class="text-[11px] font-mono text-zinc-500 tracking-wide">
                                                    {{ $booking->booking_code }}
                                                </span>
                                            </div>

                                            <h2 class="text-lg sm:text-xl font-bold text-charcoal-900 font-sans leading-snug">
                                                @if ($cabin)
                                                    <a href="{{ route('cabins.show', $cabin->slug) }}" class="hover:text-forest-800 transition-colors">
                                                        {{ $cabin->name }}
                                                    </a>
                                                @else
                                                    Cabin no longer listed
                                                @endif
                                            </h2>

                                            @if ($cabin?->location)
                                                <p class="flex items-center gap-1.5 text-xs text-wood-700 font-medium mt-1">
                                                    <svg class="w-3.5 h-3.5 text-wood-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    {{ $cabin->location }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="sm:text-right flex-shrink-0">
                                            <p class="text-xl font-extrabold text-forest-900 font-sans">
                                                {{ \App\Support\Money::format($booking->total_amount) }}
                                            </p>
                                            <p class="text-[11px] text-zinc-500">
                                                {{ $booking->total_nights }} {{ Str::plural('night', $booking->total_nights) }} · {{ $booking->guests_count }} {{ Str::plural('guest', $booking->guests_count) }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Dates row --}}
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-beige-50 border border-beige-200 rounded-xl px-4 py-3">
                                        <div>
                                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Check-in</span>
                                            <span class="font-semibold text-charcoal-900">{{ $booking->check_in_date->format('D, M j, Y') }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Check-out</span>
                                            <span class="font-semibold text-charcoal-900">{{ $booking->check_out_date->format('D, M j, Y') }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Guests</span>
                                            <span class="font-semibold text-charcoal-900">{{ $booking->guests_count }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Payment</span>
                                            <span class="font-semibold text-charcoal-900">
                                                {{ $booking->payment ? ucfirst($booking->payment->status) : 'Not started' }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Footer actions --}}
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
                                        <p class="text-[11px] text-zinc-500">
                                            @if ($booking->status === 'cancelled' && $booking->cancelled_at)
                                                Cancelled on {{ $booking->cancelled_at->format('M j, Y') }}.
                                            @elseif ($booking->status === 'completed')
                                                Thanks for staying with WoodNest.
                                            @else
                                                Booked on {{ $booking->created_at?->format('M j, Y') }}.
                                            @endif
                                        </p>

                                        <div class="flex items-center gap-2">
                                            @if ($booking->hasOutstandingPayment())
                                                <a href="{{ route('payments.show', ['booking' => $booking->booking_code]) }}"
                                                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 transition-all shadow">
                                                    Complete Payment
                                                </a>
                                            @endif

                                            @if ($cabin)
                                                <a href="{{ route('cabins.show', $cabin->slug) }}"
                                                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold text-forest-900 bg-beige-100 hover:bg-beige-200 border border-beige-200 transition-colors">
                                                    View Cabin
                                                </a>
                                            @endif

                                            @if ($canCancel)
                                                <button type="button"
                                                        wire:click="cancelBooking({{ $booking->id }})"
                                                        wire:confirm="Cancel booking {{ $booking->booking_code }}? This cannot be undone."
                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors cursor-pointer">
                                                    Cancel Booking
                                                </button>
                                            @elseif ($booking->status !== 'cancelled')
                                                <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-medium text-zinc-400 bg-zinc-50 border border-zinc-200 cursor-not-allowed"
                                                      title="{{ $booking->cancellationBlockedReason() }}">
                                                    Not cancellable
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $bookings->links() }}
                </div>
            @else
                {{-- Empty state --}}
                <div class="max-w-md mx-auto text-center py-16 px-4 bg-white rounded-3xl border border-wood-100 shadow-sm">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-wood-100 flex items-center justify-center text-wood-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-charcoal-900 mb-2 font-sans">
                        {{ match ($tab) {
                            'upcoming' => 'No Upcoming Stays',
                            'past' => 'No Past Stays Yet',
                            'cancelled' => 'No Cancelled Bookings',
                            default => 'No Bookings Yet',
                        } }}
                    </h3>

                    <p class="text-sm text-zinc-500 mb-6 font-light">
                        {{ match ($tab) {
                            'upcoming' => 'Your next escape is waiting to be planned. Browse our collection and reserve a sanctuary.',
                            'past' => 'Once you complete a stay it will appear here with all of its details.',
                            'cancelled' => 'Good news — you have not cancelled any stays.',
                            default => 'Browse our collection and reserve your first WoodNest sanctuary.',
                        } }}
                    </p>

                    <a href="{{ route('cabins.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-forest-900 hover:bg-forest-800 transition-colors shadow">
                        <span>Explore Cabins</span>
                        <svg class="w-4 h-4 text-wood-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </main>

    <x-landing.footer />
</div>
