@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ @ms_setting()->translation->name  }}
@endsection


@section('content')




@include('site::pages.user.banner',['title' => 'السلة','main_title'=>'عرض السله'])


<livewire:site::site.components.cart-order :carts="$carts" />





@endsection