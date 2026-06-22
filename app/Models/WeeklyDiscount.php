<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class WeeklyDiscount extends Model
{
    protected $table = 'weekly_discount';
    protected $guarded = [];


    public function items()
    {
        return $this->hasMany(WeeklyDiscountItems::class, 'weekly_discount_id');
    }


    public function activeProducts()
    {
        return $this->hasManyThrough(
            Product::class,
            WeeklyDiscountItems::class,
            'weekly_discount_id',
            'id',
            'id',
            'item_id'
        )->where(function ($query) {
            $query->where('weekly_discount.status', true)
                ->where('weekly_discount.start_date', '<=', Carbon::now())
                ->where('weekly_discount.end_date', '>=', Carbon::now());
        });
    }
    //---------------------------------------------------
    public function scopeActive($query)
    {
        return $query->where('status', true)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    //---------------------------------------------------
    public function getIsActiveAttribute(): bool
    {
        return $this->status &&
            $this->start_date <= Carbon::now() &&
            $this->end_date >= Carbon::now();
    }


    public function weeklyDiscountItems()
    {
        return $this->hasMany(WeeklyDiscountItems::class, 'weekly_discount_id','id');
    }
}
