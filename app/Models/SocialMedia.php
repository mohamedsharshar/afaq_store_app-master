<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class SocialMedia extends Model
{
    use SoftDeletes;
    protected $table = 'social_media';

    protected $guarded = [];

    public function added_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }

    // Additional methods or relationships can be defined here
}
