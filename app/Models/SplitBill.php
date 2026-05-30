<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SplitBill extends Model
{
    protected $table = 'split_bills';

    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'status'
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
