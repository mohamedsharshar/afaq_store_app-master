@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ __('ms_lang.profile')  }}
@endsection


@section('content')


@include('site::pages.user.banner',['title' => 'الطلبات'])

<!--=========================
        PAGE BANNER START
    ==========================-->


<!--============================
        DSHBOARD START
    =============================-->
<section class="dashboard mb_100">
    <div class="container">
        <div class="row">

            @include('site::pages.user.sidebar')


            <div class="col-lg-9">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">مفضلتي </h3>
                    <div class="dashboard_wishlist">



                        <div class="row">
                            @if($wishlists->count() > 0)

                            @foreach ($wishlists as $wishlist )
                            <div class="col-xl-4 col-6 col-md-4 col-lg-6 wow fadeInUp">
                                <div class="product_item_2 product_item">
                                    <div class="product_img">
                                        <img src="{{ @$wishlist->product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p16.png') }}"
                                            alt="{{ @$wishlist->product->translation->name }}"
                                            class="img-fluid w-100">

                                        @php
                                            $discount = get_product_discount(@$wishlist->product->id);
                                            $discountedPrice = get_product_discount_value(@$wishlist->product->id);
                                            $hasDiscount = $discount > 0;
                                        @endphp

                                        <ul class="discount_list">
                                            @if ($wishlist->product->created_at->diffInDays(now()) <= 7)
                                                <li class="new">{{ __('ms_lang.new') }}</li>
                                            @endif
                                            @if ($hasDiscount)
                                                <li class="discount"><b>-</b> {{ $discount }}%</li>
                                            @endif
                                            @if (@$wishlist->product->medicine)
                                                <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                            @endif
                                        </ul>

                                        <ul class="btn_list">
                                            <li>
                                                <livewire:site::site.components.favorite-button :product-id="@$wishlist->product->id" :wire:key="'fav-wishlist-'.@$wishlist->product->id" />
                                            </li>
                                            @if (@$wishlist->product->stock_quantity > 0)
                                                <li>
                                                    <livewire:site::site.components.cart-button :product-id="@$wishlist->product->id" :wire:key="'cart-wishlist-'.@$wishlist->product->id" />
                                                </li>
                                            @endif
                                        </ul>
                                    </div>

                                    <div class="product_text">
                                        <a class="title" href="{{ route('productDetails', @$wishlist->product->id) }}">
                                            {{ @$wishlist->product->translation->name ?? @$wishlist->product->name }}
                                        </a>

                                        <p class="price">
                                            @if ($hasDiscount)
                                                ${{ number_format($discountedPrice, 2) }}
                                                <del>${{ number_format(@$wishlist->product->selling_price, 2) }}</del>
                                            @else
                                                ${{ number_format(@$wishlist->product->selling_price, 2) }}
                                            @endif
                                        </p>

                                        @if (isset($wishlist->product->rating))
                                            <p class="rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= floor(@$wishlist->product->rating))
                                                        <i class="fas fa-star"></i>
                                                    @elseif($i == ceil(@$wishlist->product->rating) && @$wishlist->product->rating - floor(@$wishlist->product->rating) >= 0.5)
                                                        <i class="fas fa-star-half-alt"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                                <span>({{ @$wishlist->product->reviews_count ?? 0 }} {{ __('ms_lang.reviews') }})</span>
                                            </p>
                                        @endif

                                        @if (@$wishlist->product->brand)
                                            <p class="brand">{{ @$wishlist->product->brand }}</p>
                                        @endif
                                    </div>

                                    @if (@$wishlist->product->stock_quantity <= 0)
                                        <div class="out_of_stock">
                                            <p>{{ __('ms_lang.out_of_stock') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                            @endif
                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>
</section>



@endsection
