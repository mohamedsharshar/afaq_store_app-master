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
                            <h1>{{ __('ms_lang.return_policy') }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.return_policy') }}</a></li>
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


    <!--=============================
        RETURN POLICY START
    ==============================-->
    <section class="return_policy mt_55 mb_100">
        <div class="container">
            <div class="row wow fadeInUp">
                <div class="col-12">
                    <div class="privacy_policy_text">
                        @if($policies->isNotEmpty())
                            @foreach($policies as $policy)
                                <h3>{{ $policy->name }}</h3>
                                <p>{!! $policy->details !!}</p>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=============================
        RETURN POLICY END
    ==============================-->
@endsection
