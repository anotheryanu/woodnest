<?php

namespace App\Models;

use Database\Factories\PaymentAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One Midtrans transaction attempt. A Midtrans order_id can only be used
 * once, so every retry gets a fresh attempt with its own order_id.
 *
 * @property int $id
 * @property int $payment_id
 * @property int $attempt_number
 * @property string $order_id
 * @property string $status
 * @property int $gross_amount
 * @property string $currency
 * @property string|null $snap_token
 * @property string|null $snap_redirect_url
 * @property string|null $midtrans_transaction_id
 * @property string|null $payment_type
 * @property string|null $fraud_status
 * @property Carbon|null $expires_at
 * @property Carbon|null $paid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Payment $payment
 */
class PaymentAttempt extends Model
{
    /** @use HasFactory<PaymentAttemptFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'payment_id',
        'attempt_number',
        'order_id',
        'status',
        'gross_amount',
        'currency',
        'snap_token',
        'snap_redirect_url',
        'midtrans_transaction_id',
        'payment_type',
        'fraud_status',
        'expires_at',
        'paid_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'gross_amount' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * The payment this attempt belongs to.
     *
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Whether the Snap token can still be shown to the guest.
     */
    public function isReusable(): bool
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        if (! is_string($this->snap_token) || $this->snap_token === '') {
            return false;
        }

        return $this->expires_at === null || $this->expires_at->isFuture();
    }

    /**
     * Whether Midtrans can no longer settle this attempt.
     */
    public function isFinal(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_FAILED, self::STATUS_EXPIRED], true);
    }
}
