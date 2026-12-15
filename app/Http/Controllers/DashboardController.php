<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Guest account overview: upcoming stays plus shortcuts into the app.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        $bookings = $user->bookings()->where('is_demo', false);

        $upcoming = (clone $bookings)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->where('check_out_date', '>=', now()->toDateString());

        return view('dashboard', [
            'totalBookings' => (clone $bookings)->count(),
            'upcomingCount' => (clone $upcoming)->count(),
            'nextBooking' => (clone $upcoming)
                ->with(['cabin.images'])
                ->orderBy('check_in_date')
                ->first(),
        ]);
    }
}
