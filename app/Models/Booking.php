<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_code',
        'user_id',
        'cabin_id',
        'check_in_date',
        'check_out_date',
        'total_nights',
        'guests_count',
        'nightly_price',
        'cleaning_fee',
        'service_fee',
        'total_amount',
        'status',
        'special_requests',
        'cancelled_at',
        'cancellation_reason',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'total_nights' => 'integer',
            'guests_count' => 'integer',
            'nightly_price' => 'decimal:2',
            'cleaning_fee' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * Auto-generate a clean booking code like WN-202611-ABCD before creating.
     */
    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = self::generateUniqueCode();
            }
        });
    }

    /**
     * Generate an elegant, non-colliding booking reference.
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = 'WN-'.date('Ym').'-'.strtoupper(Str::random(5));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * The guest who placed the booking.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The cabin reserved.
     *
     * @return BelongsTo<Cabin, $this>
     */
    public function cabin(): BelongsTo
    {
        return $this->belongsTo(Cabin::class)->withTrashed();
    }

    /**
     * Payment record for this booking.
     *
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Review left for this booking.
     *
     * @return HasOne<Review, $this>
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Scope query to active bookings (pending or confirmed).
     *
     * @param  Builder<Booking>  $query
     * @return Builder<Booking>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Scope query to find any active bookings overlapping with a requested date range.
     *
     * @param  Builder<Booking>  $query
     * @param  string  $checkIn  Date in YYYY-MM-DD
     * @param  string  $checkOut  Date in YYYY-MM-DD
     * @return Builder<Booking>
     */
    public function scopeOverlapping(Builder $query, int $cabinId, string $checkIn, string $checkOut): Builder
    {
        return $query->where('cabin_id', $cabinId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in_date', '<', $checkOut)
            ->where('check_out_date', '>', $checkIn);
    }

    /**
     * Check if the booking has been confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if the stay is completed and can receive a review.
     */
    public function canBeReviewed(): bool
    {
        return $this->status === 'completed'
            && ! $this->review()->exists();
    }
}
