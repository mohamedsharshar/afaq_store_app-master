<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationUserStatus extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notification_user_statuses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'notification_id',
        'status',
    ];

    /**
     * Get the user associated with the notification status.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the notification associated with the status.
     */
    public function notification()
    {
        return $this->belongsTo(Notification::class);
    }

    public $timestamps=false;
    public function get_new()
    {
        $result = new NotificationUserStatus();
        $result->notification_id=0;
        $result->user_id=0;
        $result->status=0;
        return $result;
    }
}
