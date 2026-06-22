@php
$setting=ms_setting();

@endphp
<header class="header_2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2">
                <div class="header_logo_area">
                    <a href="" class="header_logo">
                        <img src="{{ $setting?->getFirstMediaUrl('logos') }}" alt="{{ $setting?->translation?->name }}" class="img-fluid w-100">
                    </a>
                    <div class="mobile_menu_icon d-block d-lg-none" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                        <span class="mobile_menu_icon"><i class="far fa-stream menu_icon_bar"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-xl-5 col-lg-5 d-none d-lg-block">
                @php
                $all_category = getParentCategories(true);
                @endphp
                <form action="{{ route('products.index') }}" method="GET" id="headerSearchForm">
                    {{-- <select class="select_2" name="category" onchange="this.form.submit()"> --}}
                    <select class="select_2" name="category">
                        <option value="">{{ __('ms_lang.all_category') }}</option>
                        @foreach ($all_category as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ @$category->translation->name }}
                        </option>
                        @endforeach
                    </select>
                    <div class="input">
                        <input type="text" name="search" placeholder="{{ __('ms_lang.search_product') }}..."
                            value="{{ request('search') }}">
                        <button type="submit"><i class="far fa-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="col-xxl-4 col-xl-5 col-lg-5 d-none d-lg-flex">
                <div class="header_support_user d-flex flex-wrap">
                    <div class="header_support">
                        <span class="icon">
                            <i class="far fa-phone-alt" aria-hidden="true"></i>
                        </span>
                        <h3>
                            {{ __("ms_lang.hoteline") }}
                            <a href="callto:1234567890">
                                <span>{{@$setting->hotline_phone}}</span>
                            </a>
                        </h3>
                    </div>


                    <div class="topbar_right d-flex flex-wrap align-items-center justify-content-end">

                    </div>


                </div>
            </div>
        </div>
    </div>
</header>
