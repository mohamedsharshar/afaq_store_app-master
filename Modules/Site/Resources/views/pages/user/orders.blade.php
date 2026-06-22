@extends('site::layouts.master')

@section('title')
    {{ @ms_setting()->translation->name }} | {{ __('ms_lang.profile') }}
@endsection

@section('content')
    @include('site::pages.user.banner', ['title' => 'الطلبات'])

    <section class="dashboard mb_100">
        <div class="container">
            <div class="row">
                @include('site::pages.user.sidebar')

                <div class="col-lg-9 wow fadeInRight">
                    <div class="dashboard_content mt_100">
                        <h3 class="dashboard_title">الطلبات</h3>
                        <div class="dashboard_order_table">
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th> رقم الطلب</th>
                                            <th>التاريخ</th>
                                            <th>الحالة</th>
                                            <th>القيمة</th>
                                            <th>الاجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($orders->count() > 0)
                                            @foreach ($orders as $order)
                                                <tr>
                                                    <td>#{{ $order->id }}</td>
                                                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                                    <td>
                                                        <span
                                                            class="
                                                    @if ($order->status == 'packed') complete
                                                    @elseif($order->status == 'pending') pending
                                                    @elseif($order->status == 'canceled') cancelled @endif">
                                                            {{ $order->status }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $order->total_price }} {{ config('ms.currency', 'ريال') }}</td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="{{ route('order_invoice', $order->id) }}"
                                                                class="btn-view" style="color: white;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="size-6">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                                </svg>
                                                                عرض
                                                            </a>

                                                            @if ($order->status == 'pending')
                                                                <form action="{{ route('order_cancel', $order->id) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('POST')
                                                                    <button type="submit" class="btn-cancel"
                                                                        onclick="return confirm('هل أنت متأكد من إلغاء الطلب؟')">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            fill="none" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            class="size-6">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                        إلغاء
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            {{-- <a class="review_order" href="dashboard_order_review.html">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                                        </svg>
                                                        تقييم
                                                    </a> --}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">لا توجد طلبات</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .btn-view,
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-view {
            background: #ffa500;
            color: white;
            border: 1px solid #ffa500;
        }

        .btn-view:hover {
            background: #ffa500;
            border-color: #ffa500;
            color: white;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
            border: 1px solid #dc3545;
        }

        .btn-cancel:hover {
            background: #c82333;
            border-color: #c82333;
            color: white;
            transform: translateY(-1px);
        }

        .size-6 {
            width: 18px;
            height: 18px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .action-buttons form {
            display: inline;
        }
    </style>
@endsection
