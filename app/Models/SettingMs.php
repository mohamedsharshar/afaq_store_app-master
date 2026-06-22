<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContracts;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SettingMs extends Model implements TranslatableContracts , HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;
    use Translatable;

    protected $translatedAttributes = ['name', 'address'];
    protected $guarded = [];
    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function country()
    {
        return $this->belongsTo(CountryCity::class, 'country_id');
    }
}
