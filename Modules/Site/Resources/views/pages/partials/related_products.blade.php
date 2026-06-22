<section class="related_products mt_90 mb_70 wow fadeInUp">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="section_heading_2 section_heading">
                    <h3><span>{{ __('ms_lang.RelatedProducts') }}</span></h3>
                </div>
            </div>
        </div>
        <div class="row mt_25 flash_sell_2_slider">
            @if ($related_products->count() > 0)
            @foreach ($related_products as $product)
                @php
                    $discount = get_product_discount($product->id);
                    $discountedPrice = get_product_discount_value($product->id);
                    $hasDiscount = $discount > 0;
                @endphp
                <div class="col-xl-1-5">
                    <div class="product_item_2 product_item">
                        <div class="product_img">
                            <img src="{{ $product->getFirstMediaUrl('product_image') ?: asset('site/assets/images/p16.png') }}"
                                alt="{{ @$product->translation->name }}"
                                class="img-fluid w-100">

                            <ul class="discount_list">
                                @if($product->created_at->diffInDays(now()) <= 7)
                                    <li class="new">{{ __('ms_lang.new') }}</li>
                                @endif
                                @if($hasDiscount)
                                    <li class="discount"><b>-</b> {{ $discount }}%</li>
                                @endif
                            </ul>

                            <ul class="btn_list">
                                <li>
                                    <livewire:site::site.components.favorite-button :product-id="$product->id" :wire:key="'fav-skin-'.$product->id" />
                                </li>
                                <li>
                                    @if ($product->stock_quantity > 0)
                                        <livewire:site::site.components.cart-button :product-id="$product->id"
                                            :wire:key="'cart-related-'.$product->id" />
                                    @endif
                                </li>
                            </ul>
                        </div>

                        <div class="product_text">
                            {{-- <p class="rating">
                                @for($i=1; $i<=5; $i++)
                                    <i class="{{ $i  ? 'fas fa-star' : 'far fa-star' }}"></i>
                                @endfor
                                <span>({{ $product->reviews_count ?? 0 }})</span>
                            </p> --}}

                            <a class="title" href="{{route('productDetails', $product->id)}}">
                                {{ @$product->translation->name }}
                            </a>

                            <p class="price">
                                @if($hasDiscount)
                                    جنية {{ number_format($discountedPrice, 2) }}
                                    <del>جنية {{ number_format($product->selling_price, 2) }}</del>
                                @else
                                    جنية {{ number_format($product->selling_price ?? $product->price, 2) }}
                                    @if($product->old_price && $product->old_price > $product->selling_price)
                                        <del>جنية {{ number_format($product->old_price, 2) }}</del>
                                    @endif
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
            @endif
        </div>
    </div>
</section>
