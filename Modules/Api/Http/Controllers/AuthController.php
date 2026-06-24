<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);
            $validator = Validator::make($request->all(), [
                'name' => ['required','string','max:255'],
                'email' => ['required','email','max:255','unique:users,email'],
                'password' => ['required','string','min:8'],
                'phone' => ['nullable','string','max:25','unique:users,phone'],
                'lat' => ['nullable','numeric'],
                'long' => ['nullable','numeric'],
                'address' => ['nullable','string','max:255'],
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 200);
            }

            $userLangHeader = strtolower((string) $request->header('lang'));
            $userLang = in_array($userLangHeader, ['ar','en']) ? $userLangHeader : 'ar';

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->input('phone'),
                'lat' => $request->input('lat'),
                'long' => $request->input('long'),
                'address' => $request->input('address'),
                'user_lang' => $userLang,
            ]);

            $token = $user->createToken('api')->accessToken;

            return $this->success([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], __('ms_lang.Registered successfully'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to register at the moment'), 500);
        }
    }

    //-------------------------------------------------------------------

    public function login(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);
            $validator = Validator::make($request->all(), [
                'email' => ['nullable','email','required_without:phone'],
                'phone' => ['nullable','string','required_without:email'],
                'password' => ['required','string'],
                'user_type' => ['nullable','string','in:user,preparer'],
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 200);
            }

            $query = User::query();

            $user = $request->filled('email')
                ? $query->where('email', $request->email)
                : $query->where('phone', $request->phone);

            if ($request->filled('user_type')) {
                if ($request->user_type === 'preparer') {
                    $query->where('role_id', User::PREPARER);
                } elseif ($request->user_type === 'user') {
                    $query->where('role_id', User::USER);
                }
            }

            $user = $query->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->error((object) [], 'Invalid credentials', 200);
            }

            if ($user->isPreparer() && !$user->isActivePreparer()) {
                return $this->error((object) [], __('ms_lang.Your account is pending approval'), 200);
            }

            $tokenName = $user->isPreparer() ? 'preparer-api' : 'api';
            $token = $user->createToken($tokenName)->accessToken;

            return $this->success([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], __('ms_lang.Logged in successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], 'An error occurred during login', 500);
        }
    }
    //-------------------------------------------------------------------
    public function profile(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));
        $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
        app()->setLocale($locale);
        $user = Auth::guard('api')->user();
        return $this->success(new UserResource($user), __('ms_lang.Profile data'));
    }
    //-------------------------------------------------------------------
    public function logout(Request $request)
    {
        $token = $request->user()->token();
        if ($token) {
            $token->revoke();
        }
        return $this->success(null, __('ms_lang.Logged out'));
    }
    //---------------------------------------------------------------------
    public function updateLocation(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $validator = Validator::make($request->all(), [
                'lat' => ['required', 'numeric', 'between:-90,90'],
                'long' => ['required', 'numeric', 'between:-180,180'],
                'address' => ['required', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), __('ms_lang.Validation Failed'), 200);
            }

            $user = Auth::guard('api')->user();
            /** @var User $user */

            if (!$user) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $user->update([
                'lat' => $request->lat,
                'long' => $request->long,
                'address' => $request->address,
            ]);

            return $this->success([
                'lat' => $user->lat,
                'long' => $user->long,
                'address' => $user->address,
                'updated_at' => $user->updated_at,
            ], __('ms_lang.Location updated successfully'));

        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to update location'), 500);
        }
    }
    //--------------------------------------------------------------------
    public function updateProfile(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $user = Auth::guard('api')->user();
            //dd($user);
            if (!$user) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $validated = $request->validate([
                'name' => ['sometimes', 'string', 'max:255'],
                'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'phone' => ['sometimes', 'string', 'max:50'],
                //'avatar' => ['sometimes', 'file', 'image', 'max:5120'],
            ]);

            $user->fill($validated);
            $user->save();

            if ($request->hasFile('avatar')) {
                // Replace existing avatar
                $user->clearMediaCollection('user_avatar');
                $user->addMediaFromRequest('avatar')->toMediaCollection('user_avatar');
            }

            return $this->success(new UserResource($user->fresh()), __('ms_lang.Updated Successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], $e->getMessage(), 500);
        }
    }
    //---------------------------------------------------------------------
    public function updatePassword(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $validator = Validator::make($request->all(), [
                'current_password' => ['required', 'string'],
                'new_password' => ['required', 'string', 'min:8', 'confirmed'],
                'new_password_confirmation' => ['required', 'string', 'min:8'],
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), __('ms_lang.Validation Failed'), 200);
            }

            $user = $request->user();

            if (!$user) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                return $this->error((object) [], __('ms_lang.Current password is incorrect'), 200);
            }

            // Check if new password is different from current password
            if (Hash::check($request->new_password, $user->password)) {
                return $this->error((object) [], __('ms_lang.New password must be different from current password'), 200);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return $this->success((object) [], __('ms_lang.Password updated successfully'));

        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to update password'), 500);
        }
    }
    //---------------------------------------------------------------------
}


