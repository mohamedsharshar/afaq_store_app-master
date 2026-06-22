<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BlogComment extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;
    protected $guarded = [];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    public function parent()
    {
        return $this->belongsTo(BlogComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(BlogComment::class, 'parent_id');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_ip = request()->ip();
            $record->blog->comments_count += 1;
        });
    }

    public function children()
    {
        return $this->hasMany(BlogComment::class, 'parent_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }
}
