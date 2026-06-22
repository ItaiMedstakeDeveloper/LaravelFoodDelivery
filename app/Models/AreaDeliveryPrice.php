<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AreaDeliveryPrice extends Model
{
    protected $table = 'area_delivery_prices';

    protected $fillable = [
        'area_id',
        'restaurant_id',
        'delivery_price',
        'estimated_delivery_time',
        'is_active',
    ];

    protected $casts = [
        'delivery_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the area associated with this delivery price
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Get the client (restaurant) associated with this delivery price
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'restaurant_id');
    }
}
