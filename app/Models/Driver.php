<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $guarded = [];

    /**
     * Defines a one-to-many relationship with the Order model.
     * A driver can be assigned to multiple orders.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'driver_id', 'id');
    }
}
