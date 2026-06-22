<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Advertising extends Model implements TranslatableContract, HasMedia
{
    use Translatable, SoftDeletes, InteractsWithMedia;
    
    protected $translatedAttributes = ['name', 'details'];
    protected $guarded = [];
    
    // Add fallback configuration
    public $useTranslationFallback = true;
    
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
    
    // Override the getAttribute method to handle null values
    public function getAttribute($key)
    {
        if (in_array($key, $this->translatedAttributes)) {
            $value = $this->getTranslation($key, app()->getLocale(), false);
            
            // If translation doesn't exist, try fallback locale or return empty string
            if ($value === null) {
                $value = $this->getTranslation($key, config('app.fallback_locale'), false) ?? '';
            }
            
            return $value;
        }
        
        return parent::getAttribute($key);
    }
}