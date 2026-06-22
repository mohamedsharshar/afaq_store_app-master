@php
    $socials = getSocialMedia();
    $categories = get_all_categories();
    $settings = ms_setting();
@endphp
<footer class="footer_2 pt_30" style="background: url({{ asset('site/assets/images/footer_2_bg_2.jpg') }});">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-3 col-md-6 col-lg-3 wow fadeInUp">
                <div class="footer_2_logo_area">

                    <img src="{{ asset('site/assets/images/wlogo1.png') }}">

                    <ul>
                        @if($socials && $socials->count() > 0)
                            @foreach($socials as $social)
                                <li><a href="{{ $social->url_link }}"><i class="{{ $social->image }}"></i></a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>


            <div class="col-xl-2 col-md-4 col-lg-2 col-6 wow fadeInUp">
                <div class="footer_link">
                    <h3>{{ __('ms_lang.categories') }}</h3>
                    <ul>
                        @if($categories && $categories->count() > 0)
                            @foreach($categories as $category)
                                <li><a href="{{ route('products.index', ['category' => $category->id]) }}"><i class="fal fa-angle-left"></i>{{ $category->name }}</a></li>
                            @endforeach
                        @endif

                    </ul>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-lg-2 col-6 wow fadeInUp">
                <div class="footer_link">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="{{ route('about-us') }}"><i class="fal fa-angle-left"></i>{{ __('ms_lang.About Us') }}</a></li>
                        <li><a href="{{ route('blogs.index') }}"><i class="fal fa-angle-left"></i>{{ __('ms_lang.blogs') }}</a></li>
                        <li><a href="{{ route('return_policy') }}"><i class="fal fa-angle-left"></i>{{ __('ms_lang.return_policy') }}</a></li>
                        <li><a href="{{ route('contact_us') }}"><i class="fal fa-angle-left"></i>{{ __('ms_lang.contact_us') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-md-4 col-lg-3 wow fadeInUp">
                <div class="footer_link footer_logo_area">
                    <h3>{{ __('ms_lang.About Us') }}</h3>
                    <p>
                        @if($settings?->google_map)
                            <b><img src="{{ asset('site/assets/images/location_icon_white.png') }}" alt="Map"
                                    class="img-fluid"></b>
                            <span>{{ __('ms_lang.address') }}</span>
                                {{ $settings?->google_map }}
                        @endif
                    </p>
                    <p>
                        @if($settings?->hotline_phone)
                            <b><img src="{{ asset('site/assets/images/phone_icon_white.png') }}" alt="Call"
                                class="img-fluid"></b>
                                <span>{{ __('ms_lang.hoteline') }}</span>
                                <a href="tel:{{ $settings?->hotline_phone }}">{{ $settings?->hotline_phone }}</a>
                        @endif
                    </p>
                    <p>
                        @if($settings?->email)
                            <b><img src="{{ asset('site/assets/images/mail_icon_white.png') }}" alt="Mail"
                                    class="img-fluid"></b>
                            <span>{{ __('ms_lang.email') }}</span>
                            <a href="mailto:{{ $settings?->email }}">{{ $settings?->email }}</a>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer_copyright">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="gadget_footer_copyright">
                        <p>جميع الحقوق محفوظة شركة بيورسوفت 2025</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--=========================
        GADGET FOOTER END
    ==========================-->


<!--==========================
        SCROLL BUTTON START
    ===========================-->
<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
