<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderCollection;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PreparerOrderController extends Controller
{
    use ApiResponse;

    public function availableOrders(Request $request)
    {
        try {
            $preparerId = Auth::guard('api')->id();

            if (!$preparerId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $orders = Order::with(['orderDetails.product', 'user'])
                        ->whereNull('preparer_id')
                        ->where('status', 'pending')
                        ->orderBy('created_at', 'asc')
                        ->paginate(20);

            return $this->success(new OrderCollection($orders), __('ms_lang.Available orders'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    public function startPreparation(Request $request, int $orderId)
    {
        try {
            $preparerId = Auth::guard('api')->id();

            if (!$preparerId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $order = Order::with('orderDetails.product.translations', 'orderDetails.product.media')->find($orderId);

            if (!$order) {
                return $this->error((object) [], __('ms_lang.Order not found'), 200);
            }

            if ($order->preparer_id !== null) {
                return $this->error((object) [], __('ms_lang.Order already assigned'), 200);
            }

            if ($order->status !== 'pending') {
                return $this->error((object) [], __('ms_lang.Order not available'), 200);
            }

            $order->update([
                'preparer_id' => $preparerId,
                'status' => 'preparing',
                'preparation_started_at' => now(),
            ]);

            return $this->success(new OrderResource($order->fresh()), __('ms_lang.Order assigned successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to assign order'), 500);
        }
    }

    public function completePreparation(Request $request, int $orderId)
    {
        try {
            $preparerId = Auth::guard('api')->id();

            if (!$preparerId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $order = Order::with('orderDetails.product.translations', 'orderDetails.product.media')->find($orderId);

            if (!$order) {
                return $this->error((object) [], __('ms_lang.Order not found'), 200);
            }

            if ($order->preparer_id !== $preparerId) {
                return $this->error((object) [], __('ms_lang.Unauthorized'), 200);
            }

            if ($order->status !== 'preparing') {
                return $this->error((object) [], __('ms_lang.Order not in preparing status'), 200);
            }

            DB::beginTransaction();

            foreach ($order->orderDetails as $detail) {
                if ($detail->status == 'pending') {
                    $detail->update([
                        'status' => 'finished'
                    ]);
                }

                $product = $detail->product;

                if (!$product) {
                    DB::rollBack();
                    return $this->error((object) [], __('ms_lang.Product not found'), 200);
                }

                if ($product->stock_quantity < $detail->amount) {
                    DB::rollBack();
                    return $this->error((object) [], __('ms_lang.Insufficient stock for product: ') . $product->name, 200);
                }

                $product->decrement('stock_quantity', $detail->amount);
            }

            $order->update([
                'status' => 'packed',
                'preparation_completed_at' => now(),
            ]);

            DB::commit();

            return $this->success(new OrderResource($order->fresh()), __('ms_lang.Order prepared successfully'));
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->error((object) [], __('ms_lang.Unable to complete preparation'), 500);
        }
    }

    public function proposeAlternatives(Request $request, int $orderId)
    {
        try {
            $preparer = Auth::guard('api')->user();

            if (!$preparer) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            if (!$preparer->isPreparer()) {
                return $this->error((object) [], __('ms_lang.Unauthorized access'), 403);
            }

            $validator = Validator::make($request->all(), [
                'original_product_id' => 'required|integer|exists:products,id',
                'alternative_product_id' => 'required|integer|exists:products,id',
                'alternative_amount' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), __('ms_lang.Validation Failed'), 200);
            }

            $order = Order::with('orderDetails.product.translations', 'orderDetails.product.media')->find($orderId);

            if (!$order) {
                return $this->error((object) [], __('ms_lang.Order not found'), 200);
            }

            if ($order->preparer_id !== $preparer->id) {
                return $this->error((object) [], __('ms_lang.Unauthorized'), 200);
            }

            // dd($order);
            if ($order->status !== 'preparing' && $order->status !== 'waiting_customer_approval') {
                return $this->error((object) [], __('ms_lang.Cannot propose alternatives for this order status'), 200);
            }

            DB::beginTransaction();

            $originalOrderDetail = $order->orderDetails()
                ->where('product_id', $request->original_product_id)
                ->first();

            if (!$originalOrderDetail) {
                return $this->error((object) [], __('ms_lang.Original product not found in order'), 200);
            }

            $originalProduct = Product::findOrFail($request->original_product_id);
            $alternativeProduct = Product::findOrFail($request->alternative_product_id);

            $originalLineTotal = $originalOrderDetail->price * $originalOrderDetail->amount;
            $alternativeLineTotal = $alternativeProduct->price * $request->alternative_amount;

            $newPriceBeforeDiscount = $order->price_before_discount - $originalLineTotal + $alternativeLineTotal;
            $newTotalPrice = $newPriceBeforeDiscount;
            if ($order->discount_type && $order->discount > 0) {
                if ($order->discount_type === 'value') {
                    $newTotalPrice = max(0, $newPriceBeforeDiscount - $order->discount);
                } elseif ($order->discount_type === 'rate') {
                    $newTotalPrice = $newPriceBeforeDiscount * (1 - ($order->discount / 100));
                }
            }

            $newOrderDetail = OrderDetail::create([
                'order_id' => $order->id,
                'replaced_id' => $originalOrderDetail->id,
                'product_id' => $request->alternative_product_id,
                'price' => $alternativeProduct->price,
                'amount' => $request->alternative_amount,
                'total_price' => $alternativeLineTotal,
                'status' => 'alternative_proposed',
                'is_alternative' => true,
            ]);

            $order->update([
                'price_before_discount' => $newPriceBeforeDiscount,
                'new_total_price' => $newTotalPrice,
                'status' => 'waiting_customer_approval',
            ]);

            DB::commit();

            return $this->success(new OrderResource($order->fresh()),__('ms_lang.Alternatives proposed successfully')
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->error((object) [], $e->getMessage(), 500);
        }
    }

    public function handleOrderAction(Request $request, string $type, int $id)
    {
        try {
            $user = Auth::guard('api')->user();
            $userId = $user->id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            if ($user->isPreparer()) {
                return $this->error((object) [], __('ms_lang.Unauthorized access'), 403);
            }

            DB::beginTransaction();

            $result = match($type) {
                'accept_alternative' => $this->handleAcceptAlternative($userId, $id),
                'reject_alternative' => $this->handleRejectAlternative($userId, $id),
                'reject_order' => $this->handleRejectOrder($userId, $id),
                default => ['success' => false, 'message' => __('ms_lang.Invalid action type')]
            };

            if (!$result['success']) {
                DB::rollBack();
                return $this->error((object) [], $result['message'], $result['code'] ?? 200);
            }

            DB::commit();

            return $this->success(new OrderResource($result['order']->fresh()), $result['message']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->error((object) [], __('ms_lang.Operation failed'), 500);
        }
    }

    private function handleAcceptAlternative(int $userId, int $orderDetailId): array
    {
        $alternativeDetail = OrderDetail::with(['order.orderDetails.product.translations', 'order.orderDetails.product.media'])
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('id', $orderDetailId)
            ->where('is_alternative', true)
            ->where('status', 'alternative_proposed')
            ->first();

        if (!$alternativeDetail) {
            return ['success' => false, 'message' => __('ms_lang.Alternative product not found')];
        }

        $order = $alternativeDetail->order;

        if ($order->status !== 'waiting_customer_approval') {
            return ['success' => false, 'message' => __('ms_lang.No alternative proposal pending approval')];
        }

        if ($alternativeDetail->replaced_id) {
            OrderDetail::where('id', $alternativeDetail->replaced_id)->delete();
        }

        $alternativeDetail->update([
            'is_alternative' => false,
            'status' => 'pending',
            'replaced_id' => null
        ]);

        $remainingAlternatives = $order->orderDetails()
            ->where('is_alternative', true)
            ->where('status', 'alternative_proposed')
            ->count();

        if ($remainingAlternatives === 0) {
            $order->update([
                'total_price' => $order->new_total_price,
                'price_before_discount' => $order->price_before_discount,
                'new_total_price' => null,
                'status' => 'preparing',
            ]);
        }

        return [
            'success' => true,
            'order' => $order,
            'message' => __('ms_lang.Alternative accepted successfully')
        ];
    }

    private function handleRejectAlternative(int $userId, int $orderDetailId): array
    {
        $alternativeDetail = OrderDetail::with(['order.orderDetails.product.translations', 'order.orderDetails.product.media'])
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('id', $orderDetailId)
            ->where('is_alternative', true)
            ->where('status', 'alternative_proposed')
            ->first();

        if (!$alternativeDetail) {
            return ['success' => false, 'message' => __('ms_lang.Alternative product not found')];
        }

        $order = $alternativeDetail->order;

        if ($order->status !== 'waiting_customer_approval') {
            return ['success' => false, 'message' => __('ms_lang.No alternative proposal pending approval')];
        }

        if ($alternativeDetail->original) {
            $alternativeDetail->original->delete();
        }
        $alternativeDetail->delete();

        $remainingAlternatives = $order->orderDetails()
            ->where('is_alternative', true)
            ->where('status', 'alternative_proposed')
            ->count();

        if ($remainingAlternatives === 0) {
            $this->recalculateOrderPrices($order);
            $order->update(['status' => 'preparing']);
        }

        return [
            'success' => true,
            'order' => $order,
            'message' => __('ms_lang.Alternative rejected successfully')
        ];
    }

    private function handleRejectOrder(int $userId, int $orderId): array
    {
        $order = Order::with(['orderDetails.product.translations', 'orderDetails.product.media'])
            ->where('user_id', $userId)
            ->find($orderId);

        if (!$order) {
            return ['success' => false, 'message' => __('ms_lang.Order not found')];
        }

        if (!in_array($order->status, ['pending', 'waiting_customer_approval'])) {
            return ['success' => false, 'message' => __('ms_lang.Order cannot be rejected in current status')];
        }

        foreach($order->orderDetails as $detail){
            $detail->update([
                'status' => 'canceled'
            ]);
        }
        $order->update(['status' => 'canceled']);

        return [
            'success' => true,
            'order' => $order,
            'message' => __('ms_lang.Order rejected successfully')
        ];
    }

    private function recalculateOrderPrices(Order $order): void
    {
        $remainingItems = $order->orderDetails()
            ->where('is_alternative', false)
            ->get();

        $newPriceBeforeDiscount = $remainingItems->sum('total_price');
        $newTotalPrice = $newPriceBeforeDiscount;

        if ($order->discount_type && $order->discount > 0) {
            if ($order->discount_type === 'value') {
                $newTotalPrice = max(0, $newPriceBeforeDiscount - $order->discount);
            } elseif ($order->discount_type === 'rate') {
                $newTotalPrice = $newPriceBeforeDiscount * (1 - ($order->discount / 100));
            }
        }

        $order->update([
            'price_before_discount' => $newPriceBeforeDiscount,
            'total_price' => $newTotalPrice,
            'new_total_price' => null,
        ]);
    }

}
