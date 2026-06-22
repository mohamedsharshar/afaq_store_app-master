@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ __('ms_lang.login')  }}
@endsection


@section('content')
<section class="sign_up mt_100 mb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-3 col-lg-4 col-xl-4 d-none d-lg-block wow fadeInLeft">
                <div class="sign_in_img">
                    <img src="{{ asset('site/assets/images/sign_in_img_2.jpg') }}" alt="Sign In" class="img-fluid w-100">
                </div>
            </div>
            <div class="col-xxl-5 col-lg-8 col-xl-6 col-md-10 wow fadeInRight">
                <div class="sign_in_form">
                    <h3>سجل دخول للإستمرار 👋</h3>
                    <form method="POST" action="{{ route('save_register') }}">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="single_input">
                                    <label>الاسم </label>
                                    <input type="text" name="name" id="name"
                                        value="{{ old('name') }}"
                                        placeholder="الاسم">

                                </div>
                                @error('name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-12">
                                <div class="single_input">
                                    <label>الايميل</label>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email') }}"
                                        placeholder="example@Zenis.com">

                                </div>
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-12">
                                <div class="single_input">
                                    <label>الجوال</label>
                                    <input type="text" name="phone" id="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="+95745841369465895">

                                </div>
                                @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-6">
                                <div class="single_input">
                                    <label>الباسورد</label>
                                    <input type="password" name="password" id="password" placeholder="********">

                                </div>
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-6">
                                <div class="single_input">
                                    <label>تاكيد الباسورد </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="********">
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <button type="submit" class="common_btn">إنشاء حساب
                                    <i class="fas fa-long-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>


                    <p class="dont_account"> هل لديك حساب? <a href="{{ route('login') }}">سجل دخول </a></p>

                </div>
            </div>
        </div>
    </div>
</section>



@endsection