@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name }} | {{ __('ms_lang.profile') }}
@endsection

@section('content')

@include('site::pages.user.banner',['title' => __('ms_lang.edit_profile')])

<section class="dashboard mb_100">
    <div class="container">
        <div class="row">
            @include('site::pages.user.sidebar')

            <div class="col-lg-9 wow fadeInRight">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">{{ __('ms_lang.edit_information') }}
                        <a class="common_btn cancel_edit" href="{{ route('profile') }}">{{ __('ms_lang.cancel') }}</a>
                    </h3>
                    <div class="dashboard_profile_info_edit">
                        <form class="info_edit_form" method="POST" action="{{ route('user_update_profile') }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.name') }}</label>
                                        <input type="text" name="name" placeholder="{{ __('ms_lang.enter_your_name') }}" value="{{ old('name', $user->name) }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.email') }}</label>
                                        <input type="email" name="email" placeholder="example@domain.com" value="{{ old('email', $user->email) }}">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.phone') }}</label>
                                        <input type="text" name="phone" placeholder="+966500000000" value="{{ old('phone', $user->phone) }}">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="common_btn">{{ __('ms_lang.update_profile') }} <i class="fas fa-long-arrow-right"></i></button>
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
