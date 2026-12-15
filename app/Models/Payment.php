<?php

namespace App\Models;

use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $booking_id
 * @property string $payment_reference
 * @property string $payment_method
 * @property int $amount
 * @property string $status
 * @property Carbon|null $paid_at
 * @property array<string, mixed>|null $payment_details
 * @property string|null $snap_token
 * @property string|null $snap_redirect_url
 * @property string|null $transaction_id
 * @property string|null $payment_type
 * @property string|null $fraud_status
 * @property bool $refund_required
 * @property bool $is_demo
 * @property Carbon|null $expires_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Booking $booking
 * @property-read Collection<int, PaymentAttempt> $attempts
 */
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'booking_id',
        'payment_reference',
        'payment_method',
        'amount',
        'status',
        'paid_at',
        'payment_details',
        'snap_token',
        'snap_redirect_url',
        'transaction_id',
        'payment_type',
        'fraud_status',
        'refund_required',
        'is_demo',
        'expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'payment_details' => 'array',
            'refund_required' => 'boolean',
            'is_demo' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Auto-generate a payment reference before creating.
     */
    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (empty($payment->payment_reference)) {
                $payment->payment_reference = 'PAY-'.date('Ym').'-'.strtoupper(Str::random(6));
            }
        });
    }

    /**
     * The booking associated with this payment.
     *
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class)->withTrashed();
    }

    /**
     * Every Midtrans transaction attempt made for this payment.
     *
     * @return HasMany<PaymentAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class)->orderBy('attempt_number');
    }

    /**
     * The most recent attempt, regardless of its status.
     */
    public function latestAttempt(): ?PaymentAttempt
    {
        return $this->attempts()->reorder()->orderByDesc('attempt_number')->first();
    }

    /**
     * The attempt the guest should currently be paying with, if any.
     */
    public function reusableAttempt(): ?PaymentAttempt
    {
        $attempt = $this->latestAttempt();

        return $attempt instanceof PaymentAttempt && $attempt->isReusable() ? $attempt : null;
    }

    /**
     * Check if payment is verified.
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    /**
     * Whether the payment is still waiting for the guest.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Whether no further Midtrans notification can change this payment
     * without a manual intervention.
     */
    public function isFinal(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_FAILED, self::STATUS_EXPIRED], true);
    }

    /**
     * Mark this payment as paid and update the parent booking.
     *
     * @deprecated Never settle a payment from application code. Settlement is
     *             only applied from a verified Midtrans notification
     *             (MidtransNotificationHandler). Kept for backwards
     *             compatibility and guarded against cancelled bookings.
     */
    public function markAsPaid(): void
    {
        if ($this->isPaid() || $this->booking->status === Booking::STATUS_CANCELLED) {
            return;
        }

        $this->update([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
        ]);

        $this->booking->update([
            'status' => Booking::STATUS_CONFIRMED,
        ]);
    }
}
