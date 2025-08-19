<?php

namespace YourVendor\TourismApi\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'description',
        'destination_id',
        'address',
        'stars',
        'latitude',
        'longitude',
        'image_url',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'stars' => 'integer',
        'latitude' => 'decimal:6',
        'longitude' => 'decimal:6'
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
