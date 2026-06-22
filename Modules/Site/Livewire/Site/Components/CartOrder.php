<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\UserAddress;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CartOrder extends Component
{
    public $carts;
    public $subtotal = 0;
    public $tax = 0;
    public $discount = 0;
    public $total = 0;
    public $couponCode;
    public $payment_type = 'cash';
    public $appliedCoupon = null;
    public $couponError = null;
    public $couponSuccess = null;

    public function mount()
    {
        $this->loadCarts();
    }
    //------------------------------------------------------------------------------------------------
    public function loadCarts()
    {
        $this->carts = Cart::with('product')
            ->where('user_id', Auth::guard('site')->id())
            ->get();

        $this->calculateTotals();
    }
    //------------------------------------------------------------------------------------------------
    public function calculateTotals()
    {
        $this->subtotal = $this->carts->sum(function ($cart) {
            $discount = get_product_discount($cart->product->id);
            $discountedPrice = get_product_discount_value($cart->product->id);
            $hasDiscount = $discount > 0;

            $unitPrice = $hasDiscount ? $discountedPrice : $cart->product->selling_price;
            return $cart->quantity * $unitPrice;
        });

        $this->tax = $this->subtotal * 0.1;

        if ($this->appliedCoupon) {
            if ($this->appliedCoupon['discount_type'] === 'percentage') {
                $this->discount = ($this->subtotal * $this->appliedCoupon['discount_value']) / 100;
            } else {
                $this->discount = min($this->appliedCoupon['discount_value'], $this->subtotal);
            }
        } else {
            $this->discount = 0;
        }

        $this->total = max(0, $this->subtotal + $this->tax - $this->discount);
    }
    //------------------------------------------------------------------------------------------------
    public function removeItem($cartId)
    {
        $cart = Cart::find($cartId);
        if ($cart) {
            $cart->delete();
        }

        $this->loadCarts();
    }
    //------------------------------------------------------------------------------------------------
    public function updateQuantity($cartId, $quantity)
    {
        if ($quantity < 1) return;

        $cart = Cart::find($cartId);
        if ($cart) {
            $maxQuantity = $cart->product->stock_quantity;
            $quantity = min($quantity, $maxQuantity);

            $cart->update(['quantity' => $quantity]);
        }

        $this->loadCarts();
    }
    //------------------------------------------------------------------------------------------------
    public function applyCoupon()
    {
        $this->couponError = null;
        $this->couponSuccess = null;

        if (!$this->couponCode) {
            $this->couponError = 'يرجى إدخال كود الخصم';
            return;
        }

        if ($this->carts->isEmpty()) {
            $this->couponError = 'سلة التسوق فارغة';
            return;
        }

        $coupon = Coupon::where('code', $this->couponCode)
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->first();

        if (!$coupon) {
            $this->couponError = 'كود الخصم غير صالح';
            return;
        }

        if ($coupon->expiry_date && Carbon::now()->gt(Carbon::parse($coupon->expiry_date))) {
            $this->couponError = 'كود الخصم منتهي الصلاحية';
            return;
        }

        if ($coupon->max_users > 0 && $coupon->users_used >= $coupon->max_users) {
            $this->couponError = 'تم استخدام كود الخصم لأقصى عدد من المستخدمين';
            return;
        }

        $currentSubtotal = $this->carts->sum(function ($cart) {
            $discount = get_product_discount($cart->product->id);
            $discountedPrice = get_product_discount_value($cart->product->id);
            $hasDiscount = $discount > 0;

            $unitPrice = $hasDiscount ? $discountedPrice : $cart->product->selling_price;
            return $cart->quantity * $unitPrice;
        });

        if ($coupon->min_amount > 0 && $currentSubtotal < $coupon->min_amount) {
            $this->couponError = 'الحد الأدنى للطلب لتطبيق هذا الكود هو $' . $coupon->min_amount;
            return;
        }

        $this->appliedCoupon = [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'name' => $coupon->name,
            'discount_type' => $coupon->discount_type,
            'discount_value' => $coupon->discount,
            'min_amount' => $coupon->min_amount,
        ];

        $this->couponSuccess = 'تم تطبيق كود الخصم بنجاح!';
        $this->calculateTotals();
    }

    //------------------------------------------------------------------------------------------------
    public function removeCoupon()
    {
        $this->appliedCoupon = null;
        $this->couponCode = null;
        $this->couponError = null;
        $this->couponSuccess = null;
        $this->calculateTotals();
    }

    //-------------------------------------------------------------------------------------------------
    public function placeOrder()
    {
        if ($this->carts->isEmpty()) {
            toastr()->error('لا يوجد منتجات في السلة !');
            return;
        }

        $userAddress = UserAddress::where('user_id', Auth::guard('site')->id())->first();

        if (!$userAddress) {
            toastr()->error('يرجى إضافة عنوان الشحن قبل إنشاء الطلب');
            return redirect()->route('user_addresses');
        }

        if (empty($userAddress->address)) {
            toastr()->error('عنوان الشحن غير مكتمل، يرجى تحديث العنوان');
            return redirect()->route('user_addresses');
        }

        DB::beginTransaction();
        try {
            if ($this->appliedCoupon) {
                Coupon::where('id', $this->appliedCoupon['id'])->increment('users_used');
            }

            $priceBeforeDiscount = $this->carts->sum(function ($cart) {
                $discount = get_product_discount($cart->product->id);
                $discountedPrice = get_product_discount_value($cart->product->id);
                $hasDiscount = $discount > 0;

                $unitPrice = $hasDiscount ? $discountedPrice : $cart->product->selling_price;
                return $cart->quantity * $unitPrice;
            });

            $order = Order::create([
                // 'order_num' => 'ORD-' . now()->format('Ymd-His') . '-' . mt_rand(1000, 9999),
                'user_id'               => Auth::guard('site')->id(),
                'coupon_id'             => $this->appliedCoupon ? $this->appliedCoupon['id'] : null,
                'price_before_discount' => $priceBeforeDiscount,
                'discount_type'         => $this->appliedCoupon ? $this->appliedCoupon['discount_type'] : null,
                'discount'              => $this->appliedCoupon ? $this->discount : 0,
                'total_price'           => $this->total,
                'platform_money'        => 0,
                'provider_money'        => 0,
                'payment_stats'         => 'not_paid',
                'status'                => 'pending',
                'payment_type'          => $this->payment_type,
                'address'               => $userAddress->address,
            ]);

            foreach ($this->carts as $cart) {
                $discount = get_product_discount($cart->product->id);
                $discountedPrice = get_product_discount_value($cart->product->id);
                $hasDiscount = $discount > 0;

                $unitPrice = $hasDiscount ? $discountedPrice : $cart->product->selling_price;
                $lineTotal = $cart->quantity * $unitPrice;

                OrderDetail::create([
                    'order_id'    => $order->id,
                    'product_id'  => $cart->product_id,
                    'price'       => $unitPrice,
                    'amount'      => $cart->quantity,
                    'total_price' => $lineTotal,
                    'status'      => 'pending',
                ]);
            }


            Cart::where('user_id', Auth::guard('site')->id())->delete();

            DB::commit();
            toastr()->success('تم إنشاء الطلب بنجاح');

            return redirect()->route('user_orders');
        } catch (\Exception $e) {
            DB::rollBack();
            toastr()->error('حدث خطأ أثناء إنشاء الطلب: ' . $e->getMessage());
        }
    }



    //------------------------------------------------------------------------------------------------
    public function render()
    {
        return view('site::livewire.site.components.cart-order', [
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
        ]);
    }
}
