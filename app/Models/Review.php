<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'cabin_id',
        'user_id',
        'rating',
        'cleanliness_rating',
        'comfort_rating',
        'location_rating',
        'comment',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'cleanliness_rating' => 'integer',
            'comfort_rating' => 'integer',
            'location_rating' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Keep the cabin rating cache automatically updated on review changes.
     */
    protected static function booted(): void
    {
        static::saved(function (Review $review) {
            $review->cabin->updateRatingCache();
        });

        static::deleted(function (Review $review) {
            $review->cabin->updateRatingCache();
        });
    }

    /**
     * The verified booking for which this review was written.
     *
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * The cabin reviewed.
     *
     * @return BelongsTo<Cabin, $this>
     */
    public function cabin(): BelongsTo
    {
        return $this->belongsTo(Cabin::class);
    }

    /**
     * The guest who authored this review.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
