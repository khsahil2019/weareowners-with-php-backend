<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'company_name',
        'slug',
        'logo',
        'custom_domain',
        'ssl_status',
        'status',
        'theme_settings',
        'subscription_plan_id',
        'feature_flags',
        'trial_ends_at',
        'subscription_ends_at'
    ];

    protected $casts = [
        'theme_settings' => 'array',
        'feature_flags' => 'array',
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function tables()
    {
        return $this->hasMany(RestaurantTable::class);
    }

    public function categories()
    {
        return $this->hasMany(MenuCategory::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
