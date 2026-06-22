@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ @ms_setting()->translation->name  }}
@endsection


@section('content')

<!--=========================
        BANNER 2 START
    ==========================-->

<section class="banner_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-2  d-none d-xxl-block">

                <ul class="menu_cat_item">
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('products.index', ['category' => $category->id]) }}">
                            <span>
                                @if($category->getFirstMediaUrl('categories'))
                                    <img src="{{ $category->getFirstMediaUrl('categories', 'thumb') }}" alt="{{ $category->name }}">
                                @else
                                    <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $category->title }}">
                                @endif
                            </span>
                            {{ $category->name }}
                        </a>
                        @if($category->sub_categories->count() > 0)
                        <ul class="menu_cat_droapdown">
                            @foreach($category->sub_categories as $subCategory)
                            <li>
                                <a href="{{ route('products.index', ['category' => $subCategory->id]) }}">
                                    {{ $subCategory->name }}
                                    @if($subCategory->sub_categories->count() > 0)
                                    <i class="fal fa-angle-left"></i>
                                    @endif
                                </a>
                                @if($subCategory->sub_categories->count() > 0)
                                <ul class="sub-sub-menu">
                                    @foreach($subCategory->sub_categories as $subSubCategory)
                                    <li><a href="{{ route('products.index', ['category' => $subSubCategory->id]) }}">{{ $subSubCategory->name }}</a></li>
                                    @endforeach
                                </ul>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </li>
                    @endforeach

                    <li class="all_category">
                        <a href="{{ route('categories') }}"> {{ __('ms_lang.all_category') }} <i class="far fa-arrow-left"></i></a>
                    </li>
                </ul>
            </div>
            <div class="col-xxl-7 col-lg-8">
                <div class="banner_content">
                    <div class="row banner_2_slider">
                        @foreach($advertisings as $advertising)
                        <div class="col-xl-12">
                            <a class="d-block" href="{{ $advertising->url_l ?? '#' }}">
                                <div class="banner_slider_2 wow fadeInUp"
                                    style="background: url({{ $advertising->getFirstMediaUrl('silders') ?: asset('site/assets/images/banner01.jpg') }});">
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 col-sm-12 col-md-12">
                <div class="row">
                    @if($advertisings->last() && $advertisings->last()->id !== $advertisings->first()->id)
                    <div class="col-xl-12">
                        <a class="d-block" href="{{ $advertisings->last()->url_l ?? '#' }}">
                            <div class="banner_2_add wow fadeInUp"
                                style="background: url({{ $advertisings->last()->getFirstMediaUrl('silders') ?: asset('site/assets/images/beauty_featured_products_banner_img.jpg') }});">
                            </div>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!--=========================
        BANNER 2 END
    ==========================-->




<!--============================
        FEATURES START
    ==============================-->
@include('site::pages.partials.services', ['services' => $services])

<!--============================
        FEATURES END
    ==============================-->



<!--============================
        CATEGORY 2 START
    ==============================-->
<section class="category category_2 middle-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xxl-5 col-md-3 col-xl-4">
                <div class="section_heading_2 section_heading">
                    <h3><span> {{__('ms_lang.categories')}}</span> </h3>
                </div>
            </div>
            <div class="col-xxl-7 col-md-9 col-xl-8">
                <div class="d-flex flex-wrap justify-content-end">

                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="{{ route('categories') }}">{{__('ms_lang.view_all')}}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row category_2_slider">

            @if ($categories->count() > 0)
                @foreach ($categories as $category)
                    <div class="col-2 wow fadeInUp">
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category_item">
                            <div class="img">
                                <img src="{{ $category->getFirstMediaUrl('categories', 'thumb') ?:  asset('site/assets/images/cosmetics.png') }}" alt="{{@$category->translation->name}}" class="img-fluid w-100">
                            </div>
                            <h3>{{@$category->translation->name}}</h3>
                        </a>
                    </div>
                @endforeach
            @else
                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/cosmetics.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3> مستلزمات التجميل</h3>
                    </a>
                </div>
                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/medical.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3>المستلزمات الطبية</h3>
                    </a>
                </div>
                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/skin.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3>منتجات العناية بالبشرة</h3>
                    </a>
                </div>

                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/baby.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3>مستلزمات الاطفال</h3>
                    </a>
                </div>


                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/paper.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3>الورقيات</h3>
                    </a>
                </div>
                <div class="col-2 wow fadeInUp">
                    <a href="#" class="category_item">
                        <div class="img">
                            <img src="{{ asset('site/assets/images/clean.png') }}" alt="Category" class="img-fluid w-100">
                        </div>
                        <h3>المنظفات</h3>
                    </a>
                </div>

            @endif
        </div>
    </div>
</section>
<!--============================
        CATEGORY 2 END
    ==============================-->


    <!--============================
        FLASH SELL 2 START
    ==============================-->
<section class="flash_sell_2 flash_sell middle-padding pb-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xxl-5 col-md-3 col-xl-4">
                <div class="section_heading_2 section_heading">
                    <h3><span> {{__('ms_lang.products')}}</span> </h3>
                </div>
            </div>
            <div class="col-xxl-7 col-md-9 col-xl-8">
                <div class="d-flex flex-wrap justify-content-end">
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="{{ route('products.index') }}">{{__('ms_lang.view_all')}}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt_25 xs_mt_0 flash_sell_2_slider">
            @foreach($cosmetics_products as $product)
                @php
                    $discount = get_product_discount($product->id);
                    $discountedPrice = get_product_discount_value($product->id);
                    $hasDiscount = $discount > 0;
                @endphp
                <div class="col-xl-1-5 wow fadeInUp">
                    <div class="product_item_2 product_item">
                        <div class="product_img">
                            <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p16.png') }}"
                                alt="{{ @$product->translation->name }}"
                                class="img-fluid w-100">

                            <ul class="discount_list">
                                @if($product->created_at->diffInDays(now()) <= 7)
                                    <li class="new">{{ __('ms_lang.new') }}</li>
                                @endif
                                @if ($hasDiscount)
                                    <li class="discount"><b>-</b> {{ $discount }}%</li>
                                @endif
                                @if ($product->medicine)
                                    <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                @endif
                            </ul>

                            <ul class="btn_list">
                                <li>
                                    <livewire:site::site.components.favorite-button :product-id="$product->id" :wire:key="'fav-cosmetics-'.$product->id" />
                                </li>
                                <li>
                                    @if ($product->stock_quantity > 0)
                                        <li>
                                            <livewire:site::site.components.cart-button :product-id="$product->id"
                                                :wire:key="'cart-grid-'.$product->id" />
                                        </li>
                                    @endif
                                </li>
                            </ul>
                        </div>

                        <div class="product_text">
                            <a class="title" href="{{route('productDetails', $product->id)}}">
                                {{ $product->name }}
                            </a>

                            <p class="price">
                                @if ($hasDiscount)
                                    جنيه {{ number_format($discountedPrice, 2) }}
                                    <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                @else
                                    جنيه {{ number_format($product->selling_price, 2) }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!--============================
        FLASH SELL 2 END
    ==============================-->



<!--============================
        FLASH SELL 2 START
    ==============================-->
    <section class="flash_sell_2 flash_sell middle-padding pb-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xxl-6 col-md-3 col-xl-4">
                    <div class="section_heading_2 section_heading">
                        <h3><span>{{__("ms_lang.products")}}</span>{{__("ms_lang.skin_care")}}</h3>
                    </div>
                </div>
                <div class="col-xxl-6 col-md-9 col-xl-8">
                    <div class="d-flex flex-wrap justify-content-end">
                        <!--<div class="simply-countdown simply-countdown-one"></div>--->
                        <div class="view_all_btn_area">
                            <a class="view_all_btn" href="#">{{__('ms_lang.shop_skin_care_products')}}</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt_25 xs_mt_0 flash_sell_2_slider">
                @if ($skin_care_products->count() > 0)
                @foreach ($skin_care_products as $skin_product)
                    @php
                        $discount = get_product_discount($skin_product->id);
                        $discountedPrice = get_product_discount_value($skin_product->id);
                        $hasDiscount = $discount > 0;
                    @endphp
                    <div class="col-xl-1-5 wow fadeInUp">
                        <div class="product_item_2 product_item">
                            <div class="product_img">
                                <img src="{{ $skin_product->getFirstMediaUrl('product_image') ?: asset('site/assets/images/p16.png') }}"
                                    alt="{{ @$skin_product->translation->name }}"
                                    class="img-fluid w-100">

                                <ul class="discount_list">
                                    @if($skin_product->created_at->gt(now()->subMonth()))
                                        <li class="new">{{ __('ms_lang.new') }}</li>
                                    @endif
                                    @if ($hasDiscount)
                                        <li class="discount"><b>-</b> {{ $discount }}%</li>
                                    @endif
                                    @if ($skin_product->medicine)
                                        <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                    @endif
                                </ul>

                                <ul class="btn_list">
                                    <li>
                                        <livewire:site::site.components.favorite-button :product-id="$skin_product->id" :wire:key="'fav-cosmetics-'.$skin_product->id" />
                                    </li>
                                    <li>
                                        @if ($skin_product->stock_quantity > 0)
                                            <li>
                                                <livewire:site::site.components.cart-button :product-id="$skin_product->id"
                                                    :wire:key="'cart-grid-'.$skin_product->id" />
                                            </li>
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

                                <a class="title" href="{{route('productDetails', $skin_product->id)}}">
                                    {{ @$skin_product->translation->name }}
                                </a>

                                <p class="price">
                                    @if ($hasDiscount)
                                        جنيه {{ number_format($discountedPrice, 2) }}
                                        <del>جنيه {{ number_format($skin_product->selling_price, 2) }}</del>
                                    @else
                                        جنيه {{ number_format($skin_product->selling_price, 2) }}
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
<!--============================
        FLASH SELL 2 END
    ==============================-->






<!--============================
        SPECIAL PRODUCT 2 START
    ==============================-->
<section class="special_product_2 flash_sell flash_sell_2 middle-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 col-md-4 col-xl-4">
                <div class="section_heading_2 section_heading">
                    <h3>
                        <span>{{ __('ms_lang.discount') }}<span> {{__('ms_lang.week')}}
                    </h3>
                </div>
            </div>
            <div class="col-lg-8 col-md-8 col-xl-8">
                <div class="d-flex justify-content-between">
                    <div class=""></div>
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="#">{{__('ms_lang.shop_discount')}}</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt_15">
            <div class="col-xl-4  d-none d-lg-block wow fadeInLeft">
                <div class="special_product_banner"><a href="" class="d-block img-fluid h-100">
                        <img src="{{ asset('site/assets/images/sign_in_img_2.jpg') }}" alt="special product" class="img-fluid w-100"></a>
                </div>
            </div>
            <div class="col-xl-8">
                @if($weekly_discount_products->count() > 0)
                <div class="row">
                    @foreach($weekly_discount_products as $product)
                        @if($product->is_active == 1)
                            @php
                                $discount = get_product_discount($product->id);
                                $discountedPrice = get_product_discount_value($product->id);
                                $hasDiscount = $discount > 0;
                            @endphp
                            <div class="col-md-6 wow fadeInUp">
                                <div class="special_product_item">
                                    <div class="special_product_img">
                                        <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p18.png') }}" alt="{{ @$product->translation->name }}" class="img-fluid w-100">
                                        @if($hasDiscount)
                                            <span class="discount">{{__('ms_lang.discount')}} {{ $discount }}%</span>
                                        @endif
                                    </div>
                                    <div class="special_product_text">
                                        <a class="title" href="#">
                                            {{@$product->translation->name}}
                                        </a>
                                        <span>({{ $product->reviews_count ?? 0 }})</span>
                                        <p class="price">
                                            @if ($hasDiscount)
                                                جنيه {{ number_format($discountedPrice, 2) }}
                                                <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                            @else
                                                جنيه {{ number_format($product->selling_price, 2) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!--============================
        SPECIAL PRODUCT 2 END
    ==============================-->








<!--================================
        GADGET LARGE BANNER START
    ==================================-->
<section class="gadget_large_banner middle-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 wow fadeInUp">
                <a href="" class="gadget_large_banner_bg"
                    style="background: url({{ asset('site/assets/images/f-2.jpg') }});">
                    <div class="text">
                        <p>منتجات العناية بالمرأة</p>
                        <h3>تسوقي عبر موقعنا في كل منتجات للعناية بالوجه و الجسم</h3>

                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<!--================================
        GADGET LARGE BANNER END
    ==================================-->









<section class="new_arrival_2 mt_95">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-sm-9">
                <div class="section_heading_2 section_heading">
                    <h3>{{ __('ms_lang.products') }} <span>{{__('ms_lang.new_en')}}</span></h3>
                </div>
            </div>
            <div class="col-xl-6 col-sm-3">
                <div class="view_all_btn_area">
                    <a class="view_all_btn" href="#">{{__('ms_lang.show_all')}}</a>
                </div>
            </div>
        </div>

        <div class="row mt_15">
            @if ($new_products->count() > 0)
                @foreach ($new_products as $product )
                    @php
                        $discount = get_product_discount($product->id);
                        $discountedPrice = get_product_discount_value($product->id);
                        $hasDiscount = $discount > 0;
                    @endphp
                    <div class="col-xl-1-5 col-6 col-md-4 col-xl-3 wow fadeInUp">
                        <div class="product_item_2 product_item">
                            <div class="product_img">
                                <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p18.png') }}" alt="{{ @$product->translation->name }}" class="img-fluid w-100">
                                <ul class="discount_list">
                                    @if ($product->created_at->diffInDays(now()) <= 7)
                                        <li class="new">{{ __('ms_lang.new') }}</li>
                                    @endif
                                    @if ($hasDiscount)
                                        <li class="discount"><b>-</b> {{ $discount }}%</li>
                                    @endif
                                    @if ($product->medicine)
                                        <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                    @endif
                                </ul>
                                <ul class="btn_list">
                                    <li>
                                        <livewire:site::site.components.favorite-button :product-id="$product->id" :wire:key="'fav-cosmetics-'.$product->id" />
                                    </li>
                                    <li>
                                        @if ($product->stock_quantity > 0)
                                            <li>
                                                <livewire:site::site.components.cart-button :product-id="$product->id"
                                                    :wire:key="'cart-grid-'.$product->id" />
                                            </li>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <div class="product_text">
                                <p class="rating">
                                    {{-- @for($i=1; $i<=5; $i++)
                                        <i class="{{ $i  ? 'fas fa-star' : 'far fa-star' }}"></i>
                                        @endfor
                                        <span>({{ $product->reviews_count ?? 0 }})</span> --}}
                                </p>

                                <a class="title" href="{{route('productDetails', $product->id)}}">
                                    {{ @$product->translation->name }}
                                </a>

                                <p class="price">
                                    @if ($hasDiscount)
                                        جنيه {{ number_format($discountedPrice, 2) }}
                                        <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                    @else
                                        جنيه {{ number_format($product->selling_price, 2) }}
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




<!--============================
        FLASH SELL 2 START
    ==============================-->
<section class="flash_sell_2 flash_sell middle-padding pb-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xxl-6 col-md-3 col-xl-4">
                <div class="section_heading_2 section_heading">
                    <h3>{{ __('ms_lang.Supplies') }} <span>{{__('ms_lang.baby') }}</span></h3>
                </div>
            </div>
            <div class="col-xxl-6 col-md-9 col-xl-8">
                <div class="d-flex flex-wrap justify-content-end">
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="#">{{__('ms_lang.shop_discount')}}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt_25 xs_mt_0 flash_sell_2_slider">
            @if ($baby_products->count() > 0)
            @foreach ($baby_products as $product)
                @php
                    $discount = get_product_discount($product->id);
                    $discountedPrice = get_product_discount_value($product->id);
                    $hasDiscount = $discount > 0;
                @endphp
                <div class="col-xl-1-5 wow fadeInUp">
                    <div class="product_item_2 product_item">
                        <div class="product_img">
                            <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p16.png') }}"
                                alt="{{ @$product->translation->name }}"
                                class="img-fluid w-100">

                            <ul class="discount_list">
                                @if ($product->created_at->diffInDays(now()) <= 7)
                                    <li class="new">{{ __('ms_lang.new') }}</li>
                                @endif
                                @if ($hasDiscount)
                                    <li class="discount"><b>-</b> {{ $discount }}%</li>
                                @endif
                                @if ($product->medicine)
                                    <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                @endif
                            </ul>

                            <ul class="btn_list">
                                <li>
                                    <livewire:site::site.components.favorite-button :product-id="$product->id" :wire:key="'fav-cosmetics-'.$product->id" />
                                </li>
                                @if ($product->stock_quantity > 0)
                                    <li>
                                        <livewire:site::site.components.cart-button :product-id="$product->id"
                                            :wire:key="'cart-grid-'.$product->id" />
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <div class="product_text">
                            <p class="rating">
                                {{-- @for($i=1; $i<=5; $i++)
                                    <i class="{{ $i  ? 'fas fa-star' : 'far fa-star' }}"></i>
                                    @endfor
                                    <span>({{ $product->reviews_count ?? 0 }})</span> --}}
                            </p>

                            <a class="title" href="">
                                {{ @$product->translation->name }}
                            </a>

                            <p class="price">
                                @if ($hasDiscount)
                                    جنيه {{ number_format($discountedPrice, 2) }}
                                    <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                @else
                                    جنيه {{ number_format($product->selling_price, 2) }}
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




<section class="trending_product_2 middle-padding">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="section_heading_2 section_heading mb_15">
                    <h3>المنتجات <span>الرائجة</span></h3>
                </div>
            </div>
        </div>
        <div class="row wow fadeInUp">
            <div class="col-12">
                <div class="product_tabs">
                    @if (count($categoryProducts) > 0)
                    @foreach ( $categoryProducts as $data )
                    <div data-pws-tab="tab{{ $data['category']->id }}" data-pws-tab-name="{{@$data['category']->translation->name}}">
                        <div class="row">
                            @if (count($data['products']) > 0)
                            @foreach ($data['products'] as $product )
                                @php
                                    $discount = get_product_discount($product->id);
                                    $discountedPrice = get_product_discount_value($product->id);
                                    $hasDiscount = $discount > 0;
                                @endphp
                                <div class="col-xl-1-5 col-6 col-md-4 col-xl-3 wow fadeInUp">
                                    <div class="product_item_2 product_item">
                                        <div class="product_img">
                                            <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p18.png') }}" alt="{{ @$product->translation->name }}" class="img-fluid w-100">
                                            <ul class="discount_list">
                                                @if ($product->created_at->diffInDays(now()) <= 7)
                                                    <li class="new">{{ __('ms_lang.new') }}</li>
                                                @endif
                                                @if ($hasDiscount)
                                                    <li class="discount"><b>-</b> {{ $discount }}%</li>
                                                @endif
                                                @if ($product->medicine)
                                                    <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                                @endif
                                            </ul>
                                            <ul class="btn_list">
                                                <li>
                                                    <livewire:site::site.components.favorite-button :product-id="$product->id" :wire:key="'fav-cosmetics-'.$product->id" />
                                                </li>
                                                @if ($product->stock_quantity > 0)
                                                    <li>
                                                        <livewire:site::site.components.cart-button :product-id="$product->id"
                                                            :wire:key="'cart-grid-'.$product->id" />
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                        <div class="product_text">
                                            <p class="rating">
                                                {{-- @for($i=1; $i<=5; $i++)
                                                    <i class="{{ $i  ? 'fas fa-star' : 'far fa-star' }}"></i>
                                                    @endfor
                                                    <span>({{ $product->reviews_count ?? 0 }})</span> --}}
                                            </p>

                                            <a class="title" href="">
                                                {{ @$product->translation->name }}
                                            </a>

                                            <p class="price">
                                                @if ($hasDiscount)
                                                    جنيه {{ number_format($discountedPrice, 2) }}
                                                    <del>جنيه {{ number_format($product->selling_price, 2) }}</del>
                                                @else
                                                    جنيه {{ number_format($product->selling_price, 2) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!--============================
        TRENDING PRODUCT 2 END
    ==============================-->



<!--=========================
        BRAND 2 START
    ==========================-->

{{-- @include('site::pages.partials.brands', ['brands' => $brands]) --}}


<!--=========================
        BRAND 2 END
    ==========================-->


<!--=========================
        BLOG 2 START
    ==========================-->


@include('site::pages.partials.blogs', ['blogs' => $blogs])


<!--=========================
        BLOG 2 END
    ==========================-->




<!--========================
        SUBSCRIPTION 2 START
    ==========================-->
{{-- <section class="subscription_2 mt_50 xs_mt_0" style="background: url(assets/images/SPM.png);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-6 col-lg-8 wow fadeInUp">
                <div class="subscription_2_text">
                    <h2>احصل علي <span> 70% </span> كوبون خصم</h2>
                    <p>اشترك في النشرة الاخبارية</p>
                    <form action="#">
                        <input type="text" placeholder="البريد الالكتروني">
                        <button type="submit" class="common_btn">اشترك</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<!--========================
        SUBSCRIPTION 2 END
    ==========================-->

<!--=========================
        GADGET FOOTER START
    ==========================-->
@endsection

@section('js')
@endsection
