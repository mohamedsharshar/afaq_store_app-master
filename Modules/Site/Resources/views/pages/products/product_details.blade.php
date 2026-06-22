@extends('site::layouts.master')

@section('title')
    {{ $product->translation->name }} | {{ @ms_setting()->translation->name  }}
@endsection

@section('content')

    <section class="page_banner" style="background: url({{ asset('site/assets/images/page_banner_bg.jpg') }});">
        <div class="page_banner_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="page_banner_text wow fadeInUp">
                            <h1>{{ $product->translation->name ?? '' }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.Home') }}</a>
                                </li>
                                <li><a href="#">{{ __('ms_lang.product_details') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="shop_details mt_100">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-10 wow fadeInLeft">
                            <div class="shop_details_slider_area">
                                <div class="row">
                                    <div class="col-xl-2 col-lg-3 col-md-3 order-2 order-md-1">
                                        <div class="row details_slider_nav">
                                            @if ($product->hasMedia('product_images'))
                                                @foreach ($product->getMedia('product_images') as $image)
                                                    <div class="col-12">
                                                        <div class="details_slider_nav_item">
                                                            <img src="{{ $image->getUrl() }}"
                                                                alt="{{ $product->translation->name ?? 'Product' }}"
                                                                class="img-fluid w-100">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="col-12">
                                                    <div class="details_slider_nav_item">
                                                        <img src="{{ asset('site/assets/images/p16.png') }}"
                                                            alt="Default Product" class="img-fluid w-100">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-10 col-lg-9 col-md-9  order-md-1">
                                        <div class="row details_slider_thumb">
                                            @if ($product->hasMedia('product_images'))
                                                @foreach ($product->getMedia('product_images') as $image)
                                                    <div class="col-12">
                                                        <div class="details_slider_thumb_item">
                                                            <img src="{{ $image->getUrl() }}"
                                                                alt="{{ $product->translation->name ?? 'Product' }}"
                                                                class="img-fluid w-100">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="col-12">
                                                    <div class="details_slider_thumb_item">
                                                        <img src="{{ asset('site/assets/images/p16.png') }}"
                                                            alt="Default Product" class="img-fluid w-100">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeInUp">
                            <div class="shop_details_text">
                                @php
                                    $discount = get_product_discount($product->id);
                                    $discountedPrice = get_product_discount_value($product->id);
                                    $hasDiscount = $discount > 0;
                                @endphp
                                <p class="category">{{ @$product->category->translation->name }}</p>
                                <h2 class="details_title">{{ @$product->translation->name }}</h2>
                                <div class="d-flex flex-wrap align-items-center">
                                    <p class="stock">
                                        {{ $product->stock_quantity > 0 ? __('ms_lang.In Stock') : __('ms_lang.Out of Stock') }}
                                    </p>
                                    @if ($hasDiscount)
                                        <span class="discount_badge ms-3">{{ $discount }}%
                                            {{ __('ms_lang.discount') }}</span>
                                    @endif
                                </div>
                                <h3 class="price">
                                    جنيه {{ number_format($hasDiscount ? $discountedPrice : $product->selling_price, 2) }}
                                    @if ($hasDiscount)
                                        <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                    @endif
                                </h3>
                                <p class="short_description">{{ @$product->translation->description }}</p>

                                <livewire:site::site.components.second-cart-button :product-id="$product->id"
                                    :wire:key="'fav-cosmetics-'.$product->id" />

                                <ul class="details_list_btn">
                                    <li>
                                        <livewire:site::site.components.favorite-button :productId="$product->id"
                                            designType="btn" />
                                    </li>
                                </ul>

                                <ul class="details_tags_sku">
                                    <li><span>{{ __('ms_lang.SKU') }}:</span> {{ $product->sku }}</li>
                                    <li><span>{{ __('ms_lang.Category') }}:</span>
                                        {{ @$product->category->translation->name }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('site::pages.partials.related_products', ['related_products' => $related_products])

@endsection
