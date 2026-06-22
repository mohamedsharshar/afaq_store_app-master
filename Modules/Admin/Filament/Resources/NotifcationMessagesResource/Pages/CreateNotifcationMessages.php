<?php

namespace Modules\Admin\Filament\Resources\NotifcationMessagesResource\Pages;

use Modules\Admin\Filament\Resources\NotifcationMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNotifcationMessages extends CreateRecord
{
    protected static string $resource = NotifcationMessagesResource::class;

     protected function mutateFormDataBeforeCreate(array $data): array
    {

        return [
            'title' => 'New Notification',
            'title_en' => 'New Notification',
            'details' => $data['details'],
            'details_en' => $data['details'],
            'is_active' => 1,
        ];
    }


    protected function afterCreate(): void
    {
        $users_onesignal_arr=array();
        $to_users=null;
        $users_onesignal=$this->data['user_ids'];
        foreach ($users_onesignal as $user_onesignal) {
            if(!empty($user_onesignal))
            {
                $users_onesignal_arr[]=$user_onesignal;
            }
        }
        $to_users=json_encode(array_keys($users_onesignal));

        $message = $this->data['details'];
        $send_notifi=sendMessage_onesignal_2app('public', '',$message,null,'','',[],$users_onesignal_arr);
     //   dd($send_notifi);

        $data_notifi = new \App\Models\Notification();
        $data_notifi->type = 'public';
        $data_notifi->with_id = 0;
        $data_notifi->to_users = $to_users;
        $data_notifi->title =$this->data['title'];
        $data_notifi->title_en =$this->data['title'];
        $data_notifi->details = $message;
        $data_notifi->details_en = $this->data['details'];
        $data_notifi->response_notification = $send_notifi;
        $data_notifi->save();
    }
}
