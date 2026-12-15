<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Cabin;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * @property-read int $nights
 * @property-read bool $isDateRangeValid
 * @property-read bool $isAvailable
 */
class CabinBookingForm extends Component
{
    public Cabin $cabin;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $guests = 1;

    public string $specialRequests = '';

    public ?int $createdBookingId = null;

    public ?string $bookingError = null;

    public function mount(Cabin $cabin): void
    {
        $this->cabin = $cabin;
        $this->checkIn = now()->addDays(3)->toDateString();
        $this->checkOut = now()->addDays(6)->toDateString();
        $this->guests = min(2, max(1, (int) $cabin->max_guests));
    }

    public function updatedCheckIn(): void
    {
        $this->bookingError = null;

        try {
            $in = Carbon::parse($this->checkIn);
            $out = Carbon::parse($this->checkOut);
            if ($out->lte($in)) {
                $this->checkOut = $in->copy()->addDay()->toDateString();
            }
        } catch (\Throwable) {
            // Let validation handle invalid dates
        }
    }

    public function updatedCheckOut(): void
    {
        $this->bookingError = null;
    }

    public function updatedGuests(): void
    {
        $this->bookingError = null;
    }

    public function getNightsProperty(): int
    {
        try {
            $in = Carbon::parse($this->checkIn)->startOfDay();
            $out = Carbon::parse($this->checkOut)->startOfDay();

            return $out->gt($in) ? (int) $in->diffInDays($out) : 0;
        } catch (\Throwable) {
            return 0;
        }
    }

    public function getIsDateRangeValidProperty(): bool
    {
        try {
            $today = now()->startOfDay();
            $in = Carbon::parse($this->checkIn)->startOfDay();
            $out = Carbon::parse($this->checkOut)->startOfDay();

            return $in->gte($today) && $out->gt($in);
        } catch (\Throwable) {
            return false;
        }
    }

    public function getIsAvailableProperty(): bool
    {
        if (! $this->isDateRangeValid) {
            return false;
        }

        return $this->cabin->isAvailableForDates($this->checkIn, $this->checkOut);
    }

    public function submitBooking(): void
    {
        $this->bookingError = null;

        if (! Auth::check()) {
            session()->put('url.intended', route('cabins.show', $this->cabin->slug));
            $this->redirect(route('login'), navigate: false);

            return;
        }

        $validated = $this->validate([
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.$this->cabin->max_guests],
            'specialRequests' => ['nullable', 'string', 'max:1000'],
        ], [
            'checkIn.after_or_equal' => 'Check-in date cannot be in the past.',
            'checkOut.after' => 'Check-out date must be after check-in date.',
            'guests.max' => 'This cabin accommodates a maximum of '.$this->cabin->max_guests.' guests.',
        ]);

        $nights = (int) Carbon::parse($validated['checkIn'])
            ->startOfDay()
            ->diffInDays(Carbon::parse($validated['checkOut'])->startOfDay());

        if ($nights < 1) {
            $this->addError('checkOut', 'Stay must be at least 1 night.');

            return;
        }

        $nightlyPrice = Money::toInteger($this->cabin->price_per_night);
        $cleaningFee = Money::toInteger($this->cabin->cleaning_fee);
        $serviceFee = (int) config('booking.service_fee');
        $totalAmount = ($nightlyPrice * $nights) + $cleaningFee + $serviceFee;

        $booking = DB::transaction(function () use ($validated, $nights, $nightlyPrice, $cleaningFee, $serviceFee, $totalAmount) {
            if (! $this->cabin->isAvailableForDates($validated['checkIn'], $validated['checkOut'])) {
                return null;
            }

            return Booking::create([
                'user_id' => Auth::id(),
                'cabin_id' => $this->cabin->id,
                'check_in_date' => $validated['checkIn'],
                'check_out_date' => $validated['checkOut'],
                'total_nights' => $nights,
                'guests_count' => (int) $validated['guests'],
                'nightly_price' => $nightlyPrice,
                'cleaning_fee' => $cleaningFee,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'special_requests' => trim((string) ($validated['specialRequests'] ?? '')) ?: null,
            ]);
        });

        if (! $booking) {
            $this->bookingError = 'These dates were just reserved or overlap with an existing booking. Please choose different dates.';

            return;
        }

        $this->createdBookingId = $booking->id;
    }

    public function resetBookingForm(): void
    {
        $this->createdBookingId = null;
        $this->bookingError = null;
        $this->specialRequests = '';
    }

    public function render(): View
    {
        $nights = $this->nights;
        $nightlyTotal = Money::toInteger($this->cabin->price_per_night) * $nights;
        $cleaningFee = Money::toInteger($this->cabin->cleaning_fee);
        $serviceFee = $nights > 0 ? (int) config('booking.service_fee') : 0;
        $grandTotal = $nightlyTotal + $cleaningFee + $serviceFee;

        $createdBooking = $this->createdBookingId
            ? Booking::with('cabin')->find($this->createdBookingId)
            : null;

        return view('livewire.cabin-booking-form', [
            'nights' => $nights,
            'nightlyTotal' => $nightlyTotal,
            'cleaningFee' => $cleaningFee,
            'serviceFee' => $serviceFee,
            'grandTotal' => $grandTotal,
            'isDateRangeValid' => $this->isDateRangeValid,
            'isAvailable' => $this->isAvailable,
            'createdBooking' => $createdBooking,
        ]);
    }
}
