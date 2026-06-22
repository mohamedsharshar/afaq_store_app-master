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

            <div class="col-xl-9 wow fadeInRight">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">الملف الشخصي <a class="common_btn"
                            href="{{ route('user_edit_profile') }}">تعديل</a></h3>
                    <div class="dashboard_profile_info_list">
                        <ul>
                            <li><span>الإسم:</span> {{ @$user->name }} </li>
                            <li><span>الإيميل:</span> {{ @$user->email }}</li>
                            <li><span>التلفون:</span> {{ @$user->phone }}</li>
                            <li><span>البلد:</span> {{ @$address->country ?? '-' }}</li>
                            <li><span>المدينة:</span> {{@$address->city ?? '-'}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection
