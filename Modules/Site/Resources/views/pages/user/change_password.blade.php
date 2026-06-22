@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name }} | {{ __('ms_lang.profile') }}
@endsection

@section('content')

@include('site::pages.user.banner',['title' => __('ms_lang.change_password')])

<section class="dashboard mb_100">
    <div class="container">
        <div class="row">
            @include('site::pages.user.sidebar')

            <div class="col-lg-9 wow fadeInRight">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">{{ __('ms_lang.change_password') }}</h3>

                    <div class="dashboard_change_password dashboard_profile_info_edit">
                        <form class="info_edit_form" method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            @if (session('status') === 'password-updated')
                                <div class="alert alert-success mb-4">
                                    {{ __('ms_lang.password_updated_successfully') }}
                                </div>
                            @endif

                            @if ($errors->updatePassword->any())
                                <div class="alert alert-danger mb-4">
                                    <ul class="mb-0">
                                        @foreach ($errors->updatePassword->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.current_password') }}</label>
                                        <input type="password" name="current_password" placeholder="{{ __('ms_lang.enter_current_password') }}" required autocomplete="current-password">
                                        @error('current_password', 'updatePassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.new_password') }}</label>
                                        <input type="password" name="password" placeholder="{{ __('ms_lang.enter_new_password') }}" required autocomplete="new-password">
                                        @error('password', 'updatePassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single_input">
                                        <label>{{ __('ms_lang.confirm_password') }}</label>
                                        <input type="password" name="password_confirmation" placeholder="{{ __('ms_lang.confirm_new_password') }}" required autocomplete="new-password">
                                        @error('password_confirmation', 'updatePassword')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="common_btn">{{ __('ms_lang.update_password') }} <i class="fas fa-long-arrow-right"></i></button>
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
