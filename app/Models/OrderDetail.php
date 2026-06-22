<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'parent_id',
        'product_id',
        'price',
        'amount',
        'total_price',
        'status',
        'is_alternative',
        'replaced_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function alternatives()
    {
        return $this->hasMany(OrderDetail::class, 'replaced_id');
    }

    public function original()
    {
        return $this->belongsTo(OrderDetail::class, 'replaced_id');
    }
}
