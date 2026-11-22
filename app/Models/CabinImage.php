<?php

namespace App\Models;

use Database\Factories\CabinImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CabinImage extends Model
{
    /** @use HasFactory<CabinImageFactory> */
    use HasFactory;

    protected $fillable = [
        'cabin_id',
        'image_url',
        'caption',
        'sort_order',
        'is_cover',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_cover' => 'boolean',
        ];
    }

    /**
     * The cabin that owns this image.
     *
     * @return BelongsTo<Cabin, $this>
     */
    public function cabin(): BelongsTo
    {
        return $this->belongsTo(Cabin::class);
    }
}
