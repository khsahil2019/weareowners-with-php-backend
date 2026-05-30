<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemModifier extends Model
{
    protected $table = 'order_item_modifiers';

    protected $fillable = [
        'order_item_id',
        'modifier_id',
        'price'
    ];

    protected $casts = [
        'price' => 'float',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function modifier()
    {
        return $this->belongsTo(Modifier::class);
    }
}
