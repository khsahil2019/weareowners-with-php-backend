<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'table_id',
        'customer_id',
        'cashier_id',
        'waiter_id',
        'driver_id',
        'order_type',
        'status',
        'subtotal',
        'discount',
        'tax',
        'service_charge',
        'delivery_fee',
        'total_amount',
        'payment_status',
        'payment_method',
        'commission_amount',
        'special_instructions',
        'otp_verification'
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount' => 'float',
        'tax' => 'float',
        'service_charge' => 'float',
        'delivery_fee' => 'float',
        'total_amount' => 'float',
        'commission_amount' => 'float',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function waiter()
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function splitBills()
    {
        return $this->hasMany(SplitBill::class);
    }
}
