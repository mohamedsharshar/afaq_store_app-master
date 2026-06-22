@extends('site::layouts.master')

@section('title')
{{ $sale->name }}
@endsection

@section('content')
    <!--=========================
        PAGE BANNER START
    ==========================-->
    <section class="page_banner" style="background: url({{ asset('site/assets/images/page_banner_bg.jpg') }});">
        <div class="page_banner_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="page_banner_text wow fadeInUp">
                            <h1>{{ $sale->name }}</h1>
                            <ul>
                                <li><a href="{{ url('/') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                <li><a href="{{ route('sales.index') }}">{{ __('ms_lang.sales') }}</a></li>
                                <li><a href="#">{{ $sale->name }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=========================
        PAGE BANNER START
    ==========================-->

    <!--============================
        SALE PRODUCTS START
    =============================-->
    <section class="flash_deals mt_100 mb_100">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="falsh_deals_heading text-center">
                        <h3>{{ $sale->name }}</h3>
                        @if($sale->ends_at)
                        <div class="simply-countdown simply-countdown-one" data-date="{{ $sale->ends_at->format('Y-m-d H:i:s') }}"></div>
                        @endif
                        <p class="mt-3">{{ $sale->details }}</p>
                        <p class="text-muted">{{ __('ms_lang.showing') }} {{ $products->total() }} {{ __('ms_lang.products') }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach($products as $product)
                <div class="col-xl-1-5 col-6 col-md-4 col-xl-3 wow fadeInUp">
                    <div class="product_item_2 product_item">
                        <div class="product_img">
                            <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/product_7.png') }}"
                                 alt="{{ $product->name }}" class="img-fluid w-100">
                            <ul class="discount_list">
                                <li class="discount">
                                    <b>-</b> {{ $sale->price ?? '0' }}%
                                </li>
                            </ul>
                            <ul class="btn_list">
                                <li>
                                    <a href="#">
                                        <img src="{{ asset('site/assets/images/compare_icon_white.svg') }}" alt="Compare" class="img-fluid">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img src="{{ asset('site/assets/images/love_icon_white.svg') }}" alt="Love" class="img-fluid">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img src="{{ asset('site/assets/images/cart_icon_white.svg') }}" alt="Cart" class="img-fluid">
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="product_text">
                            <a class="title" href="{{ route('productDetails', $product->id) }}">
                                {{ Str::limit($product->name, 30) }}
                            </a>
                            <p class="price">
                                @if($sale->price)
                                    جنيه{{ number_format($product->price * (1 - $sale->price/100), 2) }}
                                    <del>جنيه{{ number_format($product->price, 2) }}</del>
                                @else
                                    جنيه{{ number_format($product->price, 2) }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($products->hasPages())
                    <div class="row">
                        <div class="pagination_area">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt_50">
                                    @if($products->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="far fa-arrow-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">
                                                <i class="far fa-arrow-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @for($page = 1; $page <= $products->lastPage(); $page++)
                                        @if($page == $products->currentPage())
                                            <li class="page-item" aria-current="page">
                                                <span class="page-link active">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    @if($products->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">
                                                <i class="far fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="far fa-arrow-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                @endif
        </div>
    </section>
    <!--============================
        SALE PRODUCTS END
    =============================-->
@endsection
