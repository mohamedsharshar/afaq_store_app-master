<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class CountryCity extends Model implements TranslatableContract
{
    use Translatable, SoftDeletes;

    protected $table = 'countries_cities';

    protected $guarded = [];
    public $translatedAttributes = ['name', 'currency_code'];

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
}
