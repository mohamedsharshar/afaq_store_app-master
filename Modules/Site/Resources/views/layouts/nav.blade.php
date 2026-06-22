@php
$categories = get_all_categories();
@endphp

<nav class="main_menu_2 main_menu d-none d-lg-block">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex flex-wrap">
                <div class="main_menu_area">
                    <div class="menu_category_area">
                        <a href="" class="menu_logo d-none">
                            <img src="{{ asset('site/assets/images/logo1.png') }}" alt="Zenis" class="img-fluid">
                        </a>




                        <div class="menu_category_bar">
                            <p>
                                <span>
                                    <img src="{{ asset('site/assets/images/bar_icon_white.svg') }}" alt="category icon">
                                </span>
  تصفح المنتجات
                            </p>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <ul class="menu_cat_item">
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->id]) }}">
                                    <span>
                                        <img src="{{ $category->getFirstMediaUrl('categories', 'thumb') }}" alt="{{ $category->name }}">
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



                    </div>


                    <ul class="menu_item">
                              <li><a href="{{route('home')}}">الرئيسية</a></li>
                                <li><a href="{{ route('about-us') }}">{{ __('ms_lang.About Us') }}</a></li>
                                <li><a href="{{route('products.index')}}">{{ __('ms_lang.Products') }}</a></li>
                                <li><a href="{{ route('return_policy') }}">{{ __('ms_lang.return_policy') }}</a></li>
                                {{-- <li><a href="{{ route('sales.index') }}">{{ __('ms_lang.sales') }}</a></li> --}}
                                <li><a href="{{ route('blogs.index') }}">{{ __('ms_lang.blogs') }}</a></li>
                                <li><a href="{{ route('contact_us') }}">{{ __('ms_lang.contact_us') }}</a></li>
                    </ul>
                    <ul class="menu_icon">
                        <!-- <li>
                                <a href="#">
                                    <b>
                                        <img src="assets/images/compare_black.svg" alt="Wishlist" class="img-fluid">
                                    </b>
                                    <span>2</span>
                                </a>
                            </li> -->
                        <li>

                            <livewire:site::site.components.wishlist-icon />

                        </li>
                        <li>

                            <livewire:site::site.components.cart-icon />

                        </li>






                        <li>
                            @auth('site')
                            <a class="user" href="#">
                                <b>
                                    <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="cart" class="img-fluid">
                                </b>
                                <h5>{{ auth('site')->user()->name }}</h5>
                            </a>
                            <ul class="user_dropdown">
                                <li>
                                    <a href="{{ route('profile') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                        حسابي
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user_orders') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        طلباتي
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('user_wishlist')}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                        </svg>
                                        المفضلة
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('logout')}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                        </svg>
                                        تسجيل الخروج
                                    </a>
                                </li>
                            </ul>
                            @endguest


                            @guest('site')
                            <a class="user" href="{{ route('login') }}">
                                <b>
                                    <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="cart" class="img-fluid">
                                </b>
                                <h5> تسجيل الدخول</h5>
                            </a>
                            @endguest


                        </li>





                        <!-- <li>

                            @auth('site')


                            <a class="user" href="#">
                                <b>
                                    <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="cart" class="img-fluid">
                                </b>
                                <h5>{{ auth('site')->user()->name }}</h5>
                            </a>
                            <ul class="user_dropdown">
                                <li>
                                    <a href="{{ route('profile') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                        حسابي
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        طلباتي
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                        </svg>
                                        المفضلة
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('logout')}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                        </svg>
                                        تسجيل الخروج
                                    </a>
                                </li>
                            </ul>

                            @endauth


                            @guest('site')
                            <a class="user" href="{{ route('login') }}">
                                <b>
                                    <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="cart" class="img-fluid">
                                </b>
                                <h5> تسجيل الدخول</h5>
                            </a>
                            @endguest




                        </li> -->


                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
