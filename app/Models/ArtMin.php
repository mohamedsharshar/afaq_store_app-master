<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class ArtMin extends Model implements TranslatableContract
{
    
    use Translatable, SoftDeletes;

    protected $translatedAttributes = ['name', 'details'];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }

}
