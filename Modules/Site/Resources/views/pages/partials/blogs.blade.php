
@if($blogs->count() > 0)
    <section class="blog_2 pt_95 mb_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-sm-9">
                    <div class="section_heading_2 section_heading">
                        <h3>{{ __('ms_lang.news_and_articals') }}</h3>
                    </div>
                </div>
                <div class="col-xl-6 col-sm-3">
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="{{ route('blogs.index') }}">{{ __('ms_lang.view_all') }}</a>
                    </div>
                </div>
            </div>
            <div class="row mt_15">
                @foreach($blogs as $blog)
                    <div class="col-lg-4 col-xxl-3 col-md-6 wow fadeInUp">
                        <div class="blog_item">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="blog_img">
                                <img src="{{ $blog->getFirstMediaUrl('featured_image') ?: asset('site\assets\images\banner05.jpg') }}" alt="{{ $blog->title }}" class="img-fluid w-100">
                            </a>
                            <div class="blog_text">
                                <ul class="top">
                                    <li>
                                        <span>
                                            <img src="{{ asset('site/assets/images/user_icon_black.svg') }}" alt="user" class="img-fluid w-100">
                                        </span>
                                        {{ @$blog->author_name }}
                                    </li>
                                    <li>
                                        <span>
                                            <img src="{{ asset('site/assets/images/calender.png') }}" alt="Date" class="img-fluid w-100">
                                        </span>
                                        {{ $blog->published_date->format('d M Y') }}
                                    </li>
                                </ul>
                                <a class="title" href="{{ route('blogs.show', $blog->id) }}">
                                    {{ Str::limit($blog->title, 50) }}
                                </a>
                                <ul class="bottom">
                                    <li>
                                        <a href="{{ route('blogs.show', $blog->id) }}">
                                            {{ __('ms_lang.read_more') }} <i class="fas fa-long-arrow-right"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <span><i class="far fa-comment-dots"></i> {{ $blog->comments_count }} {{ __('ms_lang.comments') }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
