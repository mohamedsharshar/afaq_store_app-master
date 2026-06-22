<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as ContractsTranslatable;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Sale extends Model implements ContractsTranslatable, HasMedia
{
    use SoftDeletes;
    use Translatable;
    use InteractsWithMedia;
    protected $translatedAttributes = ['name', 'details'];
    protected $guarded = [];

    protected $dates = [
        'ends_at',
    ];

    protected $casts = [
        'ends_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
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

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            });
    }

    public function activeProducts()
    {
        return $this->belongsToMany(Product::class)
            ->where('is_active', true);
    }

    public function getIsRunningAttribute()
    {
        return $this->is_active &&
            (is_null($this->ends_at) || $this->ends_at >= now());
    }
}
