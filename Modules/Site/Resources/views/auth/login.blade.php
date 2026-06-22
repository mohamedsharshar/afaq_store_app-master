@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ __('ms_lang.login')  }}
@endsection


@section('content')
    <section class="sign_in mt_100 mb_100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-3 col-lg-4 col-xl-4 d-none d-lg-block wow fadeInLeft">
                    <div class="sign_in_img">
                        <img src="{{ asset('site/assets/images/sign_in_img.jpg') }}" alt="Sign In" class="img-fluid w-100">
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-7 col-xl-6 col-md-10 wow fadeInRight">
                    <div class="sign_in_form">
                        <h3>سجل دخول للإستمرار 👋</h3>
                        <form method="POST" action="{{ route('save_login') }}" class="sign_form">
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="single_input">
                                        <label>الايميل</label>
                                        <input type="email" name="email" id="email" placeholder="example@Zenis.com">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="single_input">
                                        <label>الباسورد</label>
                                        <input type="password" name="password" id="password" placeholder="********">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="forgot">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" name="remember"
                                                id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                تذكرني
                                            </label>
                                        </div>
                                       
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <button type="submit" class="common_btn">سجل دخول <i
                                            class="fas fa-long-arrow-right"></i></button>
                                </div>
                            </div>
                        </form>

                        <p class="dont_account">  ليس لديك حساب؟<a href="{{ route('register') }}"> إنشاء حساب</a></p>
                      
                    </div>
                </div>
            </div>
        </div>
    </section>
  


@endsection