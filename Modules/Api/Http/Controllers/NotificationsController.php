<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationUserStatus;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    use ApiResponse;
    public function index(Request $request){
        $lang = $request->header('lang') ?? 'ar';

        $notifications = Notification::orderBy('id', 'desc')->paginate(10);
        if ($notifications->isEmpty())
        return $this->error( $lang=='ar'?'لا يوجد بيانات':'No records found',200);

        return $this->success($notifications, '');

    }

    public function get_unread_count()
    {
        // dd('sss');
        $userId=Auth::id();

        $get_del_notifations= NotificationUserStatus::where('user_id',$userId)->where('status', 'viewed')->pluck('notification_id')->all();
        // return $get_del_notifations;
        $query= Notification::whereNotIn('id',$get_del_notifations);
        // return $query;

        $results = $query->where(function($q) use ($userId) {
                $q->where('to_users', $userId)
                ->orWhereNull('to_users');
            })->count();

        // return $results;

        if($results) {
            $data['result'] = true;
            $data['error_message'] = '';
            $data['error_message_en'] = '';
            $data['data'] = (int)$results;
        } else {
            $data['result'] = false;
            $data['error_message'] = 'لايوجد بيانات';
            $data['error_message_en'] = 'No Results';
            $data['data'] = 0;
        }

        return $data;
    }

    public function get_notifications_from_onesignal($limit=25,$offset=0,$kind=1)
    {
        return sendedMessage_onesignal_get($limit,$offset);
    }

    public function store(Request $request)
    {
        //dd($request);
        //create viewed notifications
        $notifications_ids=$request->input('notifications_ids');
        $user_id=$request->input('user_id');
        foreach($notifications_ids as $notification_id)
        {
            $data= new NotificationUserStatus();
            $data->type=0;
            $data->user_id=$user_id;
            $data->notification_id= $notification_id;
            $data->user_ip=\Request::ip();
            $data->user_pc_info=$request->header('User-Agent');
            $results=$data->save();
        }
        if($results)
        {
            $data_res['result']=true;
            $data_res['error_message']='تم الحذف بنجاح';
            $data_res['error_message_en']='successfuly deleted';
            $data_res['data']=$results;
            return $data_res;
        }
        else
        {
            $data_res['result']=false;
            $data_res['error_message']='لايوجد بيانات';
            $data_res['error_message_en']='No Results';
            $data_res['data']=array();
            return $data_res;
        }
    }
    public function delete_notification(Request $request)
    {
        //dd($request);
        $notifications_ids=explode(',',$request->input('notifications_ids'));
        $user_id=Auth::id();
        foreach($notifications_ids as $notification_id)
        {
            $data= new NotificationUserStatus();
            $data->user_id=$user_id;
            $data->notification_id= $notification_id;
            $data->status="deleted";
            // $data->user_ip=\Request::ip();
            // $data->user_pc_info=$request->header('User-Agent');
            $results=$data->save();
        }
        if($results)
        {
            $data_res['result']=true;
            $data_res['error_message']='تم الحذف بنجاح';
            $data_res['error_message_en']='successfuly deleted';
            $data_res['data']=$results;
            return $data_res;
        }
        else
        {
            $data_res['result']=false;
            $data_res['error_message']='لايوجد بيانات';
            $data_res['error_message_en']='No Results';
            $data_res['data']=array();
            return $data_res;
        }
    }

    public function show($id, Request $request)
    {
        $lang =$request->input('lang');
        $selct=array();
        if($lang =='ar')
        {
            $selct=array('id',  'with_id', 'name','details', 'url_link', 'img');
        }else
        {
            $selct=array('id',   'with_id', 'name_en as name','details_en as details', 'url_link', 'img');
        }
        $result= Notification::select($selct)->find($id);
        if(count($result))
        {
            $data['result']=true;
            $data['error_message']='';
            $data['error_message_en']='';
            $data['data']=$result;
            return $data;
        }
        else
        {
            $data['result']=false;
            $data['error_message']='لايوجد بيانات';
            $data['error_message_en']='No Results';
            $data['data']=array();
            return $data;
        }
    }
}
