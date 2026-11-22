<?php

namespace App\Http\Controllers;

use App\Models\Cabin;
use Illuminate\Contracts\View\View;

class CabinController extends Controller
{
    /**
     * Display the specified cabin sanctuary details.
     */
    public function show(string $slug): View
    {
        $cabin = Cabin::active()
            ->where('slug', $slug)
            ->with([
                'images',
                'amenities',
                'reviews' => function ($query) {
                    $query->where('is_published', true)->latest()->with('user');
                },
            ])
            ->firstOrFail();

        // Similar cabins recommendation
        $similarCabins = Cabin::active()
            ->where('id', '!=', $cabin->id)
            ->with(['amenities', 'images'])
            ->inRandomOrder()
            ->take(3)
            ->get();

        $cleanlinessAvg = $cabin->reviews->avg('cleanliness_rating');
        $comfortAvg = $cabin->reviews->avg('comfort_rating');
        $locationAvg = $cabin->reviews->avg('location_rating');

        return view('cabins.show', [
            'cabin' => $cabin,
            'similarCabins' => $similarCabins,
            'cleanlinessAvg' => $cleanlinessAvg,
            'comfortAvg' => $comfortAvg,
            'locationAvg' => $locationAvg,
        ]);
    }
}
