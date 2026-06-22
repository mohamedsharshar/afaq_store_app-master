@extends('site::layouts.master')

@section('title')
    {{ __('ms_lang.sales') }} | {{ @ms_setting()->translation->name  }}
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
                            <h1>{{ __('ms_lang.sales') }}</h1>
                            <ul>
                                <li><a href="{{ url('/') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.sales') }}</a></li>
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
            SALES START
        =============================-->
    <section class="flash_deals mt_100 mb_100">
        <div class="container">
            @foreach ($sales as $sale)
                @if($sale->active_products_count > 0)
                    <div class="sale-section mb-5">
                        <!-- Sale Header -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="falsh_deals_heading text-center">
                                    @if($sale->getFirstMediaUrl('sale_images'))
                                        <div class="sale-banner mb-3">
                                            <img src="{{ $sale->getFirstMediaUrl('sale_images') }}"
                                                    alt="{{ $sale->name }}"
                                                    class="img-fluid rounded"
                                                    style="max-height: 200px; object-fit: cover;">
                                        </div>
                                    @endif
                                    <h2 class="text-primary">{{ $sale->name }}</h2>
                                    @if($sale->details)
                                        <p class="mt-3 lead">{{ $sale->details }}</p>
                                    @endif
                                    <div class="sale-info mt-3">
                                        <span class="badge bg-success fs-6">
                                            {{ $sale->active_products_count }} {{ __('ms_lang.products') }}
                                        </span>
                                        @if($sale->price)
                                            <span class="badge bg-danger fs-6 ms-2">
                                                {{ __('ms_lang.special_price') }}: ${{ number_format($sale->price, 2) }}
                                            </span>
                                        @endif
                                        @if($sale->ends_at)
                                            <div class="countdown-timer mt-3">
                                                <h6 class="text-warning mb-2">{{ __('ms_lang.sale_ends_in') }}:</h6>
                                                <div class="simply-countdown simply-countdown-sale-{{ $sale->id }}"
                                                     data-date="{{ $sale->ends_at->format('Y-m-d H:i:s') }}"></div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            @foreach ($sale->activeProducts as $product)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4 wow fadeInUp">
                                    <div class="product_item_2 product_item h-100">
                                        <div class="product_img position-relative">
                                            <img src="{{ $product->getFirstMediaUrl('product_images') ?: asset('site/assets/images/p16.png') }}"
                                                alt="{{ $product->name }}"
                                                class="img-fluid w-100"
                                                style="height: 250px; object-fit: cover;">

                                            <ul class="btn_list">
                                                <li>
                                                    <livewire:site::site.components.favorite-button
                                                        :product-id="$product->id"
                                                        :wire:key="'fav-sale-'.$sale->id.'-'.$product->id" />
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="product_text p-3 text-center">
                                            <a class="title d-block h5 mb-2 text-decoration-none"
                                               href="{{ route('productDetails', $product->id) }}">
                                                {{ $product->translation->name ?? $product->name }}
                                            </a>

                                            @if($product->category && $product->category->translation)
                                                <p class="category small text-muted mb-2">
                                                    {{ $product->category->translation->name }}
                                                </p>
                                            @endif

                                            @if($product->stock_quantity <= 0)
                                                <div class="out-of-stock-badge">
                                                    <span class="badge bg-warning text-dark">
                                                        {{ __('ms_lang.out_of_stock') }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if (!$loop->last)
                            <div class="row mt-5">
                                <div class="col-12">
                                    <hr class="my-5 border-primary">
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach

            @if ($sales->isEmpty() || !$sales->sum('active_products_count'))
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tag fa-4x text-muted mb-4"></i>
                            <h4>{{ __('ms_lang.no_sales_available') }}</h4>
                            <p class="text-muted">{{ __('ms_lang.check_back_later') }}</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                                {{ __('ms_lang.browse_products') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!--============================
            SALES END
        =============================-->
@endsection

@push('js')
    @if ($sales->where('ends_at')->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                $('.simply-countdown-one').each(function() {
                    var countdownDate = $(this).data('date');
                    simplyCountdown(this, {
                        year: new Date(countdownDate).getFullYear(),
                        month: new Date(countdownDate).getMonth() + 1,
                        day: new Date(countdownDate).getDate(),
                        enableUtc: false
                    });
                });
            });
        </script>
    @endif
@endpush
