<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'tenant_id',
        'name',
        'address',
        'phone',
        'email',
        'operating_hours',
        'latitude',
        'longitude',
        'status'
    ];

    protected $casts = [
        'operating_hours' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function tables()
    {
        return $this->hasMany(RestaurantTable::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }
}
