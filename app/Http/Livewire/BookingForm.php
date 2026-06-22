<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Booking;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingForm extends Component
{
    public $start_time;
    public $end_time;
    public $success = false;

    public function submit()
    {
        $user = Auth::user();
        // تعيين أدمن تلقائي (أول أدمن موجود)
        $admin = \App\Models\User::where('role', 'admin')->first();
        // إنشاء غرفة دردشة
        $chatRoom = ChatRoom::create([
            'type' => 'support',
            'name' => 'دردشة دعم - ' . $user->name,
            'created_by' => $user->id,
        ]);
        // إنشاء الحجز
        Booking::create([
            'user_id' => $user->id,
            'admin_id' => $admin?->id,
            'chat_room_id' => $chatRoom->id,
            'start_time' => Carbon::parse($this->start_time),
            'end_time' => Carbon::parse($this->end_time),
            'status' => 'pending',
        ]);
        $this->success = true;
    }

    public function render()
    {
        return view('livewire.booking-form');
    }
}
