<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Http\Resources\OrderCollection;
use App\Http\Resources\OrderResource;
use App\Models\Coupon;
use App\Models\OrderDetail;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'coupon_id' => ['nullable', 'integer', 'exists:coupons,id'],
                'discount_type' => ['nullable', 'in:value,rate'],
                'discount' => ['nullable', 'numeric', 'min:0'],
                'client_notes' => ['nullable', 'string'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
                'items.*.price' => ['required', 'numeric', 'min:0'],
                'items.*.amount' => ['required', 'integer', 'min:1'],
                'items.*.parent_id' => ['nullable', 'integer'],
            ]);

            $userId = Auth::id() ?? $request->user_id; // fallback if needed

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $items = $validated['items'];

            $priceBeforeDiscount = 0;
            foreach ($items as $item) {
                $priceBeforeDiscount += ((float) $item['price']) * ((int) $item['amount']);
            }

            $discountType = $validated['discount_type'] ?? 'value';
            $discountValue = (float) ($validated['discount'] ?? 0);

            $calculatedDiscount = 0;
            if ($discountType === 'value') {
                $calculatedDiscount = min($discountValue, $priceBeforeDiscount);
            } elseif ($discountType === 'rate') {
                $calculatedDiscount = max(0, min(100, $discountValue)) * $priceBeforeDiscount / 100;
            }

            $totalPrice = max(0, $priceBeforeDiscount - $calculatedDiscount);

            $createdOrder = DB::transaction(function () use ($validated, $userId, $priceBeforeDiscount, $discountType, $calculatedDiscount, $totalPrice, $items) {
                $order = Order::create([
                    // 'order_num' => 'ORD-' . now()->format('Ymd-His') . '-' . mt_rand(1000, 9999),
                    'user_id' => $userId,
                    'coupon_id' => $validated['coupon_id'] ?? null,
                    'price_before_discount' => $priceBeforeDiscount,
                    'discount_type' => $discountType,
                    'discount' => $calculatedDiscount,
                    'total_price' => $totalPrice,
                    'platform_money' => 0,
                    'provider_money' => 0,
                    'payment_stats' => 'not_paid',
                    'status' => 'pending',
                    'client_notes' => $validated['client_notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $lineTotal = ((float) $item['price']) * ((int) $item['amount']);
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'parent_id' => $item['parent_id'] ?? null,
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'amount' => $item['amount'],
                        'total_price' => $lineTotal,
                        'status' => 'pending',
                    ]);
                }

                return $order->load(['orderDetails.product']);
            });

            return $this->success($createdOrder, __('ms_lang.Order created successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to save data'), 500);
        }
    }
   //-----------------------------------------------------
    public function index(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $user = Auth::guard('api')->user();
            if (!$user) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $perPage = (int) $request->query('per_page', 10);
            $userType = $request->query('user_type');

            $query = Order::with(['orderDetails.product.translations',
                                                'orderDetails.product.media',
                                                'orderDetails.alternatives.product.translations',
                                                'orderDetails.alternatives.product.media'
                                            ]);

            if ($user->isPreparer()) {
                $query->where('preparer_id', $user->id);

                if ($request->has('status')) {
                    $query->where('status', $request->status);
                } else {
                    $query->where('status', 'pending');
                }
            } else {
                $query->where('user_id', $user->id);
            }

            if ($userType === 'preparer' && $user->isPreparer()) {
                $query->where('preparer_id', $user->id);
            } elseif ($userType === 'user') {
                $query->where('user_id', $user->id);
            }

            $orders = $query->orderByDesc('id')
                ->paginate($perPage);

            if ($orders->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new OrderCollection($orders), __('ms_lang.Orders'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    //-----------------------------------------------------
    public function show(Request $request, int $id)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $user = Auth::guard('api')->user();
            if (!$user) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $query = Order::with(['orderDetails.product.translations', 'orderDetails.product.media']);

            if ($user->isPreparer()) {
                $query->where('preparer_id', $user->id);
            } else {
                $query->where('user_id', $user->id);
            }

            $order = $query->find($id);

            if (!$order) {
                return $this->error((object) [], __('ms_lang.Not Found'), 200);
            }

            return $this->success(new OrderResource($order), __('ms_lang.Order'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
}


