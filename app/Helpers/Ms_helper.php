<?php

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\SettingMs;
use App\Models\SocialMedia;
use App\Models\WeeklyDiscountItems;
use Illuminate\Support\Facades\Cache;

if (!function_exists('getParentCategories')) {

    function getParentCategories($activeOnly = true)
    {
        $query = Category::whereNull('parent_id');

        if ($activeOnly) {
            $query->where('is_active', Category::STATUS_ACTIVE);
        }

        return $query->get();
    }
}

if (!function_exists('getChildCategories')) {

    function getChildCategories($activeOnly = true, $parentId = null)
    {
        $query = Category::whereNotNull('parent_id');

        if ($parentId !== null) {
            $query->where('parent_id', $parentId);
        }

        if ($activeOnly) {
            $query->where('status', Category::STATUS_ACTIVE);
        }

        return $query->get();
    }
}

//---------------------------------------------------
function ms_setting()
{

    $locale = app()->getLocale();
    $setting = SettingMs::with('translations')->first();
    return $setting;
}


function get_all_categories()
{
    $locale = app()->getLocale() ?? 'ar';
    $categories = Cache::remember("home:categories:$locale", 600, function () {
        return Category::withTranslation()
            ->with('media')
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->with([
                'sub_categories' => function ($query) {
                    $query->withTranslation()
                        ->with('media')
                        ->where('is_active', 1)
                        ->whereNull('deleted_at')
                        ->orderBy('ord');
                }
            ])
            ->orderBy('ord')
            ->get();
    });
    return $categories;
}

if (!function_exists('getSocialMedia')) {

    function getSocialMedia()
    {

        return SocialMedia::where('is_active', true)->get();
    }
}



function img_chk_exist($img, $default_img = 'site/images/logo1.png')
{   //public/
    if (file_exists('site/images/' . $img) && !empty($img)) {
        $src_go = url('site/images/' . $img);
    } else {
        $src_go = url($default_img);
    }
    return $src_go;
}

function sendMessage_onesignal_2app($type = '1', $title = 'MSO', $message = 'MSO', $img = 'uploads/logo.png', $title_en = 'MSO', $message_en = 'MSO', $data_send = array(), $users = array())
{
    $data_send["type"] = (int)$type;
    $data_send["title"] = $title;
    $data_send["title_en"] = $title_en;
    $data_send["img"] = img_chk_exist($img);
    $data_send["message"] = $message;
    $data_send["message_en"] = $message_en;
    //end data
    $content = ["en" => $message];
    $headings = ["en" => $title];

    $fields = array(
        'app_id' => config('onesignal.appId'),
        'data' => $data_send,
        'isAndroid' => config('onesignal.send_2android'),
        'isIos' => config('onesignal.send_2ios'),
        'content_available' => true,
        'small_icon'    => 'ic_launcher-web',
        // 'channel_mode' =>"Fromlist",
        'contents' => $content,
        'headings' => $headings, //<---- include it to request
        // 'channel_id'=> 'f59a935c-5453-4bf9-b685-d9933604c59d',

        // 'priority' => 10,
    );

    if (empty($users)) {

        $fields['included_segments'] = array('All');
        // $fields['include_player_ids']='f59a935c-5453-4bf9-b685-d9933604c59d';
        // $fields['include_player_ids']='';
    } else {
        $fields['include_player_ids'] = $users;
    }
    $fields = json_encode($fields);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Basic ' . config("onesignal.reset_api_key") . ''
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;

    curl_exec($ch);
    curl_close($ch);
    return $response;
}


function get_product_discount($product_id)
{
    $now = now();

    $discountItem = WeeklyDiscountItems::where('item_id', $product_id)
        ->where('type', 1)
        ->whereHas('weeklyDiscount', function ($query) use ($now) {
            $query->where('status', true)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now);
        })
        ->first();

    return $discountItem ? $discountItem->discount : 0;
}
//------------------------------------------
function get_product_discount_value($product_id)
{
    $now = now();

    $discountItem = WeeklyDiscountItems::where('item_id', $product_id)
        ->where('type', 1)
        ->whereHas('weeklyDiscount', function ($query) use ($now) {
            $query->where('status', true)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now);
        })
        ->first();

    $discount = $discountItem ? $discountItem->discount : 0;

    $product = Product::find($product_id);
    $price = $product->selling_price;
    $discountedPrice = $price - ($price * ($discount / 100));
    return $discountedPrice;
}


function is_favorite($user_id, $product_id)
{
    return Favorite::where('user_id', $user_id)->where('product_id', $product_id)->exists() ? 1 : 0;
}

function sendedMessage_onesignal_get($limit = 25, $offset = 0, $kind = 1)
{
    $app_id = config('onesignal.appId');
    $reset_api_key = config('onesignal.reset_api_key');
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://onesignal.com/api/v1/notifications?app_id=" . $app_id . "&limit=" . $limit . "&offset=" . $offset . "",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "authorization: Basic " . $reset_api_key . "",
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    return json_decode($response);
}
