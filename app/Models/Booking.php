<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $booking_code
 * @property int $user_id
 * @property int $cabin_id
 * @property Carbon $check_in_date
 * @property Carbon $check_out_date
 * @property int $total_nights
 * @property int $guests_count
 * @property int $nightly_price
 * @property int $cleaning_fee
 * @property int $service_fee
 * @property int $total_amount
 * @property string $status
 * @property bool $is_demo
 * @property string|null $special_requests
 * @property Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Cabin|null $cabin
 * @property-read Payment|null $payment
 * @property-read User|null $user
 */
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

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
        'is_demo',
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
            'nightly_price' => 'integer',
            'cleaning_fee' => 'integer',
            'service_fee' => 'integer',
            'total_amount' => 'integer',
            'is_demo' => 'boolean',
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

    /**
     * Scope query to exclude archived demo bookings.
     *
     * @param  Builder<Booking>  $query
     * @return Builder<Booking>
     */
    public function scopeExcludingDemo(Builder $query): Builder
    {
        return $query->where('is_demo', false);
    }

    /**
     * Whether this booking still counts as an upcoming stay.
     */
    public function isUpcoming(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)
            && $this->check_out_date->gte(now()->startOfDay());
    }

    /**
     * Whether the guest is allowed to cancel this booking.
     */
    public function canBeCancelled(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)) {
            return false;
        }

        if ($this->check_in_date->lt(now()->startOfDay())) {
            return false;
        }

        return ! $this->hasPaidPayment();
    }

    /**
     * Human readable explanation of why cancellation is blocked.
     */
    public function cancellationBlockedReason(): ?string
    {
        if ($this->canBeCancelled()) {
            return null;
        }

        return match (true) {
            $this->status === self::STATUS_CANCELLED => 'This booking has already been cancelled.',
            $this->status === self::STATUS_COMPLETED => 'Completed stays cannot be cancelled.',
            $this->check_in_date->lt(now()->startOfDay()) => 'Stays that have already started or ended cannot be cancelled.',
            $this->hasPaidPayment() => 'This booking has already been paid. Refund rules are not available yet, so please contact our concierge.',
            default => 'This booking can no longer be cancelled.',
        };
    }

    /**
     * Whether a settled payment exists for this booking.
     */
    public function hasPaidPayment(): bool
    {
        if ($this->relationLoaded('payment')) {
            return $this->payment?->isPaid() ?? false;
        }

        return $this->payment()->where('status', 'paid')->exists();
    }

    /**
     * Whether the guest still needs to pay for this booking.
     */
    public function hasOutstandingPayment(): bool
    {
        if ($this->is_demo) {
            return false;
        }

        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        if ($this->check_in_date->lt(now()->startOfDay())) {
            return false;
        }

        return ! $this->hasPaidPayment();
    }
}
