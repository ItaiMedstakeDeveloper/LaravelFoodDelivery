<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Area extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the delivery prices for this area
     */
    public function deliveryPrices(): HasMany
    {
        return $this->hasMany(AreaDeliveryPrice::class);
    }

    /**
     * Get all clients (restaurants) that deliver to this area through the pivot table
     */
    public function restaurants(): BelongsToMany
    {
        return $this->belongsToMany(
            Client::class,
            'area_delivery_prices',
            'area_id',
            'restaurant_id'
        )
        ->withPivot('delivery_price', 'estimated_delivery_time', 'is_active')
        ->withTimestamps();
    }
}
