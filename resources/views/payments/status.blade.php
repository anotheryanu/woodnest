<x-layouts::landing :title="'Payment Status – '.$booking->booking_code">
    <x-landing.navbar />

    @php
        $paymentStatus = $payment?->status ?? 'not_started';

        $state = match ($paymentStatus) {
            'paid' => [
                'label' => 'Payment Received',
                'tone' => 'bg-forest-100 text-forest-900 border-forest-200',
                'icon' => 'check',
                'title' => 'Your sanctuary is confirmed',
                'body' => 'Midtrans reported a valid settlement. Your booking is confirmed and we look forward to hosting you.',
            ],
            'failed' => [
                'label' => 'Payment Failed',
                'tone' => 'bg-red-50 text-red-700 border-red-200',
                'icon' => 'alert',
                'title' => 'The payment did not go through',
                'body' => 'Your dates are still held while the booking is pending. You can retry the payment below.',
            ],
            'expired' => [
                'label' => 'Payment Expired',
                'tone' => 'bg-zinc-100 text-zinc-700 border-zinc-200',
                'icon' => 'alert',
                'title' => 'The payment window closed',
                'body' => 'The reservation was released because the payment expired. Please create a new booking to secure these dates.',
            ],
            'pending' => [
                'label' => 'Awaiting Payment',
                'tone' => 'bg-amber-100 text-amber-900 border-amber-200',
                'icon' => 'clock',
                'title' => 'We are waiting for the payment',
                'body' => 'If you already paid, the confirmation may take a few moments. Refresh the status below to re-check with Midtrans.',
            ],
            default => [
                'label' => 'Not Started',
                'tone' => 'bg-zinc-100 text-zinc-700 border-zinc-200',
                'icon' => 'clock',
                'title' => 'No payment has been started',
                'body' => 'Start the secure payment to confirm this reservation.',
            ],
        };
    @endphp

    <section class="relative bg-forest-950 pt-32 pb-16 overflow-hidden text-white">
        <div class="absolute inset-0 bg-gradient-to-b from-forest-950 via-forest-900 to-forest-950 opacity-90"></div>

        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-forest-900/80 border border-wood-400/40 text-wood-200 text-xs font-semibold tracking-widest uppercase mb-4">
                <span class="w-2 h-2 rounded-full bg-wood-400 animate-pulse"></span>
                <span>Payment Status</span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight font-sans text-white mb-2">
                {{ $state['title'] }}
            </h1>
            <p class="text-sm text-wood-100/80 font-light">
                Booking <span class="font-mono text-wood-200">{{ $booking->booking_code }}</span>
            </p>
        </div>
    </section>

    <main class="py-10 sm:py-14 bg-beige-50 min-h-[55vh]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('payment_status'))
                <div class="rounded-2xl border border-forest-200 bg-forest-50 px-4 py-3 text-sm text-forest-900">
                    {{ session('payment_status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-wood-100 shadow-sm p-6 sm:p-7">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-zinc-100">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $state['tone'] }}">
                            {{ $state['label'] }}
                        </span>
                        <h2 class="text-lg font-bold text-charcoal-900 font-sans mt-2">
                            {{ $booking->cabin?->name ?? 'Cabin' }}
                        </h2>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            {{ $booking->check_in_date->format('D, M j, Y') }} → {{ $booking->check_out_date->format('D, M j, Y') }}
                        </p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-2xl font-extrabold text-forest-900 font-sans">
                            {{ \App\Support\Money::format($booking->total_amount) }}
                        </p>
                        <p class="text-[11px] text-zinc-500">
                            {{ $booking->total_nights }} {{ Str::plural('night', $booking->total_nights) }} · {{ $booking->guests_count }} {{ Str::plural('guest', $booking->guests_count) }}
                        </p>
                    </div>
                </div>

                <p class="text-sm text-zinc-600 leading-relaxed py-5">{{ $state['body'] }}</p>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-beige-50 border border-beige-200 rounded-xl px-4 py-3 mb-5">
                    <div>
                        <dt class="text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Booking Status</dt>
                        <dd class="font-semibold text-charcoal-900">{{ ucfirst($booking->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Order ID</dt>
                        <dd class="font-semibold text-charcoal-900 font-mono">{{ $attempt?->order_id ?? $payment?->payment_reference ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Payment Method</dt>
                        <dd class="font-semibold text-charcoal-900">{{ $payment?->payment_type ? Str::headline($payment->payment_type) : 'Midtrans Snap' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold text-wood-700 uppercase tracking-wider mb-0.5">Paid At</dt>
                        <dd class="font-semibold text-charcoal-900">{{ $payment?->paid_at?->format('M j, Y H:i') ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($payment?->refund_required)
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                        <p class="font-semibold mb-1">Refund required</p>
                        <p class="font-light">
                            This payment settled after the booking was cancelled. Our concierge will process the refund —
                            please quote booking {{ $booking->booking_code }}.
                        </p>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-2">
                    @if ($paymentStatus === 'pending' || $paymentStatus === 'failed')
                        <a href="{{ route('payments.show', ['booking' => $booking->booking_code]) }}"
                           class="flex-1 text-center py-3 px-5 rounded-xl text-sm font-bold text-wood-950 bg-gradient-to-r from-wood-300 via-wood-200 to-wood-400 hover:from-wood-200 hover:to-wood-300 transition-all">
                            {{ $paymentStatus === 'failed' ? 'Retry Payment' : 'Continue Payment' }}
                        </a>
                    @endif

                    @if ($paymentStatus !== 'paid')
                        <form method="POST" action="{{ route('payments.sync', ['booking' => $booking->booking_code]) }}" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3 px-5 rounded-xl text-sm font-semibold text-forest-900 bg-beige-100 hover:bg-beige-200 border border-beige-200 transition-colors cursor-pointer">
                                Refresh Status
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('bookings.index') }}"
                       class="flex-1 text-center py-3 px-5 rounded-xl text-sm font-semibold text-forest-900 bg-white hover:bg-beige-50 border border-zinc-200 transition-colors">
                        My Bookings
                    </a>
                </div>
            </div>

            <p class="text-center text-[11px] text-zinc-500">
                Status on this page is read from our database. It only changes after a verified Midtrans notification.
            </p>
        </div>
    </main>

    <x-landing.footer />
</x-layouts::landing>
