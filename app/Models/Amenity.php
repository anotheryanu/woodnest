<?php

namespace App\Models;

use Database\Factories\AmenityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Amenity extends Model
{
    /** @use HasFactory<AmenityFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'category',
    ];

    /**
     * Cabins that have this amenity.
     *
     * @return BelongsToMany<Cabin, $this>
     */
    public function cabins(): BelongsToMany
    {
        return $this->belongsToMany(Cabin::class, 'cabin_amenity');
    }
}
