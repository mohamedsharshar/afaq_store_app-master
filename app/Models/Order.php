<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Order extends Model
{
    use SoftDeletes;
      protected $guarded =[];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

   public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function accept()
    {

        $this->update([
            'status' => 'preparing',
            'preparation_started_at' => now(),
        ]);

        return $this;
    }

    public function reject()
    {
        $this->update([
            'preparer_id' => null,
            'status' => 'pending',
            'assigned_at' => null,
        ]);

        return $this;
    }

    public static function generateNextOrderNumber($userId = null)
    {
        $userId = $userId ?? Auth::id();

        $lastOrder = self::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastOrder) {
            $nextNumber = (int)$lastOrder->order_num + 1;
        } else {
            $nextNumber = 1;
        }

        return $nextNumber;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_num)) {
                $order->order_num = self::generateNextOrderNumber($order->user_id);
            }
        });
    }
}
