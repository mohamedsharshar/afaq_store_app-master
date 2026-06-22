@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ __('ms_lang.profile')  }}
@endsection


@section('content')


@include('site::pages.user.banner',['title' => 'حسابي'])

<section class="dashboard mb_100">
    <div class="container">
        <div class="row">

            @include('site::pages.user.sidebar')
            <div class="col-lg-9 wow fadeInRight">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">اضافة عنوان جديد <a class="common_btn cancel_edit"
                            href="dashboard_address.html">الغاء</a></h3>

                    <div class="address_add_area dashboard_profile_info_edit ">
                        <form action="{{ route('user_save_address') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>الاسم</label>
                                        <input type="text" placeholder="الاسم " name="name" value="{{ old('name') }}" id="name">
                                        @error('name')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>الايميل</label>
                                        <input type="email" placeholder="الايميل" name="email" value="{{ old('email') }}" id="email">
                                        @error('email')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>الهاتف</label>
                                        <input type="text" placeholder="الهاتف" name="phone" value="{{ old('phone') }}" id="phone">
                                        @error('phone')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>البلد</label>
                                        <input type="text" placeholder="البلد" name="country" value="{{ old('country') }}" id="country">
                                        @error('country')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>المدينة</label>
                                        <input type="text" placeholder="المدينة" name="city" value="{{ old('city') }}" id="city">
                                        @error('city')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>الحي</label>
                                        <input type="text" placeholder="الحي" name="state" value="{{ old('state') }}" id="state">
                                        @error('state')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="single_input">
                                        <label>العنوان</label>
                                        <textarea rows="6" placeholder="441, 4th street, Washington DC, USA" name="address" value="" id="address">{{ old('address') }}</textarea>
                                     @error('address')
                                        <span class="text-danger"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="common_btn">حفظ <i
                                            class="fas fa-long-arrow-right"></i></button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection