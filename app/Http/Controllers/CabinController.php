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
            ->with('amenities')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('cabins.show', [
            'cabin' => $cabin,
            'similarCabins' => $similarCabins,
        ]);
    }
}
