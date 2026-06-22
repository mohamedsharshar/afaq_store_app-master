<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements TranslatableContract, HasMedia
{
    use InteractsWithMedia;


    use SoftDeletes;
    use Translatable;

    protected $translatedAttributes = ['name', 'details'];

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    const CATEGORY_COSMETICS       = 1;
    const CATEGORY_MEDICAL         = 2;
    const CATEGORY_SKINCARE        = 3;
    const CATEGORY_BABY            = 4;
    const CATEGORY_STATIONERY      = 5;
    const CATEGORY_CLEANING        = 6;


    public static function statuses()
    {
        return [
            self::STATUS_ACTIVE => __('ms_lang.Active'),
            self::STATUS_INACTIVE => __('ms_lang.Inactive'),
        ];
    }

    protected $guarded = [];

    public function parent_category()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function sub_categories()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
