<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderDetail;
use App\Models\StaticPage;
use App\Models\Subject;
use App\Models\User;
use App\Models\Advertising;
use App\Models\Coupon;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\UserAddress;
use Hashids\Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{

    public function account()
    {
       // dd('account');
        $user = Auth::user('site');
        $address =  UserAddress::where(['user_id' => $user->id, 'is_default' => 1])->first();
        // dd($address);
        return view('site::pages.user.account', compact('user', 'address'));
    }

    //------------------------------------------------------------
    public function dashbaord()
    {
        $favorite = Favorite::where('user_id', Auth::guard('site')->user()->id)->get();
        $orders = Order::where('user_id', Auth::guard('site')->user()->id)->get();
        $completed_orders = Order::where('user_id', Auth::guard('site')->user()->id)->where('status', 'completed')->get();
        $pending_orders = Order::where('user_id', Auth::guard('site')->user()->id)->where('status', 'pending')->get();
        $cancelled_orders = Order::where('user_id', Auth::guard('site')->user()->id)->where('status', 'cancelled')->get();
        $recent_orders = Order::where('user_id', Auth::guard('site')->user()->id)->where('status', 'completed')->get();

       // dd('sss');

        return view('site::pages.user.overview', compact('favorite', 'orders', 'completed_orders', 'pending_orders', 'cancelled_orders','recent_orders'));
    }

    //------------------------------------------------------------
    public function wishlist()
    {
        //dd('profile');
        $wishlists = Favorite::with('product')->where('user_id', Auth::guard('site')->user()->id)->get();

        return view('site::pages.user.wishlist', compact('wishlists'));
    }

    //------------------------------------------------------------
    public function orders()
    {
        //dd('profile');
        $orders = Order::where('user_id', Auth::guard('site')->user()->id)->get();
      //  dd($orders);
        return view('site::pages.user.orders', compact('orders'));
    }

    //----------------------------------------------------------
    public function change_password()
    {
        //dd('profile');
        return view('site::pages.user.change_password');
    }

    //----------------------------------------------------------
    public function addresses()
    {
        //dd('profile');
        $addresses = UserAddress::where('user_id', Auth::guard('site')->user()->id)->get();
        return view('site::pages.user.addresses', compact('addresses'));
    }

    //----------------------------------------------------------
    public function add_address()
    {
        //dd('profile');
        return view('site::pages.user.add_address');
    }

    //----------------------------------------------------------
    public function save_address(Request $request)
    {
        //dd('profile');
        $address = new UserAddress();
        $address->user_id = Auth::guard('site')->user()->id;
        $address->state = $request->state;
        $address->city = $request->city;
        $address->country = $request->country;
        $address->phone = $request->phone;
        $address->email = $request->email;
        $address->name = $request->name;
        $address->address = $request->address;
        $address->save();
      toastr()->success('تم إضافة العنوان !');
        return redirect()->route('user_addresses');
    }

    //--------------------------------------------------------------
    public function invoice($id)
    {
        $order = Order::find($id);
        return view('site::pages.user.invoice', compact('order'));
    }

    public function edit_profile()
    {
        $user = Auth::guard('site')->user();
        return view('site::pages.user.edit_profile', compact('user'));
    }

    //--------------------------------------------------------------
    public function update_profile(Request $request)
    {
        $user = Auth::guard('site')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        toastr()->success('تم تحديث الملف الشخصي بنجاح!');
        return redirect()->route('profile');
    }

    public function update_profile_photo(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::guard('site')->user();

        $user->clearMediaCollection('profile_photos');

        $media = $user->addMediaFromRequest('profile_photo')
            ->toMediaCollection('profile_photos');

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الصورة الشخصية بنجاح!',
            'profile_photo_url' => $user->profile_photo_url,
        ]);
    }


    public function cancelOrder($orderId)
    {
        DB::beginTransaction();
        try {
            $order = Order::where('id', $orderId)
                ->where('user_id', Auth::guard('site')->id())
                ->first();

            if (!$order) {
                toastr()->error('الطلب غير موجود');
                return redirect()->route('user_orders');
            }

            if (!in_array($order->status, ['pending'])) {
                toastr()->error('لا يمكن إلغاء هذا الطلب حالياً');
                return redirect()->route('user_orders');
            }

            $order->update([
                'status' => 'canceled',
            ]);

            OrderDetail::where('order_id', $orderId)->update([
                'status' => 'canceled'
            ]);

            if ($order->coupon_id) {
                Coupon::where('id', $order->coupon_id)->decrement('users_used');
            }

            DB::commit();
            toastr()->success('تم إلغاء الطلب بنجاح');

            return redirect()->route('user_orders');

        } catch (\Exception $e) {
            DB::rollBack();
            toastr()->error('حدث خطأ أثناء إلغاء الطلب: ' . $e->getMessage());
            return redirect()->route('user_orders');
        }
    }
}
