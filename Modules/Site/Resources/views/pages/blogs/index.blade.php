@extends('site::layouts.master')

@section('title')
    {{ __('ms_lang.blogs') }}
@endsection

@section('content')
    <!--=========================
            PAGE BANNER START
        ==========================-->
        <section class="page_banner" style="background: url({{ asset('site/assets/images/page_banner_bg.jpg') }});">
            <div class="page_banner_overlay">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="page_banner_text wow fadeInUp">
                                <h1>{{ __('ms_lang.blogs') }}</h1>
                                <ul>
                                    <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('ms_lang.home') }}</a></li>
                                    <li><a href="#">{{ __('ms_lang.blogs') }}</a></li>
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
                BLOG CLASSIC START
            =============================-->
        <section class="blog_classic blog_2 mt_75 mb_100">
            <div class="container">
                <div class="row">
                    @forelse($blogs as $blog)
                        <div class="col-lg-4 col-xxl-3 col-md-6 wow fadeInUp">
                            <div class="blog_item">
                                <a href="{{ route('blogs.show', $blog->id) }}" class="blog_img">
                                    {{-- <img src="{{ asset('site/assets/images/blog_img_7.png') }}" alt="blog" class="img-fluid w-100"> --}}
                                    <img src="{{ $blog->getFirstMediaUrl('featured_image') ?: asset('site/assets/images/banner05.jpg') }}" alt="{{ $blog->title }}" class="img-fluid w-100">
                                </a>
                                <div class="blog_text">
                                    <ul class="top">
                                        <li>
                                            <span>
                                                {{-- <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="user" class="img-fluid w-100"> --}}
                                                <img src="{{ $blog->getFirstMediaUrl('featured_image') ?: asset('site/assets/images/banner05.jpg') }}" alt="{{ $blog->title }}" class="img-fluid w-100">
                                            </span>
                                            {{ $blog->added_by->name ?? __('ms_lang.anonymous') }}
                                        </li>
                                        <li>
                                            <span>
                                                <img src="{{ asset('site/assets/images/calender.png') }}" alt="Message" class="img-fluid w-100">
                                            </span>
                                            {{ $blog->published_date->format('d M Y') }}
                                        </li>
                                    </ul>
                                    <a class="title" href="{{ route('blogs.show', $blog->id) }}">
                                        {{ Str::limit($blog->title, 50) }}
                                    </a>
                                    <ul class="bottom">
                                        <li><a href="{{ route('blogs.show', $blog->id) }}">{{ __('ms_lang.read_more') }} ...<i class="fas fa-long-arrow-right"></i></a>
                                        <li><span><i class="far fa-comment-dots"></i> {{ ($blog->comments->count() ?? $blog->comments_count) }} {{ __('ms_lang.comments') }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h4>{{ __('ms_lang.no_blogs_found') }}</h4>
                                <p>{{ __('ms_lang.try_searching_again') }}</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($blogs->hasPages())
                    <div class="row">
                        <div class="pagination_area">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt_50">
                                    @if($blogs->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="far fa-arrow-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $blogs->previousPageUrl() }}" rel="prev">
                                                <i class="far fa-arrow-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @for($page = 1; $page <= $blogs->lastPage(); $page++)
                                        @if($page == $blogs->currentPage())
                                            <li class="page-item" aria-current="page">
                                                <span class="page-link active">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $blogs->url($page) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    @if($blogs->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $blogs->nextPageUrl() }}" rel="next">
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
                BLOG CLASSIC END
            =============================-->
@endsection
