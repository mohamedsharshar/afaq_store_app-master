<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Coupon extends Model
{
    use SoftDeletes;

    protected $guarded = [];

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
