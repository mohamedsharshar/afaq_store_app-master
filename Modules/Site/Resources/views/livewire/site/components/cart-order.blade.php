<div>
    <style>
        #sticky_sidebar {
            position: static;
            top: 20px;
        }


        .payment_methods {
            display: grid;
            gap: 10px;
        }

        .payment_card {
            display: flex;
            align-items: center;
            border: 2px solid #ddd;
            padding: 12px 15px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease-in-out;
            background: #fff;
        }

        .payment_card input {
            display: none;
        }

        .payment_card span {
            margin-left: 8px;
        }

        .payment_card:hover {
            border-color: #0d6efd;
            background: #f8faff;
        }

        .payment_card input:checked+span {
            color: #0d6efd;
            font-weight: 600;
        }

        .payment_card input:checked~span::before {
            content: "✔ ";
            color: #0d6efd;
        }

        .coupon-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .coupon-success {
            color: #28a745;
            font-weight: 500;
        }

        .coupon-error {
            color: #dc3545;
            font-weight: 500;
        }

        .discount-breakdown {
            background: #e8f5e8;
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
        }
    </style>
    <section class="cart_page mt_100 mb_100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow ">
                    <div class="cart_table_area">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="cart_page_img">صورة المنتج</th>
                                        <th class="cart_page_details">تفاصيل المنتج</th>
                                        <th class="cart_page_price">سعر الوحدة</th>
                                        <th class="cart_page_quantity">الكمية</th>
                                        <th class="cart_page_total">الاجمالي</th>
                                        <th class="cart_page_action">الاجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($carts->count() > 0)
                                    @foreach($carts as $cart)
                                    @php
                                        $discount = get_product_discount($cart->product->id);
                                        $discountedPrice = get_product_discount_value($cart->product->id);
                                        $hasDiscount = $discount > 0;
                                        $unitPrice = $hasDiscount ? $discountedPrice : $cart->product->selling_price;
                                        $totalPrice = $cart->quantity * $unitPrice;
                                    @endphp
                                    <tr>
                                        <td class="cart_page_img">
                                            <div class="img">
                                                <img src="{{ $cart->product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p18.png') }}"
                                                    alt="{{ @$cart->product->translation->name }}"
                                                    class="img-fluid w-100">
                                            </div>
                                        </td>
                                        <td class="cart_page_details">
                                            <a class="title" href="{{ route('productDetails', $cart->product->id ?? '#') }}">
                                                {{ @$cart->product->translation->name ?? '-' }}
                                            </a>
                                            @if($hasDiscount)
                                                <p class="price_with_discount">
                                                    جنيه {{ number_format($discountedPrice, 2) }}
                                                    <del>جنيه {{ number_format($cart->product->selling_price, 2) }}</del>
                                                    <span class="discount_badge">-{{ $discount }}%</span>
                                                </p>
                                            @else
                                                <p>جنيه {{ number_format($cart->product->selling_price, 2) }}</p>
                                            @endif

                                            @if($cart->product->stock_quantity <= 0)
                                                <span class="stock_badge out_of_stock">غير متوفر</span>
                                            @elseif($cart->product->stock_quantity < 5)
                                                <span class="stock_badge low_stock">كمية محدودة</span>
                                            @endif
                                        </td>
                                        <td class="cart_page_price">
                                            <h3>
                                                @if($hasDiscount)
                                                    <span class="current_price">جنيه {{ number_format($discountedPrice, 2) }}</span>
                                                    <del class="old_price">جنيه {{ number_format($cart->product->selling_price, 2) }}</del>
                                                @else
                                                    جنيه {{ number_format($cart->product->selling_price, 2) }}
                                                @endif
                                            </h3>
                                        </td>
                                        <td class="cart_page_quantity">
                                            <div class="details_qty_input">
                                                <button class="minus"
                                                    wire:click="updateQuantity({{ $cart->id }}, {{ $cart->quantity - 1 }})"
                                                    {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                                    <i class="fal fa-minus" aria-hidden="true"></i>
                                                </button>
                                                <input type="text" value="{{ $cart->quantity }}"
                                                    wire:change="updateQuantity({{ $cart->id }}, $event.target.value)"
                                                    min="1" max="{{ $cart->product->stock_quantity }}">
                                                <button class="plus"
                                                    wire:click="updateQuantity({{ $cart->id }}, {{ $cart->quantity + 1 }})"
                                                    {{ $cart->quantity >= $cart->product->stock_quantity ? 'disabled' : '' }}>
                                                    <i class="fal fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            @if($cart->quantity > $cart->product->stock_quantity)
                                                <small class="text-danger">الكمية المطلوبة غير متوفرة</small>
                                            @endif
                                        </td>
                                        <td class="cart_page_total">
                                            <h3>جنيه {{ number_format($totalPrice, 2) }}</h3>
                                            @if($hasDiscount)
                                                <small class="text-muted">
                                                    وفرت: جنيه {{ number_format(($cart->product->selling_price - $discountedPrice) * $cart->quantity, 2) }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="cart_page_action">
                                            <a href="#" wire:click="removeItem({{ $cart->id }})" class="remove_btn">
                                                <i class="fal fa-times"></i> حذف
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p>سلة التسوق فارغة</p>
                                            <a href="{{ route('home') }}" class="common_btn">استمر بالتسوق</a>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-9">
                    <div id="sticky_sidebar11">
                        <div class="coupon-section">
                            <h5 class="mb-3">كود الخصم</h5>

                            @if($appliedCoupon)
                                <div class="discount-breakdown">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span>الكود المطبق:</span>
                                        <strong>{{ $appliedCoupon['code'] }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>الخصم:</span>
                                        <strong class="text-success">
                                            @if($appliedCoupon['discount_type'] === 'percentage')
                                                {{ $appliedCoupon['discount_value'] }}%
                                            @else
                                                جنيه {{ number_format($appliedCoupon['discount_value'], 2) }}
                                            @endif
                                        </strong>
                                    </div>
                                    <button class="btn btn-sm btn-outline-danger mt-3 w-100" wire:click="removeCoupon">
                                        <i class="fas fa-times"></i> إزالة الكود
                                    </button>
                                </div>
                            @else
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control w-auto" placeholder="أدخل كود الخصم"
                                        wire:model="couponCode" style="min-width: 300px;">
                                    <button class="btn btn-primary flex-shrink-0" wire:click="applyCoupon"
                                            {{ $carts->count() == 0 ? 'disabled' : '' }}>
                                        تطبيق
                                    </button>
                                </div>
                            @endif

                            @if($couponSuccess)
                                <div class="coupon-success mt-2">
                                    <i class="fas fa-check-circle"></i> {{ $couponSuccess }}
                                </div>
                            @endif

                            @if($couponError)
                                <div class="coupon-error mt-2">
                                    <i class="fas fa-exclamation-circle"></i> {{ $couponError }}
                                </div>
                            @endif
                        </div>

                        <div class="cart_page_summary">
                            <h3>ملخص الفاتورة</h3>
                            <h6>المجموع الكلي <span>جنيه {{ number_format($subtotal, 2) }}</span></h6>

                            @if($appliedCoupon)
                                <h6 class="text-success">
                                    الخصم
                                    <span>
                                        -جنيه {{ number_format($discount, 2) }}
                                    </span>
                                </h6>
                            @endif

                            <h6>الضريبة <span>جنيه {{ number_format($tax, 2) }}</span></h6>
                            <hr>
                            <h5>الإجمالي النهائي <span>جنيه {{ number_format($total, 2) }}</span></h5>
                        </div>

                        <div class="payment_options mt-4 mb-4">
                            <h6 class="mb-3">اختر طريقة الدفع:</h6>
                            <div class="payment_methods d-grid gap-2">

                                <label class="payment_card">
                                    <input type="radio" name="payment_type" value="cash" wire:model="payment_type">
                                    <span>💵 كاش</span>
                                </label>

                                <label class="payment_card">
                                    <input type="radio" name="payment_type" value="visa" wire:model="payment_type">
                                    <span>💳 فيزا</span>
                                </label>

                                <label class="payment_card">
                                    <input type="radio" name="payment_type" value="instapay" wire:model="payment_type">
                                    <span>📱 انستا باي</span>
                                </label>

                                <label class="payment_card">
                                    <input type="radio" name="payment_type" value="vodafone_cash" wire:model="payment_type">
                                    <span>📲 فودافون كاش</span>
                                </label>

                            </div>
                        </div>

                        <div class="cart_summary_btn">
                            <a class="common_btn continue_shopping" href="{{ route('home') }}">استمر بالتسوق</a>
                            <button type="button" class="common_btn" wire:click="placeOrder"
                                    {{ $carts->count() == 0 ? 'disabled' : '' }}>
                                اتمام الشراء <i class="fas fa-long-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>
</div>
