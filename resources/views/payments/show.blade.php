<x-layouts::landing :title="'Secure Payment – '.$booking->booking_code">
    <x-landing.navbar />

    <section class="relative bg-forest-950 pt-32 pb-16 overflow-hidden text-white">
        <div class="absolute inset-0 bg-gradient-to-b from-forest-950 via-forest-900 to-forest-950 opacity-90"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-wood-700/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-forest-900/80 border border-wood-400/40 text-wood-200 text-xs font-semibold tracking-widest uppercase mb-4">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Secure Payment</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight font-sans text-white mb-3">
                Complete Your Reservation
            </h1>
            <p class="max-w-xl text-sm sm:text-base text-wood-100/80 font-light leading-relaxed">
                Booking <span class="font-mono text-wood-200">{{ $booking->booking_code }}</span> is held for you. Payment is processed by Midtrans.
            </p>
        </div>
    </section>

    <main class="py-10 sm:py-14 bg-beige-50 min-h-[60vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                {{-- Booking summary --}}
                <div class="lg:col-span-3 bg-white rounded-3xl border border-wood-100 shadow-sm p-6 sm:p-7">
                    <h2 class="text-lg font-bold text-charcoal-900 font-sans mb-4">Stay Summary</h2>

                    <div class="flex items-start gap-4 pb-5 border-b border-zinc-100">
                        @php
                            $cover = $booking->cabin?->featured_image ?: $booking->cabin?->images->first()?->image_url;
                        @endphp
                        <div class="w-24 h-20 rounded-xl overflow-hidden bg-forest-950 flex-shrink-0">
                            @if ($cover)
                                <img src="{{ $cover }}" alt="{{ $booking->cabin?->name }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-wood-300/70">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-charcoal-900">{{ $booking->cabin?->name ?? 'Cabin' }}</h3>
                            @if ($booking->cabin?->location)
                                <p class="text-xs text-wood-700 font-medium mt-0.5">{{ $booking->cabin->location }}</p>
                            @endif
                            <p class="text-xs text-zinc-500 mt-1">
                                {{ $booking->total_nights }} {{ Str::plural('night', $booking->total_nights) }} · {{ $booking->guests_count }} {{ Str::plural('guest', $booking->guests_count) }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-5 border-b border-zinc-100 text-sm">
                        <div>
                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Check-in</span>
                            <span class="font-semibold text-charcoal-900">{{ $booking->check_in_date->format('D, M j, Y') }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Check-out</span>
                            <span class="font-semibold text-charcoal-900">{{ $booking->check_out_date->format('D, M j, Y') }}</span>
                        </div>
                    </div>

                    <dl class="py-5 space-y-2.5 text-sm text-zinc-600">
                        <div class="flex justify-between">
                            <dt>{{ \App\Support\Money::format($booking->nightly_price) }} × {{ $booking->total_nights }} {{ Str::plural('night', $booking->total_nights) }}</dt>
                            <dd class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($booking->nightly_price * $booking->total_nights) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Cleaning fee</dt>
                            <dd class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($booking->cleaning_fee) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>WoodNest concierge fee</dt>
                            <dd class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($booking->service_fee) }}</dd>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-zinc-200 text-base font-bold text-forest-900">
                            <dt>Total due</dt>
                            <dd>{{ \App\Support\Money::format($booking->total_amount) }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Payment action --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl border border-wood-200/80 shadow-xl shadow-forest-950/5 p-6 sm:p-7 lg:sticky lg:top-28">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                Awaiting Payment
                            </span>
                        </div>

                        <p class="text-3xl font-extrabold text-charcoal-900 font-sans mt-3">
                            {{ \App\Support\Money::format($attempt->gross_amount) }}
                        </p>
                        <p class="text-xs text-zinc-500 mt-1">
                            Order ID <span class="font-mono">{{ $attempt->order_id }}</span>
                        </p>

                        @if ($clientKey === '')
                            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                                Payment is not configured yet. Please contact the WoodNest concierge.
                            </div>
                        @else
                            <button type="button"
                                    id="pay-button"
                                    data-snap-token="{{ $attempt->snap_token }}"
                                    class="mt-5 w-full py-4 px-6 rounded-2xl font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 active:scale-[0.99] transition-all shadow-lg shadow-wood-900/15 cursor-pointer">
                                Pay with Midtrans
                            </button>

                            <p id="pay-hint" class="mt-3 text-center text-[11px] text-zinc-500 hidden">
                                Opening the secure payment window…
                            </p>
                        @endif

                        <div class="mt-5 pt-5 border-t border-zinc-100 space-y-2 text-[11px] text-zinc-500">
                            <p class="flex items-start gap-2">
                                <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-forest-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Your booking is confirmed automatically only after Midtrans reports a valid settlement.</span>
                            </p>
                            <p class="flex items-start gap-2">
                                <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-forest-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Complete the payment within {{ \App\Services\Midtrans\PaymentService::EXPIRY_HOURS }} hours, otherwise the dates are released.</span>
                            </p>
                        </div>

                        <a href="{{ route('bookings.index') }}"
                           class="mt-4 block text-center text-[11px] font-semibold text-forest-800 hover:underline">
                            Back to My Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-landing.footer />

    @if ($clientKey !== '')
        <script src="{{ $snapScriptUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var button = document.getElementById('pay-button');
                var hint = document.getElementById('pay-hint');
                var statusUrl = @json(route('payments.status', ['booking' => $booking->booking_code]));

                if (!button || typeof window.snap === 'undefined') {
                    if (button) {
                        button.disabled = true;
                        button.textContent = 'Payment window unavailable';
                    }
                    return;
                }

                button.addEventListener('click', function () {
                    var token = button.getAttribute('data-snap-token');

                    if (!token) {
                        return;
                    }

                    button.disabled = true;
                    hint.classList.remove('hidden');

                    window.snap.pay(token, {
                        onSuccess: function () {
                            window.location.href = statusUrl;
                        },
                        onPending: function () {
                            window.location.href = statusUrl;
                        },
                        onError: function () {
                            window.location.href = statusUrl;
                        },
                        onClose: function () {
                            button.disabled = false;
                            hint.classList.add('hidden');
                        }
                    });
                });
            });
        </script>
    @endif
</x-layouts::landing>
