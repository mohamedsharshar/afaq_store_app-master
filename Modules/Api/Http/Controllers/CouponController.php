<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CouponController extends Controller
{
    use ApiResponse;

    /**
     * Validate coupon code and return discount information
     */
    public function validateCoupon(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $validated = $request->validate([
                'code' => ['required', 'string', 'max:255'],
                'total_amount' => ['nullable', 'numeric', 'min:0'],
            ]);

            $code = $validated['code'];
            $totalAmount = $validated['total_amount'] ?? 0;


            $coupon = Coupon::where('code', $code)
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->first();

            if (!$coupon) {
                return $this->error((object) [], __('ms_lang.Coupon not found or inactive'), 200);
            }


            if ($coupon->expiry_date && Carbon::now()->gt(Carbon::parse($coupon->expiry_date))) {
                return $this->error((object) [], __('ms_lang.Coupon has expired'), 200);
            }


            if ($coupon->max_users > 0 && $coupon->users_used >= $coupon->max_users) {
                return $this->error((object) [], __('ms_lang.Coupon usage limit reached'), 200);
            }


            $discountAmount = 0;
            if ($coupon->discount_type === 'percentage') {
                $discountAmount = ($totalAmount * $coupon->discount) / 100;
            } else {
                $discountAmount = min($coupon->discount, $totalAmount);
            }


            $discountAmount = min($discountAmount, $totalAmount);

            $response = [
                'coupon_id' => $coupon->id,
                'code' => $coupon->code,
                'name' => $coupon->name,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount,
                'discount_amount' => round($discountAmount, 2),
                'total_amount' => $totalAmount,
                'final_amount' => round($totalAmount - $discountAmount, 2),
                'expiry_date' => $coupon->expiry_date,
                'is_valid' => true,
                'remaining_uses' => $coupon->max_users > 0 ? max(0, $coupon->max_users - $coupon->users_used) : null,
            ];

            return $this->success($response, __('ms_lang.Coupon is valid'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to validate coupon'), 500);
        }
    }

    /**
     * Get all active coupons
     */
    public function getActiveCoupons(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $coupons = Coupon::where('is_active', 1)
                ->whereNull('deleted_at')
                ->where(function ($query) {
                    $query->whereNull('expiry_date')
                        ->orWhere('expiry_date', '>=', Carbon::now()->toDateString());
                })
                ->where(function ($query) {
                    $query->where('max_users', 0)
                        ->orWhereRaw('users_used < max_users');
                })
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            if ($coupons->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No active coupons available'), 200);
            }

            $couponsData = $coupons->map(function ($coupon) {
                return [
                    'id' => $coupon->id,
                    'name' => $coupon->name,
                    'code' => $coupon->code,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount,
                    'expiry_date' => $coupon->expiry_date,
                    'remaining_uses' => $coupon->max_users > 0 ? max(0, $coupon->max_users - $coupon->users_used) : null,
                ];
            });

            return $this->success([
                'coupons' => $couponsData,
                'pagination' => [
                    'current_page' => $coupons->currentPage(),
                    'last_page' => $coupons->lastPage(),
                    'per_page' => $coupons->perPage(),
                    'total' => $coupons->total(),
                ]
            ], __('ms_lang.Active Coupons'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch coupons'), 500);
        }
    }

    /**
     * Apply coupon to order (increment usage count)
     */
    public function applyCoupon(Request $request)
    {
        try {
            $validated = $request->validate([
                'coupon_id' => ['required', 'integer', 'exists:coupons,id'],
                'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            ]);

            $coupon = Coupon::findOrFail($validated['coupon_id']);

            // Check if coupon is still valid
            if (!$coupon->is_active || $coupon->deleted_at) {
                return $this->error((object) [], __('ms_lang.Coupon is no longer active'), 200);
            }

            if ($coupon->expiry_date && Carbon::now()->gt(Carbon::parse($coupon->expiry_date))) {
                return $this->error((object) [], __('ms_lang.Coupon has expired'), 200);
            }

            if ($coupon->max_users > 0 && $coupon->users_used >= $coupon->max_users) {
                return $this->error((object) [], __('ms_lang.Coupon usage limit reached'), 200);
            }

            // Increment usage count
            $coupon->increment('users_used');

            return $this->success([
                'coupon_id' => $coupon->id,
                'code' => $coupon->code,
                'usage_count' => $coupon->fresh()->users_used,
                'remaining_uses' => $coupon->max_users > 0 ? max(0, $coupon->max_users - $coupon->fresh()->users_used) : null,
            ], __('ms_lang.Coupon applied successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to apply coupon'), 500);
        }
    }
}
