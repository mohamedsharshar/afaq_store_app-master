@extends('site::layouts.master')

@section('title')
    {{ __('ms_lang.products') }}
@endsection

@section('content')
    <!--=========================
            PAGE BANNER START
        ==========================-->
    <section class="page_banner" style="background: url(assets/images/page_banner_bg.jpg);">
        <div class="page_banner_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="page_banner_text wow fadeInUp">
                            <h1>{{ __('ms_lang.categories') }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.categories') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=========================
            PAGE BANNER START
        ==========================-->


    <!--============================
            CATEGORY PAGE START
        =============================-->
    <section class="category_page category_2 mt_75 mb_95">
        <div class="container">
            <div class="row">
                @if($categories && $categories->count() > 0)
                    @foreach ($categories as $category)
                        <div class="col-xl-2 col-6 col-sm-4 col-md-3 wow fadeInUp">
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category_item">
                                <div class="img">
                                    @if($category->getFirstMediaUrl('categories'))
                                        <img src="{{ $category->getFirstMediaUrl('categories', 'thumb') }}" alt="{{ $category->title }}" class="img-fluid w-100">
                                    @else
                                        <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $category->title }}" class="img-fluid w-100">
                                    @endif
                                </div>
                                <h3>{{ $category->name }}</h3>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>

            @if($categories->hasPages())
                    <div class="row">
                        <div class="pagination_area">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt_50">
                                    @if($categories->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="far fa-arrow-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">
                                                <i class="far fa-arrow-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @for($page = 1; $page <= $categories->lastPage(); $page++)
                                        @if($page == $categories->currentPage())
                                            <li class="page-item" aria-current="page">
                                                <span class="page-link active">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $categories->url($page) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    @if($categories->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">
                                                <i class="far fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="far fa-arrow-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                @endif
        </div>
    </section>
    <!--============================
            CATEGORY PAGE END
        =============================-->
@endsection
