<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'category_id',
        'subcategory_id',
        'name',
        'description',
        'price',
        'image',
        'video_url',
        'dietary_tags',
        'allergens',
        'calories',
        'availability_schedule',
        'is_active'
    ];

    protected $casts = [
        'dietary_tags' => 'array',
        'allergens' => 'array',
        'availability_schedule' => 'array',
        'price' => 'float',
        'is_active' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function modifierGroups()
    {
        return $this->belongsToMany(ModifierGroup::class, 'product_modifier_group');
    }
}
