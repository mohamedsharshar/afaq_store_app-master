<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'user_id' => $this->id,
            'user_name' => $this->name,
            'user_email' => $this->email,
            'user_phone' => $this->phone,
            'user_lat' => $this->lat,
            'user_long' => $this->long,
            'user_address' => $this->address,
            'user_lang' => $this->user_lang,
            'user_status' => $this->status,
            'user_active' => (bool) $this->is_active,
            'user_img' => $this->getFirstMediaUrl('user_avatar') ?: url('uploads/avatar.png'),
            'user_type' => $this->getRoleType(),
            'user_role_id' => $this->role_id,

        ];
    }

    private function getRoleType(): string
    {
        return match($this->role_id) {
            User::ADMIN => 'admin',
            User::USER => 'user',
            User::PREPARER => 'preparer',
            default => 'unknown',
        };
    }
}


