<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notifications';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'category_id',
        'title',
        'title_en',
        'img',
        'img_thumbnail',
        'onesignal_id',
        'url_link',
        'to_users',
        'with_id',
        'details',
        'details_en',
        'response_notification',
        'is_active',
        'user_ip',
        'user_pc_info',
        'user_added',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'to_users' => 'array',
        'onesignal_id' => 'array',
        'response_notification' => 'array',
    ];

    /**
     * Get the user who added the notification.
     */
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'user_added');
    }
}
