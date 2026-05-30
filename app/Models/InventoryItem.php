<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $table = 'inventory_items';

    protected $fillable = [
        'tenant_id',
        'branch_id',
        'name',
        'quantity',
        'unit',
        'low_stock_threshold',
        'supplier_id'
    ];

    protected $casts = [
        'quantity' => 'float',
        'low_stock_threshold' => 'float',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
