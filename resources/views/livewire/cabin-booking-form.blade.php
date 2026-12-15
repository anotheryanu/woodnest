<div class="bg-white rounded-3xl p-6 sm:p-7 border border-wood-200/80 shadow-xl shadow-forest-950/5">
    @if ($createdBooking)
        {{-- Booking Created Confirmation State --}}
        <div class="space-y-5">
            <div class="flex items-start gap-3 pb-4 border-b border-zinc-100">
                <div class="w-10 h-10 rounded-full bg-forest-900 text-wood-200 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-900 mb-1">
                        Status: {{ ucfirst($createdBooking->status) }} (Awaiting Payment)
                    </span>
                    <h3 class="text-lg font-extrabold text-charcoal-900 font-sans">
                        Reservation Created
                    </h3>
                    <p class="text-xs text-zinc-500 mt-0.5">
                        Booking Code: <strong class="text-forest-900 font-mono">{{ $createdBooking->booking_code }}</strong>
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-beige-50 p-4 border border-beige-200 space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-zinc-500">Cabin</span>
                    <span class="font-semibold text-charcoal-900 text-right">{{ $cabin->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-500">Check-in</span>
                    <span class="font-semibold text-charcoal-900">{{ $createdBooking->check_in_date->format('D, M j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-500">Check-out</span>
                    <span class="font-semibold text-charcoal-900">{{ $createdBooking->check_out_date->format('D, M j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-500">Duration</span>
                    <span class="font-semibold text-charcoal-900">{{ $createdBooking->total_nights }} {{ Str::plural('night', $createdBooking->total_nights) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-500">Guests</span>
                    <span class="font-semibold text-charcoal-900">{{ $createdBooking->guests_count }} {{ Str::plural('guest', $createdBooking->guests_count) }}</span>
                </div>
                <div class="pt-2 border-t border-beige-200 flex justify-between text-sm font-bold text-forest-900">
                    <span>Total Amount</span>
                    <span>{{ \App\Support\Money::format($createdBooking->total_amount) }}</span>
                </div>
            </div>

            <div class="rounded-xl bg-wood-50 border border-wood-200 p-3.5 text-xs text-wood-900 leading-relaxed">
                <p class="font-semibold mb-1">Payment Integration Pending</p>
                <p class="font-light">
                    Your booking has been saved in our system with status <strong>pending</strong>. Online payment gateway integration is not yet active on this environment.
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <a href="{{ route('payments.show', ['booking' => $createdBooking->booking_code]) }}"
                   class="w-full py-3.5 px-4 rounded-xl text-xs font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 transition-all text-center shadow">
                    Complete Payment
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="w-full py-3 px-4 rounded-xl text-xs font-bold text-forest-900 bg-beige-100 hover:bg-beige-200 transition-colors text-center">
                    View My Bookings
                </a>

                <button type="button"
                        wire:click="resetBookingForm"
                        class="w-full py-2 px-4 rounded-xl text-[11px] font-semibold text-zinc-500 hover:text-forest-900 transition-colors cursor-pointer">
                    Book Another Date
                </button>
            </div>
        </div>
    @else
        {{-- Header Price Inside Widget --}}
        <div class="flex items-baseline justify-between pb-5 border-b border-zinc-100">
            <div>
                <span class="text-3xl font-extrabold text-charcoal-900 font-sans">{{ \App\Support\Money::format($cabin->price_per_night) }}</span>
                <span class="text-sm text-zinc-500">/ night</span>
            </div>
            <span class="inline-flex items-center gap-1 text-xs font-bold text-charcoal-900">
                <span class="text-amber-500">★</span>
                @if ($cabin->reviews_count > 0)
                    <span>{{ number_format((float) $cabin->rating_cache, 2) }}</span>
                    <span class="text-zinc-400 font-normal">({{ $cabin->reviews_count }})</span>
                @else
                    <span>New</span>
                @endif
            </span>
        </div>

        <form wire:submit="submitBooking" class="mt-5 space-y-4">
            {{-- Availability Status Indicator --}}
            @if ($isDateRangeValid)
                @if ($isAvailable)
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-forest-50 border border-forest-200 text-forest-800 text-xs font-medium">
                        <span class="w-2 h-2 rounded-full bg-forest-600 flex-shrink-0"></span>
                        <span>Available for your selected dates ({{ $nights }} {{ Str::plural('night', $nights) }})</span>
                    </div>
                @else
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        <span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></span>
                        <span>Selected dates are unavailable. Please pick different dates.</span>
                    </div>
                @endif
            @endif

            {{-- Error Alert --}}
            @if ($bookingError)
                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    {{ $bookingError }}
                </div>
            @endif

            {{-- Date & Guest Selector Box --}}
            <div class="rounded-2xl border border-zinc-200 overflow-hidden divide-y divide-zinc-200 bg-beige-50/60">
                <div class="grid grid-cols-2 divide-x divide-zinc-200">
                    <div class="p-3">
                        <label for="booking-check-in" class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Check-in</label>
                        <input id="booking-check-in"
                               type="date"
                               wire:model.live="checkIn"
                               min="{{ now()->toDateString() }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer" />
                    </div>
                    <div class="p-3">
                        <label for="booking-check-out" class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Check-out</label>
                        <input id="booking-check-out"
                               type="date"
                               wire:model.live="checkOut"
                               min="{{ $checkIn ?: now()->addDay()->toDateString() }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer" />
                    </div>
                </div>
                <div class="p-3">
                    <label for="booking-guests" class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">Guests</label>
                    <select id="booking-guests"
                            wire:model.live="guests"
                            class="w-full bg-transparent border-0 p-0 text-xs font-semibold text-charcoal-900 focus:ring-0 cursor-pointer">
                        @for ($g = 1; $g <= $cabin->max_guests; $g++)
                            <option value="{{ $g }}">
                                {{ $g }} {{ Str::plural('Guest', $g) }} (Max {{ $cabin->max_guests }})
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- Validation Errors --}}
            @error('checkIn') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            @error('checkOut') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            @error('guests') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

            {{-- Special Requests --}}
            <div>
                <label for="booking-requests" class="block text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-1">
                    Special Requests (Optional)
                </label>
                <textarea id="booking-requests"
                          wire:model="specialRequests"
                          rows="2"
                          maxlength="1000"
                          placeholder="Late check-in, dietary preferences, celebration notes..."
                          class="w-full rounded-xl border border-zinc-200 bg-beige-50/60 focus:bg-white px-3 py-2 text-xs text-charcoal-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-forest-800"></textarea>
                @error('specialRequests') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Cost Summary Table --}}
            @if ($nights > 0)
                <div class="space-y-3 text-xs text-zinc-600 pt-2">
                    <div class="flex justify-between">
                        <span class="underline decoration-dotted">{{ \App\Support\Money::format($cabin->price_per_night) }} &times; {{ $nights }} {{ Str::plural('night', $nights) }}</span>
                        <span class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($nightlyTotal) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="underline decoration-dotted">Cleaning fee</span>
                        <span class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($cleaningFee) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="underline decoration-dotted">WoodNest concierge fee</span>
                        <span class="font-semibold text-charcoal-900">{{ \App\Support\Money::format($serviceFee) }}</span>
                    </div>
                    <div class="pt-3 border-t border-zinc-200 flex justify-between text-sm font-bold text-forest-900">
                        <span>Total</span>
                        <span>{{ \App\Support\Money::format($grandTotal) }}</span>
                    </div>
                </div>
            @endif

            {{-- Primary CTA Button --}}
            @auth
                <button type="submit"
                        wire:loading.attr="disabled"
                        @disabled(! $isDateRangeValid || ! $isAvailable)
                        class="w-full py-4 px-6 rounded-2xl font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg shadow-wood-900/15 cursor-pointer text-center block">
                    <span wire:loading.remove wire:target="submitBooking">Reserve Sanctuary</span>
                    <span wire:loading wire:target="submitBooking">Processing Reservation...</span>
                </button>
            @else
                <button type="submit"
                        class="w-full py-4 px-6 rounded-2xl font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 active:scale-[0.99] transition-all shadow-lg shadow-wood-900/15 cursor-pointer text-center block">
                    Sign In to Reserve
                </button>
                <p class="text-center text-[11px] text-zinc-500 font-light">
                    New to WoodNest?
                    <a href="{{ route('register') }}" class="text-forest-800 font-semibold hover:underline">Create an account</a>
                    to complete your booking.
                </p>
            @endauth

            <p class="text-center text-[11px] text-zinc-400 font-light">
                You won't be charged until payment integration is confirmed.
            </p>
        </form>

        {{-- Reassurance Badges --}}
        <div class="mt-6 pt-5 border-t border-zinc-100 space-y-2 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-forest-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Free cancellation up to 48 hours</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-forest-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Instant contactless check-in</span>
            </div>
        </div>
    @endif
</div>
