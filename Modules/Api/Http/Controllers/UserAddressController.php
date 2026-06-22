<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $userId = Auth::guard('api')->id();
            $addresses = UserAddress::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->get();

            return $this->success($addresses, __('ms_lang.Success'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //--------------------------------------------------------

    public function store(Request $request)
    {
        try {
            $userId = Auth::guard('api')->id();
            $validated = $request->validate([
                'address' => ['required', 'string', 'max:500'],
                'city' => ['nullable', 'string', 'max:255'],
                'state' => ['required', 'string', 'max:255'],
                'country' => ['required', 'string', 'max:255'],
                
                'phone' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email'],
                'name' => ['required', 'string'],
     
            ]);


            $address = UserAddress::create(array_merge($validated, [
                'user_id' => $userId,
             
            ]));

            return $this->success($address, __('ms_lang.Created Successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to save data'), 500);
        }
    }

    //-----------------------------------------------------------
    public function destroy(int $id)
    {
        try {
            $userId = Auth::guard('api')->id();
            $address = UserAddress::where('user_id', $userId)->where('id', $id)->first();
            if (!$address) {
                return $this->error((object) [], __('ms_lang.Not Found'), 200);
            }

            $address->delete();
            return $this->success((object) [], __('ms_lang.Deleted Successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to delete data'), 500);
        }
    }
   //------------------------------------------------------
    public function setDefault(int $id)
    {
        try {
            $userId = Auth::guard('api')->id();
            $address = UserAddress::where('user_id', $userId)->where('id', $id)->first();
            if (!$address) {
                return $this->error((object) [], __('ms_lang.Not Found'), 200);
            }

            UserAddress::where('user_id', $userId)->update(['is_default' => 0]);
            $address->update(['is_default' => 1]);

            return $this->success($address, __('ms_lang.Updated Successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to update data'), 500);
        }
    }
}


