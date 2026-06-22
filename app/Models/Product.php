<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContracts;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements TranslatableContracts, HasMedia
{
    use SoftDeletes;
    use Translatable;
    use InteractsWithMedia;

    protected $translatedAttributes = ['name', 'description'];

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function is_favorite() {
        return $this->hasOne(Favorite::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'product_id', 'user_id');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }


    public function discountItems()
    {
        return $this->hasMany(WeeklyDiscountItems::class, 'item_id');
    }

    public function activeDiscounts()
    {
        return $this->hasMany(WeeklyDiscountItems::class, 'item_id')
            ->whereHas('weeklyDiscount', function ($query) {
                $query->where('status', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
            });
    }

    public function getActiveDiscountAttribute()
    {
        return $this->activeDiscounts()->first();
    }
}
