@extends('site::layouts.master')

@section('title')
{{ __('ms_lang.about_us') }}
@endsection

@section('content')
<!--=========================
        PAGE BANNER START
    ==========================-->
    <section class="page_banner" style="background: url(assets/images/page_banner_bg.jpg);">
        <div class="page_banner_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="page_banner_text wow fadeInUp">
                            <h1>{{ __('ms_lang.About Us') }}</h1>
                            <ul>
                                <li><a href="#"><i class="fal fa-home-lg"></i> {{ __('ms_lang.Home') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.About') }}</a></li>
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


    <!--=========================
        ABOUT US PAGE START
    ==========================-->

    <section class="about_us mt_100">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-xxl-5 col-md-10 col-lg-6 wow fadeInLeft">
                    <div class="about_us_img">
                        @if($experienceContent->isNotEmpty())
                            @foreach($experienceContent as $item)
                                <div class="img">
                                    @if($item->getFirstMediaUrl('static_pages'))
                                        <img src="{{ $item->getFirstMediaUrl('static_pages', 'thumb') }}" alt="{{ $item->translate()->name }}" class="img-fluid w-100">
                                    @else
                                        <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $item->translate()->name }}" class="img-fluid w-100">
                                    @endif
                                </div>
                                <h3>12+ <span>{{ $item->translate()->name }}</span></h3>
                                <p>{!! $item->translate()->details !!}
                                    <span>{{ @$item->added_by?->name }}</span>
                                </p>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="col-xxl-6 col-lg-6 wow fadeInRight">
                    <div class="about_us_text">
                        <h6>{{ $aboutTitle->name ?? '' }}</h6>
                        <h2>{!! $aboutTitle->details ?? '' !!}</h2>
                        <p class="description">{!! $aboutDescription->details ?? '' !!}</p>

                        <ul>
                            @if($aboutFeatures->isNotEmpty())
                                @foreach($aboutFeatures as $feature)
                                <li>
                                    <h4>{{ $feature->name }}</h4>
                                    <p>{!! $feature->details !!}</p>
                                </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features mt_75">
        <div class="container">
            <div class="row">
                @foreach($services as $service)
                    <div class="col-xl-3 col-md-6 wow fadeInUp">
                        <div class="features_item {{ $service->extra_field }}">
                            <div class="icon">
                                @if($service->getFirstMediaUrl('static_pages'))
                                    <img src="{{ $service->getFirstMediaUrl('static_pages', 'thumb') }}" alt="{{ $service->translate()->name }}">
                                @else
                                    <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $service->translate()->name }}">
                                @endif
                            </div>
                            <div class="text">
                                <h3>{{ $service->name }}</h3>
                                <p>{!! $service->details !!}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="about_choose mt_95 pt_100 pb_100">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-lg-7">
                    <div class="about_choose_text">
                        <div class="row">
                            <div class="col-12">
                                <div class="section_heading_2 section_heading mb_15">
                                    <h3>{{ @$bestTitle->name }}</span></h3>
                                </div>
                            </div>

                            @if($whyWeBestContent->isNotEmpty())
                                @foreach($whyWeBestContent as $item)
                                    <div class="col-xl-6 col-md-6 wow fadeInUp">
                                        <div class="about_choose_text_box">
                                            <span><i class="{{ $item->img ?? asset('site/assets/images/feature-icon_1.svg') }}"></i></span>
                                            <h4>{{ $item->translate()->name }}</h4>
                                            <p>{!! $item->translate()->details !!}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="brand_2 mt_95">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-sm-9">
                    <div class="section_heading_2 section_heading">
                        <h3>{{ $brandsTitle->name ?? ''}}</h3>
                    </div>
                </div>
                <div class="col-xl-6 col-sm-3">
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="#">{!! $brandsTitle->details ?? '' !!}</a>
                    </div>
                </div>
            </div>
            <div class="row mt_40">
                <div class="col-12">
                    @if($brands->isNotEmpty())
                        <ul>
                            @foreach($brands as $brand)
                            <li class="wow fadeInUp">
                                <a href="shop.html">
                                    @if($brand->getFirstMediaUrl('static_pages'))
                                        <img src="{{ $brand->getFirstMediaUrl('static_pages', 'thumb') }}" alt="{{ $brand->name }}" class="img-fluid">
                                    @else
                                        <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $brand->name }}" class="img-fluid">
                                    @endif
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="about_video mt_100">
        <div class="container">
            <div class="row">
                <div class="col-12 wow fadeInUp">
                    <div class="about_video_area">
                        <img src="assets/images/about_video_bg.jpg" alt="about video" class="img-fluid w-100">
                        <div class="overlay">
                            <a class="venobox play_btn" data-autoplay="true" data-vbtype="video"
                                href="https://youtu.be/nqye02H_H6I?si=Yq79QYJhfIT_wkC_">
                                <i class=" fas fa-play"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="counter_part mt_100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="counter_area">
                        <ul>
                            @if($counters)
                                @foreach ($counters as $counter)
                                    <li class="wow fadeInUp">
                                        <div class="icon">
                                            @if($counter->getFirstMediaUrl('static_pages'))
                                            <img src="{{ $counter->getFirstMediaUrl('static_pages', 'thumb') }}" alt="{{ $counter->name }}" class="img-fluid w-100">
                                            @else
                                            <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $counter->name }}" class="img-fluid w-100">
                                            @endif
                                        </div>
                                        <h2><span class="counter">{{ $counter->details }}</span></h2>
                                        <p>{{ $counter->name }}</p>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

@include('site::pages.partials.blogs', ['blogs' => $blogs])

    <!--=========================
        ABOUT US PAGE START
    ==========================-->
@endsection
