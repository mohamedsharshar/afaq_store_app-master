    <section class="brand_2 mt_95">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-sm-9">
                    <div class="section_heading_2 section_heading">
                        <h3>{{ $brandsTitle->name ?? ''}}</h3>
                    </div>
                </div>
                <div class="col-xl-6 col-sm-3">
                    <div class="view_all_btn_area">
                        <a class="view_all_btn" href="#">{{ $brandsTitle->details ?? '' }}</a>
                    </div>
                </div>
            </div>
            <div class="row mt_40">
                <div class="col-12">
                    @if($brands->isNotEmpty())
                        <ul>
                            @foreach($brands as $brand)
                            <li class="wow fadeInUp">
                                <a href="shop.html">
                                    <img src="{{ $brand->img ?? asset('site/assets/images/payment_success_img.png') }}" alt="{{ $brand->name }}" class="img-fluid">
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>