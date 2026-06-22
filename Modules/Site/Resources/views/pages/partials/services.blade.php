<section class="features mt_75">
        <div class="container">
            <div class="row">
                @foreach($services as $service)
                    <div class="col-xl-3 col-md-6 wow fadeInUp">
                        <div class="features_item {{ $service->extra_field }}">
                            <div class="icon">
                                @if($service->getFirstMediaUrl('static_pages'))
                                    <img src="{{ $service->getFirstMediaUrl('static_pages', 'thumb') }}" alt="{{ $service->translate()->name }}">
                                @else
                                    <img src="{{ asset('site/assets/images/about_check.png') }}" alt="{{ $service->translate()->name }}">
                                @endif
                            </div>
                            <div class="text">
                                <h3>{{ $service->name }}</h3>
                                <p>{{ $service->details }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
