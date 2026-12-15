<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.landing', ['title' => 'My Bookings'])]
#[Title('My Bookings – WoodNest')]
class MyBookings extends Component
{
    use WithPagination;

    /**
     * Active list tab: upcoming, past, cancelled or all.
     */
    #[Url(history: true)]
    public string $tab = 'upcoming';

    public function setTab(string $tab): void
    {
        if (! in_array($tab, ['upcoming', 'past', 'cancelled', 'all'], true)) {
            return;
        }

        $this->tab = $tab;
        $this->resetPage();
        $this->resetErrorBag('cancellation');
    }

    /**
     * Cancel one of the signed-in guest's own bookings.
     */
    public function cancelBooking(int $bookingId): void
    {
        $this->resetErrorBag('cancellation');

        $booking = Auth::user()?->bookings()
            ->with('payment')
            ->find($bookingId);

        if (! $booking) {
            $this->addError('cancellation', 'We could not find that booking on your account.');

            return;
        }

        if (! $booking->canBeCancelled()) {
            $this->addError(
                'cancellation',
                $booking->cancellationBlockedReason() ?? 'This booking can no longer be cancelled.'
            );

            return;
        }

        DB::transaction(function () use ($booking): void {
            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancellation_reason' => 'Cancelled by guest via My Bookings.',
            ]);
        });

        session()->flash(
            'booking_status',
            "Booking {$booking->booking_code} has been cancelled. No payment was taken for this stay."
        );

        $this->resetPage();
    }

    /**
     * Build the scoped query for the active tab.
     *
     * @return HasMany<Booking, User>
     */
    private function bookingsQuery(): HasMany
    {
        return Auth::user()->bookings()
            ->where('is_demo', false)
            ->with([
                'cabin' => fn ($query) => $query->with(['images', 'amenities']),
                'payment',
            ]);
    }

    /**
     * Per-tab counters shown on the tab buttons.
     *
     * @return array<string, int>
     */
    private function tabCounts(): array
    {
        $user = Auth::user();

        $upcoming = $user->bookings()
            ->where('is_demo', false)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->where('check_out_date', '>=', now()->toDateString())
            ->count();

        $past = $user->bookings()
            ->where('is_demo', false)
            ->where(function ($query) {
                $query->where('status', Booking::STATUS_COMPLETED)
                    ->orWhere(function ($inner) {
                        $inner->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
                            ->where('check_out_date', '<', now()->toDateString());
                    });
            })
            ->count();

        $cancelled = $user->bookings()
            ->where('is_demo', false)
            ->where('status', Booking::STATUS_CANCELLED)
            ->count();

        return [
            'upcoming' => $upcoming,
            'past' => $past,
            'cancelled' => $cancelled,
            'all' => $upcoming + $past + $cancelled,
        ];
    }

    public function render(): View
    {
        $query = $this->bookingsQuery();

        match ($this->tab) {
            'upcoming' => $query
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
                ->where('check_out_date', '>=', now()->toDateString())
                ->orderBy('check_in_date'),
            'past' => $query
                ->where(function ($inner) {
                    $inner->where('status', Booking::STATUS_COMPLETED)
                        ->orWhere(function ($sub) {
                            $sub->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
                                ->where('check_out_date', '<', now()->toDateString());
                        });
                })
                ->latest('check_in_date'),
            'cancelled' => $query
                ->where('status', Booking::STATUS_CANCELLED)
                ->latest('cancelled_at'),
            default => $query->latest('check_in_date'),
        };

        $bookings = $query->paginate(6);

        return view('livewire.my-bookings', [
            'bookings' => $bookings,
            'counts' => $this->tabCounts(),
        ]);
    }
}
