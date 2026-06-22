@extends('site::layouts.master')

@section('title')
{{ @ms_setting()->translation->name  }} | {{ __('ms_lang.profile')  }}
@endsection


@section('content')












@include('site::pages.user.banner',['title' => 'الفاتورة'])
<!--=========================
        PAGE BANNER START
    ==========================-->


<!--============================
        DSHBOARD START
    =============================-->
<section class="dashboard mb_100">
    <div class="container">
        <div class="row">
            @include('site::pages.user.sidebar')

            <div class="col-lg-9 wow fadeInRight">
                <div class="dashboard_content mt_100">
                    <h3 class="dashboard_title">الفاتورة <a class="back_btn common_btn"
                            href="{{route('user_orders')}}">رجوع </a></h3>
                    <div class="dashboard_order_invoice_area">
                        <div class="dashboard_order_invoice">
                            <div class="dashboard_invoice_logo_area">
                                <div class="invoice_logo">
                                    <img src="{{ asset('site/assets/images/logo.png') }}" alt="logo" class="img-fluid w-100">
                                </div>
                                <div class="text">
                                    <h2>الفاتورة</h2>
                                    <p>رقم الفاتورة: {{$order->order_num}}</p>
                                    <p>التاريخ: {{date('Y-m-d', strtotime($order->created_at))}}</p>
                                </div>
                            </div>
                            <div class="dashboard_invoice_header">
                                <div class="text">
                                    <h2>فاتورة</h2>
                                    <p>{{@$order->user->address}}</p>
                                    <p>{{@$order->user->phone}}</p>
                                    <p>{{@$order->user->email}}</p>
                                </div>
                                <div class="text">
                                    <h2>بيانات المستخدم </h2>
                                    <ul>
                                        <li><span>الاسم :</span>{{@$order->user->name}}</li>
                                        <li><span>الايميل:</span> {{@$order->user->email}}</li>
                                        <li><span>التلفون:</span> {{@$order->user->phone}}</li>
                                        <li><span>العنوان:</span>{{@$order->user->address}}</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="invoice_table">
                                <div class="table-responsive">
                                    <table class="table">

                                        <thead>
                                            <tr>
                                                <th>المنتج</th>
                                                <th>السعر</th>
                                                <th>الكمية</th>
                                                <th>الاجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($order->orderDetails as $orderDetail)
                                            <tr>
                                                <td>{{@$orderDetail->product->translation->name}}</td>
                                                <td>{{@$orderDetail->product->selling_price}}</td>
                                                <td>{{@$orderDetail->amount}}</td>
                                                <td>{{@$orderDetail->total_price}}</td>
                                            </tr>


                                            @endforeach

                                        <tfoot>
                                            <tr>
                                                <td colspan="3"><b>المجموع </b></td>
                                                <td><b>{{ number_format($order->orderDetails->sum('total_price'), 2) }} جنيه</b></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">تكلفة التوصيل </td>
                                                <td>{{ number_format($order->delivery_charge ?? 0, 2) }} جنيه</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3"><b>الاجمالي</b></td>
                                                <td><b>{{ number_format($order->orderDetails->sum('total_price') + ($order->delivery_charge ?? 0), 2) }} جنيه </b></td>
                                            </tr>
                                        </tfoot>



                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="dashboard_invoice_footer">
                                <h4>الملاحظات</h4>
                                <p>{{@$order->note}}</p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection