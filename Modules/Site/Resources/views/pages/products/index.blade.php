@extends('site::layouts.master')

@section('title')
{{ __('ms_lang.products') }}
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
                            <h1>{{ __('ms_lang.products') }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.products') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=========================
        PAGE BANNER END
    ==========================-->

    <!--============================
        SHOP PAGE START
    =============================-->
    <section class="shop_page mt_100 mb_100">
        <div class="container">
            <livewire:site::site.components.product-filters />
        </div>
    </section>
    <!--============================
        SHOP PAGE END
    =============================-->
@endsection
