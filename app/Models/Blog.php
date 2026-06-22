<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Blog extends Model implements TranslatableContract, HasMedia
{

    use Translatable, SoftDeletes, InteractsWithMedia;

    protected $guarded = [];

    protected $translatedAttributes = [
        'title',
        // 'slug',
        'excerpt',
        'content',
        'meta_title',
        'meta_description'
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'published_date' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_blog_tags');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();

        });
    }

    public function approvedComments()
    {
        return $this->hasMany(BlogComment::class)->where('is_approved', true);
    }

    public function getCommentsCountAttribute(): int
    {
        return $this->comments()->count();
    }

    public function getTranslatableAttributes(): array
    {
        return $this->translatedAttributes;
    }


}
