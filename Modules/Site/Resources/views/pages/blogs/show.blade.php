@extends('site::layouts.master')

@section('title')
    {{ __('ms_lang.blogs') }}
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
                            <h1>{{ $blog->title }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fal fa-home-lg"></i> {{ __('Home') }}</a></li>
                                <li><a href="{{ route('blogs.index') }}">{{ __('ms_lang.blogs') }}</a></li>
                                <li><a href="#">{{ __('ms_lang.blog_details') }}</a></li>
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
                BLOG DETAILS START
            =============================-->
    {{-- <section class="blog_details blog_2 mt_75 mb_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-lg-8 wow fadeInUp">
                    <div class="blog_details_left">
                        <div class="blog_details_img">
                            <img src="{{ $blog->getFirstMediaUrl('featured_image') ?: asset('site\assets\images\banner05.jpg') }}" alt="{{ $blog->title }}" class="img-fluid w-100">
                        </div>
                        <ul class="blog_details_top d-flex flex-wrap">
                            <li>
                                <span><img src="{{ asset('site/assets/images/calender.png') }}" alt="icon" class="img-fluid w-100"></span>
                                {{ $blog->published_date->format('d M Y') }}
                            </li>
                            <li>
                                <span><img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="icon"
                                        class="img-fluid w-100"></span>
                                {{ __('ms_lang.by') }} {{ @$blog->added_by->name ?? '-----' }}
                            </li>
                            <li>
                                <span><img src="{{ asset('site/assets/images/massage.png') }}" alt="icon" class="img-fluid w-100"></span>
                                {{ ($blog->comments->count() ?? $blog->comments_count) . __('ms_lang.comments')}}
                            </li>
                        </ul>
                        <h2>{{ $blog->title }}</h2>
                        @if ($blog->excerpt)
                            <div class="blog_excerpt">
                                <p><strong>{{ $blog->excerpt }}</strong></p>
                            </div>
                        @endif
                        <div class="blog_details_review">
                            <p>{!! $blog->content !!}</p>
                        </div>
                        @if ($blog->getMedia('gallery_images')->count() > 0)
                            <div class="row mt_20">
                                @foreach ($blog->getMedia('gallery_images')->take(4) as $image)
                                    <div class="col-sm-6">
                                        <div class="">
                                            <img src="{{ $image->getUrl() }}" alt="{{ $blog->title }}" class="img-fluid w-100">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="blog_shear_area">
                        <div class="row">
                            @if ($blog->tags && $blog->tags->count() > 0)
                                <div class="col-xl-7">
                                    <div class="blog_shear_area_left d-flex flex-wrap">
                                        <h5>{{ __('ms_lang.blog_tags') }}:</h5>
                                        <ul class="blog_details_tag d-flex flex-wrap">
                                            @foreach ($blog->tags as $tag)
                                                <li>{{ $tag->name }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($blog->comments->count() > 0)
                    <div class="blog_details_comment">
                        <h2>{{ ($blog->comments->count() ?? $blog->comments_count) . __('ms_lang.comments')}}</h2>
                            @foreach ($blog->comments as $comment)
                                <div class="blog_comment d-flex flex-wrap">
                                    <div class="blog_comment_img">
                                        <img src="{{ asset('site/assets/images/comment_1.png') }}" alt="img" class="img-fluid w-100">
                                    </div>
                                    <div class="blog_comment_text">
                                        <h4>{{ $comment->name }}</h4>
                                        <span>{{ $comment->created_at->format('F d, Y \a\t g:i a') }}</span>
                                        <p>{{ $comment->comment }}</p>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    @endif

                    <div class="blog_details_comment_input">
                        <form action="{{ route('blogs.comment.store', $blog->id) }}" method="POST">
                            @csrf
                            <h2>{{ __('ms_lang.leave_comment') }}</h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="blog_form_input">
                                        <input type="text" name="name" placeholder="{{ __('ms_lang.name') }} *" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input">
                                        <input type="email" name="email" placeholder="{{ __('ms_lang.email') }} *" value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input">
                                        <input type="text" name="phone" placeholder="{{ __('ms_lang.phone') }}" value="{{ old('phone') }}">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input">
                                        <input type="text" name="subject" placeholder="{{ __('ms_lang.subject') }}" value="{{ old('subject') }}">
                                        @error('subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="blog_form_input">
                                        <textarea rows="6" name="comment" placeholder="{{ __('ms_lang.your_comment_here') }}" required>{{ old('comment') }}</textarea>
                                        @error('comment')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <button type="submit" class="common_btn">{{ __('ms_lang.submit_comment') }} <i class="fas fa-long-arrow-right"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-8 wow fadeInRight">
                    <div id="sticky_sidebar">
                        <div class="blog_details_right">
                            @if ($recentBlogs->count() > 0)
                                <div class="blog_details_right_header sidebar_blog">
                                    <h3>{{ __('ms_lang.recent_blogs') }}</h3>
                                    @foreach ($recentBlogs as $recentBlog)
                                        <div class="popular_blog d-flex flex-wrap">
                                            <div class="popular_blog_img">
                                                @if ($recentBlog->getFirstMediaUrl('featured_image'))
                                                    <img src="{{ $recentBlog->getFirstMediaUrl('featured_image', 'thumb') }}" alt="{{ $recentBlog->title }}" class="img-fluid w-100">
                                                @else
                                                    <img src="{{ asset('assets/images/blog_img_1.png') }}" alt="{{ $recentBlog->title }}" class="img-fluid w-100">
                                                @endif
                                            </div>
                                            <div class="popular_blog_text">
                                                <p>
                                                    <span><img src="{{ asset('assets/images/calender.png') }}" alt="icon" class="img-fluid w-100"></span>
                                                    {{ $recentBlog->published_date->format('F d, Y') }}
                                                </p>
                                                <a class="title" href="{{ route('blogs.show', $recentBlog->id) }}">{{ Str::limit($recentBlog->title, 50) }}</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if ($categories->count() > 0)
                                <div class="blog_details_right_header">
                                    <h3>{{ __('ms_lang.categories') }}</h3>
                                    <ul class="sidebar_blog_category">
                                        @foreach ($categories as $category)
                                            <li>
                                                <a href="{{ route('products.index', ['category' => $category->id]) }}">
                                                    <p>{{ $category->name }}</p>
                                                    <span>({{ $category->blogs->count ?? 0 }})</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if ($popularTags->count() > 0)
                                <div class="blog_details_right_header">
                                    <h3>{{ __('ms_lang.popular_tags') }}</h3>
                                    <ul class="blog_details_tag d-flex flex-wrap">
                                        @foreach ($popularTags as $tag)
                                            <li>{{ $tag->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="blog_details blog_2 mt_75 mb_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-lg-8 wow fadeInUp">
                    <div class="blog_details_left">
                        <div class="blog_details_img"
                            style="position: relative; overflow: hidden; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                            <img src="{{ $blog->getFirstMediaUrl('featured_image') ?: asset('site\assets\images\banner05.jpg') }}"
                                alt="{{ $blog->title }}" class="img-fluid w-100"
                                style="width: 100%; height: 500px; object-fit: cover; transition: transform 0.5s ease; display: block;">
                        </div>

                        <ul class="blog_details_top d-flex flex-wrap"
                            style="list-style: none; padding: 0; margin: 0 0 25px 0; gap: 20px;">
                            <li style="display: flex; align-items: center; gap: 8px; color: #666; font-size: 14px;">
                                <span style="display: inline-flex; align-items: center;">
                                    <img src="{{ asset('site/assets/images/calender.png') }}" alt="icon"
                                        class="img-fluid"
                                        style="width: 16px; height: 16px; object-fit: contain; filter: invert(0.5);">
                                </span>
                                {{ $blog->published_date->format('d M Y') }}
                            </li>
                            <li style="display: flex; align-items: center; gap: 8px; color: #666; font-size: 14px;">
                                <span style="display: inline-flex; align-items: center;">
                                    <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="icon"
                                        class="img-fluid"
                                        style="width: 16px; height: 16px; object-fit: contain; filter: invert(0.5);">
                                </span>
                                {{ __('ms_lang.by') }} {{ @$blog->added_by->name ?? '-----' }}
                            </li>
                            <li style="display: flex; align-items: center; gap: 8px; color: #666; font-size: 14px;">
                                <span style="display: inline-flex; align-items: center;">
                                    <img src="{{ asset('site/assets/images/massage.png') }}" alt="icon"
                                        class="img-fluid"
                                        style="width: 16px; height: 16px; object-fit: contain; filter: invert(0.5);">
                                </span>
                                {{ ($blog->comments->count() ?? $blog->comments_count) . __('ms_lang.comments') }}
                            </li>
                        </ul>

                        <h2
                            style="color: #2d3748; font-size: 2.5rem; line-height: 1.3; margin-bottom: 20px; font-weight: 700;">
                            {{ $blog->title }}</h2>

                        @if ($blog->excerpt)
                            <div class="blog_excerpt"
                                style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 25px; border-left: 5px solid #3b82f6; margin-bottom: 30px; border-radius: 0 12px 12px 0;">
                                <p
                                    style="margin: 0; color: #4b5563; font-size: 1.2rem; line-height: 1.6; font-weight: 500;">
                                    {{ $blog->excerpt }}</p>
                            </div>
                        @endif

                        <div class="blog_details_review" style="line-height: 1.8; color: #4a5568; font-size: 1.1rem;">
                            <p>{!! $blog->content !!}</p>
                        </div>

                        @if ($blog->getMedia('gallery_images')->count() > 0)
                            <div class="row mt_20" style="margin-top: 40px; gap: 20px 0;">
                                @foreach ($blog->getMedia('gallery_images')->take(4) as $image)
                                    <div class="col-sm-6" style="padding: 0 15px; margin-bottom: 20px;">
                                        <div class="gallery-item"
                                            style="position: relative; overflow: hidden; border-radius: 12px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s ease;">
                                            <img src="{{ $image->getUrl() }}" alt="{{ $blog->title }}"
                                                class="img-fluid w-100"
                                                style="width: 100%; height: 280px; object-fit: cover; transition: transform 0.3s ease; display: block;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="blog_shear_area"
                        style="margin: 40px 0; padding: 30px 0; border-top: 2px solid #e2e8f0; border-bottom: 2px solid #e2e8f0;">
                        <div class="row">
                            @if ($blog->tags && $blog->tags->count() > 0)
                                <div class="col-xl-12">
                                    <div class="blog_shear_area_left d-flex flex-wrap align-items-center"
                                        style="gap: 15px;">
                                        <h5 style="margin: 0; color: #2d3748; font-size: 1.2rem; font-weight: 600;">
                                            {{ __('ms_lang.blog_tags') }}:</h5>
                                        <ul class="blog_details_tag d-flex flex-wrap"
                                            style="list-style: none; padding: 0; margin: 0; gap: 10px;">
                                            @foreach ($blog->tags as $tag)
                                                <li
                                                    style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); padding: 8px 16px; border-radius: 25px; font-size: 0.9rem; color: white; transition: all 0.3s ease; font-weight: 500;">
                                                    {{ $tag->name }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($blog->comments->count() > 0)
                        <div class="blog_details_comment" style="margin-top: 50px;">
                            <h2
                                style="color: #2d3748; font-size: 2rem; margin-bottom: 30px; border-bottom: 3px solid #3b82f6; padding-bottom: 15px; font-weight: 700;">
                                {{ ($blog->comments->count() ?? $blog->comments_count) . __('ms_lang.comments') }}</h2>
                            @foreach ($blog->comments as $comment)
                                <div class="blog_comment d-flex flex-wrap"
                                    style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 25px; border-left: 5px solid #3b82f6; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
                                    <div class="blog_comment_img" style="margin-right: 20px; flex-shrink: 0;">
                                        <img src="{{ asset('site/assets/images/comment_1.png') }}" alt="img"
                                            class="img-fluid"
                                            style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%; border: 3px solid #e2e8f0; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                    </div>
                                    <div class="blog_comment_text" style="flex: 1;">
                                        <h4 style="margin: 0 0 8px 0; color: #2d3748; font-size: 1.3rem; font-weight: 600;">
                                            {{ $comment->name }}</h4>
                                        <span
                                            style="color: #718096; font-size: 0.9rem; display: block; margin-bottom: 15px; font-weight: 500;">{{ $comment->created_at->format('F d, Y \a\t g:i a') }}</span>
                                        <p style="margin: 0; color: #4a5568; line-height: 1.7; font-size: 1rem;">
                                            {{ $comment->comment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="blog_details_comment_input"
                        style="margin-top: 50px; background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%); padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <form action="{{ route('blogs.comment.store', $blog->id) }}" method="POST">
                            @csrf
                            <h2 style="color: #2d3748; font-size: 1.8rem; margin-bottom: 30px; font-weight: 700;">
                                {{ __('ms_lang.leave_comment') }}</h2>
                            <div class="row" style="gap: 20px 0;">
                                <div class="col-md-6">
                                    <div class="blog_form_input" style="margin-bottom: 20px;">
                                        <input type="text" name="name" placeholder="{{ __('ms_lang.name') }} *"
                                            value="{{ old('name') }}" required
                                            style="width: 100%; padding: 15px 20px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; background: white;">
                                        @error('name')
                                            <span class="text-danger"
                                                style="color: #e53e3e; font-size: 0.875rem; margin-top: 8px; display: block; font-weight: 500;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input" style="margin-bottom: 20px;">
                                        <input type="email" name="email" placeholder="{{ __('ms_lang.email') }} *"
                                            value="{{ old('email') }}" required
                                            style="width: 100%; padding: 15px 20px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; background: white;">
                                        @error('email')
                                            <span class="text-danger"
                                                style="color: #e53e3e; font-size: 0.875rem; margin-top: 8px; display: block; font-weight: 500;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input" style="margin-bottom: 20px;">
                                        <input type="text" name="phone" placeholder="{{ __('ms_lang.phone') }}"
                                            value="{{ old('phone') }}"
                                            style="width: 100%; padding: 15px 20px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; background: white;">
                                        @error('phone')
                                            <span class="text-danger"
                                                style="color: #e53e3e; font-size: 0.875rem; margin-top: 8px; display: block; font-weight: 500;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog_form_input" style="margin-bottom: 20px;">
                                        <input type="text" name="subject" placeholder="{{ __('ms_lang.subject') }}"
                                            value="{{ old('subject') }}"
                                            style="width: 100%; padding: 15px 20px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; background: white;">
                                        @error('subject')
                                            <span class="text-danger"
                                                style="color: #e53e3e; font-size: 0.875rem; margin-top: 8px; display: block; font-weight: 500;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="blog_form_input" style="margin-bottom: 25px;">
                                        <textarea rows="6" name="comment" placeholder="{{ __('ms_lang.your_comment_here') }}" required
                                            style="width: 100%; padding: 20px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; resize: vertical; min-height: 150px; transition: all 0.3s ease; background: white;">{{ old('comment') }}</textarea>
                                        @error('comment')
                                            <span class="text-danger"
                                                style="color: #e53e3e; font-size: 0.875rem; margin-top: 8px; display: block; font-weight: 500;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <button type="submit" class="common_btn"
                                        style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; padding: 15px 40px; border: none; border-radius: 10px; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; font-weight: 600; box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);">
                                        {{ __('ms_lang.submit_comment') }} <i class="fas fa-long-arrow-right"
                                            style="margin-left: 10px;"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-8 wow fadeInRight">
                    <div id="sticky_sidebar">
                        <div class="blog_details_right">
                            @if ($recentBlogs->count() > 0)
                                <div class="blog_details_right_header sidebar_blog"
                                    style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); margin-bottom: 30px;">
                                    <h3
                                        style="color: #2d3748; font-size: 1.4rem; margin-bottom: 20px; border-bottom: 3px solid #3b82f6; padding-bottom: 12px; font-weight: 700;">
                                        {{ __('ms_lang.recent_blogs') }}</h3>
                                    @foreach ($recentBlogs as $recentBlog)
                                        <div class="popular_blog d-flex flex-wrap"
                                            style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; gap: 15px;">
                                            <div class="popular_blog_img" style="flex-shrink: 0;">
                                                @if ($recentBlog->getFirstMediaUrl('featured_image'))
                                                    <img src="{{ $recentBlog->getFirstMediaUrl('featured_image', 'thumb') }}"
                                                        alt="{{ $recentBlog->title }}" class="img-fluid"
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                                @else
                                                    <img src="{{ asset('assets/images/blog_img_1.png') }}"
                                                        alt="{{ $recentBlog->title }}" class="img-fluid"
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                                @endif
                                            </div>
                                            <div class="popular_blog_text" style="flex: 1;">
                                                <p
                                                    style="margin: 0 0 8px 0; color: #718096; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                                                    <span>
                                                        <img src="{{ asset('assets/images/calender.png') }}"
                                                            alt="icon" class="img-fluid"
                                                            style="width: 14px; height: 14px; object-fit: contain; filter: invert(0.5);">
                                                    </span>
                                                    {{ $recentBlog->published_date->format('F d, Y') }}
                                                </p>
                                                <a class="title" href="{{ route('blogs.show', $recentBlog->id) }}"
                                                    style="color: #2d3748; font-weight: 600; text-decoration: none; line-height: 1.4; display: block; transition: color 0.3s ease; font-size: 0.95rem;">
                                                    {{ Str::limit($recentBlog->title, 50) }}
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($categories->count() > 0)
                                <div class="blog_details_right_header"
                                    style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); margin-bottom: 30px;">
                                    <h3
                                        style="color: #2d3748; font-size: 1.4rem; margin-bottom: 20px; border-bottom: 3px solid #3b82f6; padding-bottom: 12px; font-weight: 700;">
                                        {{ __('ms_lang.categories') }}</h3>
                                    <ul class="sidebar_blog_category" style="list-style: none; padding: 0; margin: 0;">
                                        @foreach ($categories as $category)
                                            <li
                                                style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                                                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                                    style="display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #4a5568; transition: all 0.3s ease; padding: 8px 0;">
                                                    <p style="margin: 0; font-weight: 500;">{{ $category->name }}</p>
                                                    <span
                                                        style="background: #3b82f6; color: white; padding: 4px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600;">({{ $category->blogs->count ?? 0 }})</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($popularTags->count() > 0)
                                <div class="blog_details_right_header"
                                    style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); margin-bottom: 30px;">
                                    <h3
                                        style="color: #2d3748; font-size: 1.4rem; margin-bottom: 15px; border-bottom: 3px solid #3b82f6; padding-bottom: 12px; font-weight: 700;">
                                        {{ __('ms_lang.popular_tags') }}</h3>
                                    <ul class="blog_details_tag d-flex flex-wrap"
                                        style="list-style: none; padding: 0; margin: 0; gap: 8px;">
                                        @foreach ($popularTags as $tag)
                                            <li
                                                style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; color: white; transition: all 0.3s ease; font-weight: 500;">
                                                {{ $tag->name }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
                BLOG DETAILS START
            =============================-->
@endsection
