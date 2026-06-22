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
                                <h1>{{ __('ms_lang.contact_us') }}</h1>
                                <ul>
                                    <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                    <li><a href="#">{{ __('ms_lang.contact_us') }}</a></li>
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
                CONTACT US START
            =============================-->
        <section class="contact_us mt_75">
            <div class="container">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <div class="contact_info wow fadeInUp" style="min-height: 200px;">
                            <span><img src="{{ asset('site/assets/images/call_icon_black.png') }}" alt="call" class="img-fluid"></span>
                            <h3 class="m-3">{{ __('ms_lang.call_us') }}</h3>
                            @if($settings->hotline_phone)
                                <a href="tel:{{ $settings->hotline_phone }}">{{ $settings->hotline_phone }}</a>
                            @endif
                            @if($settings->mobile)
                                <a href="tel:{{ $settings->mobile }}">{{ $settings->mobile }}</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="contact_info wow fadeInUp" style="min-height: 200px;">
                            <span><img src="{{ asset('site/assets/images/mail_icon_black.png') }}" alt="Mail" class="img-fluid"></span>
                            <h3 class="m-3">{{ __('ms_lang.email_us') }}</h3>
                            @if($settings->email)
                                <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                            @endif
                            @if($settings->mobile2)
                                <a href="https://wa.me/{{ $settings->mobile2 }}">{{ $settings->mobile2 }}</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="contact_info wow fadeInUp" style="min-height: 200px;">
                            <span><img src="{{ asset('site/assets/images/location_icon_black.png') }}" alt="Map" class="img-fluid"></span>
                            <h3 class="m-3">{{ __('ms_lang.our_location') }}</h3>
                            <p>
                                <a class="p-3" href="https://maps.google.com/maps?q={{ urlencode($settings->google_map) }}" target="_blank">
                                    {{ __('ms_lang.our_address') }}
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt_75">
                    <div class="col-lg-5">
                        <div class="contact_img wow fadeInLeft">
                            <img src="{{ asset('site/assets/images/contact_message.jpg') }}" alt="contact" class="img-fluid w-100">
                            <div class="contact_hotline">
                                <h3>{{ __('ms_lang.hotline') }}</h3>
                                @if($settings->whatsapp)
                                    <a href="https://wa.me/{{ $settings->whatsapp }}" target="_blank">{{ $settings->whatsapp }}</a>
                                @endif
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="contact_form wow fadeInRight">
                            <h2>{{ __('ms_lang.get_in_touch') }} 👋</h2>
                            <form action="{{ route('contact.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="single_input">
                                            <label>{{ __('ms_lang.name') }}</label>
                                            <input type="text" name="name" placeholder="{{ __('ms_lang.enter_name') }}" value="{{ old('name') }}" required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="single_input">
                                            <label>{{ __('ms_lang.email') }}</label>
                                            <input type="email" name="email" placeholder="{{ __('ms_lang.enter_email') }}" value="{{ old('email') }}" required>
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="single_input">
                                            <label>{{ __('ms_lang.phone') }}</label>
                                            <input type="text" name="phone" placeholder="{{ __('ms_lang.enter_phone') }}" value="{{ old('phone') }}" required>
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="single_input">
                                            <label>{{ __('ms_lang.subject') }}</label>
                                            <input type="text" name="subject" placeholder="{{ __('ms_lang.enter_subject') }}" value="{{ old('subject') }}" required>
                                            @error('subject')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="single_input">
                                            <label>{{ __('ms_lang.message') }}</label>
                                            <textarea name="message" rows="7" placeholder="{{ __('ms_lang.enter_message') }}" required>{{ old('message') }}</textarea>
                                            @error('message')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <button type="submit" class="common_btn">
                                            {{ __('ms_lang.send_message') }}
                                            <i class="fas fa-long-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @if($settings->google_map)
                <div class="contact_map mt_100 wow fadeInUp">
                    <iframe
                        src="https://maps.google.com/maps?q={{ urlencode($settings->google_map) }}&output=embed"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            @endif
        </section>
        <!--============================
                CONTACT US END
            =============================-->
@endsection
