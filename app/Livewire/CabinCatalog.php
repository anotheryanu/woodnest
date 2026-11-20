<?php

namespace App\Livewire;

use App\Models\Amenity;
use App\Models\Cabin;
use Illuminate\Contracts\View\View;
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
    public ?int $guests = null;

    #[Url(history: true)]
    public ?int $minPrice = null;

    #[Url(history: true)]
    public ?int $maxPrice = null;

    #[Url(history: true)]
    public string $sort = 'recommended';

    #[Url(history: true)]
    public ?string $amenity = null;

    public function updatingSearch(): void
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

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatingAmenity(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'guests', 'minPrice', 'maxPrice', 'sort', 'amenity']);
        $this->resetPage();
    }

    public function render(): View
    {
        $query = Cabin::active()
            ->with(['amenities', 'images']);

        if (! empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('location', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        if (! empty($this->guests) && $this->guests > 0) {
            $query->where('max_guests', '>=', $this->guests);
        }

        if (! empty($this->minPrice) && $this->minPrice > 0) {
            $query->where('price_per_night', '>=', $this->minPrice);
        }

        if (! empty($this->maxPrice) && $this->maxPrice > 0) {
            $query->where('price_per_night', '<=', $this->maxPrice);
        }

        if (! empty($this->amenity)) {
            $query->whereHas('amenities', function ($q) {
                $q->where('slug', $this->amenity);
            });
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

        return view('livewire.cabin-catalog', [
            'cabins' => $cabins,
            'amenitiesList' => $allAmenities,
            'totalCount' => $cabins->total(),
        ]);
    }
}
