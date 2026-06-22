<div>
    <div class="mini_cart">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasRightLabel"> سلة التسوق <span>({{ $carts->count() }})</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"><i
                        class="far fa-times"></i></button>
            </div>
            <div class="offcanvas-body">
                <ul>
                    @if ($carts->count() > 0)
                    @php
                    $total = 0;
                    @endphp

                    @foreach ($carts as $cart)
                    @php
                    $total += $cart->quantity * @$cart->product->selling_price;
                    @endphp

                    <li>
                        <a href="" class="cart_img">
                            <img src="{{ @$cart->product->getFirstMediaUrl('product_image') ?: asset('site/assets/images/p16.png') }}"
                                alt="{{ @$cart->product->translation->name }}"
                                class="img-fluid w-100">
                        </a>
                        <div class="cart_text">
                            <a class="cart_title" href="">{{ @$cart->product->translation->name }}</a>
                            <p>{{ $cart->quantity }} × {{ @$cart->product->selling_price }} جنيه</p>
                        </div>
                        <a class="del_icon" href="#"
                            wire:click="removeFromCart({{ $cart->id }})"
                            wire:confirm="هل أنت متأكد من حذف هذا المنتج من السلة؟"
                            wire:loading.attr="disabled">
                            <i class="fal fa-times"></i>
                        </a>
                    </li>
                    @endforeach
                    @else
                    <li>السلة فارغة</li>
                    @endif
                </ul>

                <h5>المجموع <span>جنية {{ number_format($total ?? 0, 2) }}</span></h5>

                <div class="minicart_btn_area">
                    <a class="common_btn" href="{{route('carts')}}">سلة التسوق</a>
                </div>
            </div>

        </div>
    </div>
</div>
