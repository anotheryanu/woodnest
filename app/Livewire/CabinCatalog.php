<?php

namespace App\Livewire;

use App\Models\Amenity;
use App\Models\Cabin;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.landing', ['title' => 'Explore Luxury Cabins'])]
#[Title('Explore Luxury Cabins – WoodNest')]
class CabinCatalog extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $location = '';

    #[Url(history: true)]
    public ?int $guests = null;

    #[Url(history: true)]
    public ?int $minPrice = null;

    #[Url(history: true)]
    public ?int $maxPrice = null;

    #[Url(history: true)]
    public ?float $minRating = null;

    #[Url(history: true)]
    public string $sort = 'recommended';

    /** @var array<int, string> */
    #[Url(history: true)]
    public array $selectedAmenities = [];

    #[Url(history: true)]
    public ?string $checkIn = null;

    #[Url(history: true)]
    public ?string $checkOut = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingLocation(): void
    {
        $this->resetPage();
    }

    public function updatingGuests(): void
    {
        $this->resetPage();
    }

    public function updatingMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatingMaxPrice(): void
    {
        $this->resetPage();
    }

    public function updatingMinRating(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatingCheckIn(): void
    {
        $this->resetPage();
    }

    public function updatingCheckOut(): void
    {
        $this->resetPage();
    }

    public function toggleAmenity(string $slug): void
    {
        if (in_array($slug, $this->selectedAmenities, true)) {
            $this->selectedAmenities = array_values(array_diff($this->selectedAmenities, [$slug]));
        } else {
            $this->selectedAmenities[] = $slug;
        }

        $this->resetPage();
    }

    public function clearAmenities(): void
    {
        $this->selectedAmenities = [];
        $this->resetPage();
    }

    public function clearDates(): void
    {
        $this->checkIn = null;
        $this->checkOut = null;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset([
            'search',
            'location',
            'guests',
            'minPrice',
            'maxPrice',
            'minRating',
            'sort',
            'selectedAmenities',
            'checkIn',
            'checkOut',
        ]);
        $this->resetPage();
    }

    public function render(): View
    {
        $query = Cabin::active()
            ->with(['amenities', 'images']);

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('short_description', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if ($this->location !== '') {
            $query->where('location', $this->location);
        }

        if (! empty($this->guests) && $this->guests > 0) {
            $query->where('max_guests', '>=', $this->guests);
        }

        if (! is_null($this->minPrice) && $this->minPrice >= 0) {
            $query->where('price_per_night', '>=', $this->minPrice);
        }

        if (! is_null($this->maxPrice) && $this->maxPrice > 0) {
            $query->where('price_per_night', '<=', $this->maxPrice);
        }

        if (! is_null($this->minRating) && $this->minRating > 0) {
            $query->where('reviews_count', '>', 0)
                ->where('rating_cache', '>=', $this->minRating);
        }

        foreach ($this->selectedAmenities as $amenitySlug) {
            if ($amenitySlug !== '') {
                $query->whereHas('amenities', function ($q) use ($amenitySlug) {
                    $q->where('slug', $amenitySlug);
                });
            }
        }

        $dateFilterError = null;
        if (! empty($this->checkIn) && ! empty($this->checkOut)) {
            try {
                $inDate = Carbon::parse($this->checkIn)->startOfDay();
                $outDate = Carbon::parse($this->checkOut)->startOfDay();
                if ($outDate->gt($inDate)) {
                    $query->availableForDates($inDate->toDateString(), $outDate->toDateString());
                } else {
                    $dateFilterError = 'Check-out date must be after check-in date.';
                }
            } catch (\Throwable) {
                $dateFilterError = 'Invalid date range provided.';
            }
        }

        match ($this->sort) {
            'price_asc' => $query->orderBy('price_per_night', 'asc'),
            'price_desc' => $query->orderBy('price_per_night', 'desc'),
            'rating_desc' => $query->orderBy('rating_cache', 'desc')->orderBy('reviews_count', 'desc'),
            'newest' => $query->latest(),
            default => $query->orderBy('is_featured', 'desc')->latest(),
        };

        $cabins = $query->paginate(6);
        $allAmenities = Amenity::orderBy('name')->get();
        $locations = Cabin::active()->select('location')->distinct()->orderBy('location')->pluck('location');
        $hasRatings = Cabin::active()->where('reviews_count', '>', 0)->exists();

        $hasActiveFilters = trim($this->search) !== ''
            || $this->location !== ''
            || ! empty($this->guests)
            || ! is_null($this->minPrice)
            || ! is_null($this->maxPrice)
            || ! is_null($this->minRating)
            || count($this->selectedAmenities) > 0
            || ! empty($this->checkIn)
            || ! empty($this->checkOut)
            || $this->sort !== 'recommended';

        return view('livewire.cabin-catalog', [
            'cabins' => $cabins,
            'amenitiesList' => $allAmenities,
            'locations' => $locations,
            'hasRatings' => $hasRatings,
            'hasActiveFilters' => $hasActiveFilters,
            'dateFilterError' => $dateFilterError,
            'totalCount' => $cabins->total(),
        ]);
    }
}
