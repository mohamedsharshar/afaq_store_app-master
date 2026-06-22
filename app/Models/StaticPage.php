<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StaticPage extends Model implements TranslatableContract , HasMedia
{
    use InteractsWithMedia;
    
    use HasFactory, SoftDeletes;
    use Translatable;

    protected $table = 'static_pages';

    protected $guarded = [];

    public $translatedAttributes = ['name', 'details'];
    const TYPE_ABOUT = 'about';
    const TYPE_EXPERIANCE = 'experiance';
    const TYPE_SERVICES = 'services';
    const TYPE_WHY_WE_ARE_THE_BEST = 'why_we_are_the_best';
    const TYPE_BRANDS = 'brands';
    const TYPE_RETURUN_POLICY = 'return_policy';
    const TYPE_COUNTER = 'counters';

    public static function getTypes(): array
    {
        return [
            self::TYPE_EXPERIANCE => __('ms_lang.type_experiance'),
            self::TYPE_ABOUT => __('ms_lang.type_about'),
            self::TYPE_SERVICES => __('ms_lang.type_services'),
            self::TYPE_WHY_WE_ARE_THE_BEST => __('ms_lang.why_we_are_the_best'),
            self::TYPE_BRANDS => __('ms_lang.brands'),
            self::TYPE_RETURUN_POLICY => __('ms_lang.return_policy'),
            self::TYPE_COUNTER => __('ms_lang.counters'),
        ];
    }
    public static function getTypeOptions(): array
    {
        return self::getTypes();
    }

    public static function getTypeLabel(string $type): string
    {
        return self::getTypes()[$type] ?? $type;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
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

    public function getTypeDisplayAttribute(): ?string
    {
        return self::getTypes()[$this->type] ?? $this->type;
    }

    public function isType(string $type): bool
    {
        return $this->type === $type;
    }

}
