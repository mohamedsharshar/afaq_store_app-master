<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BlogTag extends Model implements TranslatableContract, HasMedia
{
    use Translatable, SoftDeletes, InteractsWithMedia;

    protected $translatedAttributes = ['name', 'slug'];

    protected $guarded = [];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_blog_tags');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }
}
