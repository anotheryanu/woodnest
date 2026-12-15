<?php

namespace App\Models;

use Database\Factories\CabinFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cabin extends Model
{
    /** @use HasFactory<CabinFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'location',
        'address',
        'price_per_night',
        'cleaning_fee',
        'max_guests',
        'bedrooms',
        'beds',
        'bathrooms',
        'featured_image',
        'is_featured',
        'is_active',
        'rating_cache',
        'reviews_count',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_night' => 'integer',
            'cleaning_fee' => 'integer',
            'bathrooms' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'rating_cache' => 'decimal:2',
            'max_guests' => 'integer',
            'bedrooms' => 'integer',
            'beds' => 'integer',
            'reviews_count' => 'integer',
        ];
    }

    /**
     * Gallery images for this cabin.
     *
     * @return HasMany<CabinImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CabinImage::class)->orderBy('sort_order');
    }

    /**
     * Amenities available at this cabin.
     *
     * @return BelongsToMany<Amenity, $this>
     */
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'cabin_amenity');
    }

    /**
     * Bookings made for this cabin.
     *
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Reviews submitted for this cabin.
     *
     * Archived demo reviews are excluded so they can never be presented as
     * genuine guest feedback nor counted in the rating cache.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)
            ->where('is_published', true)
            ->where('is_demo', false);
    }

    /**
     * Scope query to only include active cabins.
     *
     * @param  Builder<Cabin>  $query
     * @return Builder<Cabin>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope query to featured cabins on the landing page.
     *
     * @param  Builder<Cabin>  $query
     * @return Builder<Cabin>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    /**
     * Scope query to cabins available for a specific date range.
     * Uses the industry standard non-overlapping formula:
     * Exclude cabins that have active bookings where check_in < $checkOut AND check_out > $checkIn.
     *
     * @param  Builder<Cabin>  $query
     * @param  string  $checkIn  Date in YYYY-MM-DD
     * @param  string  $checkOut  Date in YYYY-MM-DD
     * @return Builder<Cabin>
     */
    public function scopeAvailableForDates(Builder $query, string $checkIn, string $checkOut): Builder
    {
        return $query->whereDoesntHave('bookings', function (Builder $bQuery) use ($checkIn, $checkOut) {
            $bQuery->whereIn('status', ['pending', 'confirmed'])
                ->where('check_in_date', '<', $checkOut)
                ->where('check_out_date', '>', $checkIn);
        });
    }

    /**
     * Check if this specific cabin is available for a date range.
     */
    public function isAvailableForDates(string $checkIn, string $checkOut): bool
    {
        return ! $this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in_date', '<', $checkOut)
            ->where('check_out_date', '>', $checkIn)
            ->exists();
    }

    /**
     * Recalculate and update the cached rating and review count.
     */
    public function updateRatingCache(): void
    {
        $avg = $this->reviews()->where('is_published', true)->avg('rating') ?? 0.00;
        $count = $this->reviews()->where('is_published', true)->count();

        $this->updateQuietly([
            'rating_cache' => round((float) $avg, 2),
            'reviews_count' => $count,
        ]);
    }
}
