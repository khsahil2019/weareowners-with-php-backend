<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModifierGroup extends Model
{
    protected $table = 'modifier_groups';

    protected $fillable = [
        'tenant_id',
        'branch_id',
        'name',
        'min_selection',
        'max_selection'
    ];

    public function modifiers()
    {
        return $this->hasMany(Modifier::class, 'modifier_group_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_modifier_group');
    }
}
