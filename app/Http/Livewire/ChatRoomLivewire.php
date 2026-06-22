<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Chat;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;

class ChatRoomLivewire extends Component
{
    public $roomId;
    public $message;

    public function sendMessage()
    {
        $user = Auth::user();
        Chat::create([
            'room_id' => $this->roomId,
            'sender_id' => $user->id,
            'message' => $this->message,
            'message_type' => 'text',
        ]);
        $this->message = '';
    }

    public function render()
    {
        $messages = Chat::where('room_id', $this->roomId)->orderBy('created_at')->get();
        return view('livewire.chat-room-livewire', compact('messages'));
    }
}
