<div class="mobile_menu_area">
        <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"><i
                    class="fal fa-times"></i></button>
            <div class="offcanvas-body">

                <!-- <ul class="mobile_currency">
                    <li>
                        <select class="select_js language">
                            <option>English</option>
                            <option>Arabic</option>
                        </select>
                    </li>
                </ul> -->

                <ul class="mobile_menu_header d-flex flex-wrap">
                    <li>
                        <a href="#">
                            <b> <img src="{{ asset('site/assets/images/compare_black.svg') }}" alt="Wishlist" class="img-fluid"> </b>
                            <span>2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <b> <img src="{{ asset('site/assets/images/love_black.svg') }}" alt="Wishlist" class="img-fluid"></b>
                            <span>4</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <b><img src="{{ asset('site/assets/images/cart_black.svg') }}" alt="cart" class="img-fluid"></b>
                            <span>5</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <b><img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="cart" class="img-fluid"></b>
                        </a>
                    </li>
                </ul>

                <form class="mobile_menu_search">
                    <input type="text" placeholder="ابحث عن منتج ...">
                    <button type="submit"><i class="far fa-search"></i></button>
                </form>

                <div class="mobile_menu_item_area">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">الاقسام</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                                aria-selected="false">القائمة</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab" tabindex="0">
                            <ul class="main_mobile_menu">



                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('site/assets/images/cosmetics.png') }}" alt="category">
                                        </span>
                                        مستلزمات التجميل
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="#">مستلزمات التجميل</a></li>
                                        <li><a href="#">مستلزمات التجميل</a></li>
                                        <li><a href="#">مستلزمات التجميل</a></li>
                                        <li><a href="#">مستلزمات التجميل</a></li>
                                    </ul>
                                </li>

                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('site/assets/images/medical.png') }}" alt="category">
                                        </span>
                                        المستلزمات الطبية
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="#"> المستلزمات الطبية </a> </li>
                                        <li><a href="#"> المستلزمات الطبية </a> </li>
                                        <li><a href="#"> المستلزمات الطبية </a> </li>
                                        <li><a href="#"> المستلزمات الطبية </a> </li>
                                    </ul>
                                </li>


                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('site/assets/images/skin.png') }}" alt="category">
                                        </span>
                                        منتجات العناية بالبشرة
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="#"> منتجات العناية بالبشرة </a> </li>
                                        <li><a href="#"> منتجات العناية بالبشرة </a> </li>
                                        <li><a href="#"> منتجات العناية بالبشرة </a> </li>
                                        <li><a href="#"> منتجات العناية بالبشرة </a> </li>
                                    </ul>
                                </li>


                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('site/assets/images/paper.png') }}" alt="category">
                                        </span>
                                        الورقيات
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="#"> الورقيات </a> </li>
                                        <li><a href="#"> الورقيات </a> </li>
                                        <li><a href="#"> الورقيات </a> </li>
                                        <li><a href="#"> الورقيات </a> </li>
                                    </ul>
                                </li>

                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('site/assets/images/clean.png') }}" alt="category">
                                        </span>
                                        المنظفات
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="#"> المنظفات </a> </li>
                                        <li><a href="#"> المنظفات </a> </li>
                                        <li><a href="#"> المنظفات </a> </li>
                                        <li><a href="#"> المنظفات </a> </li>
                                    </ul>
                                </li>


                            </ul>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                            aria-labelledby="pills-profile-tab" tabindex="0">
                            <ul class="main_mobile_menu">
                                <li><a href="">الرئيسية</a></li>
                                <li><a href="">من نحن</a></li>
                                <li><a href="">المنتجات</a></li>
                                <li><a href="">سياسة الاسترجاع </a></li>

                                <li><a href="">العروض</a></li>

                                <li><a href="">المدونة</a></li>
                                <li><a href="">اتصل بنا</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>