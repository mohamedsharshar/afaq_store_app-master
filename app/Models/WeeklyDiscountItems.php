<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyDiscountItems extends Model
{
    protected $table = 'weekly_discount_items';
    protected $guarded = [];



    public function product()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }

    public function weeklyDiscount()
    {
        return $this->belongsTo(WeeklyDiscount::class, 'weekly_discount_id');
    }
    public function scopeActive($query)
    {
        return $query->whereHas('weeklyDiscount', function ($q) {
            $q->where('status', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now());
        });
    }
}
