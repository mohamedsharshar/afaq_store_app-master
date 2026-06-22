<div>
    <div class="row">
        <div class="col-xxl-2 col-lg-4 col-xl-3">
            <div>
                <div class="shop_filter_btn d-lg-none"> Filter </div>
                <div class="shop_filter_area">
                    {{-- <div class="sidebar_status">
                        <h3>{{ __('ms_lang.product_status') }}</h3>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model.live="on_sale" id="on_sale">
                            <label class="form-check-label" for="on_sale">
                                {{ __('ms_lang.on_sale') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model.live="in_stock" id="in_stock">
                            <label class="form-check-label" for="in_stock">
                                {{ __('ms_lang.in_stock') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model.live="medicine" id="medicine">
                            <label class="form-check-label" for="medicine">
                                {{ __('ms_lang.medicines') }}
                            </label>
                        </div>
                    </div> --}}

                    @if ($categories->count() > 0)
                        <div class="sidebar_category">
                            <h3>{{ __('ms_lang.categories') }}</h3>
                            <ul>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="javascript:void(0)" wire:click="$set('category', '{{ $category->id }}')">
                                            {{ $category->translation->name ?? $category->name }}
                                            <span>{{ @$category->total_products_count ?? 0 }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($top_rated_products->count() > 0)
                        <div class="sidebar_related_product">
                            <h3>{{ __('ms_lang.top_rated_products') }}</h3>
                            <ul>
                                @foreach ($top_rated_products as $top_product)
                                    <li>
                                        <a href="{{ route('productDetails', $top_product->id) }}" class="img">
                                            @if ($top_product->hasMedia('product_images'))
                                                <img src="{{ $top_product->getFirstMedia('product_images')->getUrl() }}"
                                                    alt="{{ $top_product->translation->name ?? 'Product' }}"
                                                    class="img-fluid">
                                            @else
                                                <img src="{{ asset('site/assets/images/about_check.png') }}"
                                                    alt="Default Product" class="img-fluid">
                                            @endif
                                        </a>
                                        <div class="text">
                                            <a class="title" href="{{ route('productDetails', $top_product->id) }}">
                                                {{ $top_product->translation->name ?? 'Product' }}
                                            </a>
                                            <p class="price">
                                                ${{ number_format($top_product->selling_price, 2) }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xxl-10 col-lg-8 col-xl-9">
            <div wire:loading class="text-center py-3">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div class="product_page_top">
                <div class="row">
                    {{-- <div class="col-4 col-xl-6 col-md-6">
                        <div class="product_page_top_button">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link {{ $view_mode == 'grid' ? 'active' : '' }}"
                                        wire:click="setViewMode('grid')" type="button">
                                        <i class="fas fa-th"></i>
                                    </button>
                                    <button class="nav-link {{ $view_mode == 'list' ? 'active' : '' }}"
                                        wire:click="setViewMode('list')" type="button">
                                        <i class="fas fa-list-ul"></i>
                                    </button>
                                </div>
                            </nav>
                            <p>{{ __('ms_lang.showing') }} {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
                                {{ __('ms_lang.of') }} {{ $products->total() ?? 0 }} {{ __('ms_lang.results') }}</p>
                        </div>
                    </div> --}}
                    {{-- <div class="col-8 col-xl-6 col-md-6">
                        <ul class="product_page_sorting">
                            <li>
                                <select class="select_js" wire:model.live="sort">
                                    <option value="">{{ __('ms_lang.default_sorting') }}</option>
                                    <option value="price_low">{{ __('ms_lang.price_low_to_high') }}</option>
                                    <option value="price_high">{{ __('ms_lang.price_high_to_low') }}</option>
                                    <option value="name_asc">{{ __('ms_lang.name_a_to_z') }}</option>
                                    <option value="name_desc">{{ __('ms_lang.name_z_to_a') }}</option>
                                    <option value="newest">{{ __('ms_lang.newest_first') }}</option>
                                </select>
                            </li>
                            <li>
                                <select class="select_js show" wire:model.live="per_page">
                                    <option value="12">{{ __('ms_lang.show') }}: 12</option>
                                    <option value="16">{{ __('ms_lang.show') }}: 16</option>
                                    <option value="20">{{ __('ms_lang.show') }}: 20</option>
                                    <option value="24">{{ __('ms_lang.show') }}: 24</option>
                                </select>
                            </li>
                        </ul>
                    </div> --}}
                </div>
            </div>

            @if ($view_mode == 'grid')
                <div class="row">
                    @forelse($products as $product)
                        @php
                            $discount = get_product_discount($product->id);
                            $discountedPrice = get_product_discount_value($product->id);
                            $hasDiscount = $discount > 0;
                        @endphp
                        <div class="col-xxl-3 col-6 col-md-4 col-lg-6 col-xl-4 wow fadeInUp">
                            <div class="product_item_2 product_item">
                                <div class="product_img">
                                    @if ($product->hasMedia('product_images'))
                                        <img src="{{ $product->getFirstMedia('product_images')->getUrl() }}"
                                            alt="{{ $product->translation->name ?? 'Product' }}"
                                            class="img-fluid w-100">
                                    @else
                                        <img src="{{ asset('site/assets/images/17951.jpg') }}" alt="Default Product"
                                            class="img-fluid w-100">
                                    @endif

                                    <ul class="discount_list">
                                        @if ($product->created_at->diffInDays(now()) <= 7)
                                            <li class="new">{{ __('ms_lang.new') }}</li>
                                        @endif
                                        @if ($hasDiscount)
                                            <li class="discount"><b>-</b> {{ $discount }}%</li>
                                        @endif
                                        @if ($product->medicine)
                                            <li class="medicine">{{ __('ms_lang.medicine') }}</li>
                                        @endif
                                    </ul>

                                    <ul class="btn_list">
                                        <li>
                                            <livewire:site::site.components.favorite-button :product-id="$product->id"
                                                :wire:key="'fav-grid-'.$product->id" />
                                        </li>
                                        @if ($product->stock_quantity > 0)
                                            <li>
                                                <livewire:site::site.components.cart-button :product-id="$product->id"
                                                    :wire:key="'cart-grid-'.$product->id" />
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                <div class="product_text">
                                    <a class="title" href="{{ route('productDetails', $product->id) }}">
                                        {{ $product->translation->name ?? 'Product Name' }}
                                    </a>
                                    <p class="price">
                                        @if ($hasDiscount)
                                            جنيه{{ number_format($discountedPrice, 2) }}
                                            <del>${{ number_format($product->selling_price, 2) }}</del>
                                        @else
                                            جنيه{{ number_format($product->selling_price, 2) }}
                                        @endif
                                    </p>

                                    @if (isset($product->rating))
                                        <p class="rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= floor($product->rating))
                                                    <i class="fas fa-star"></i>
                                                @elseif($i == ceil($product->rating) && $product->rating - floor($product->rating) >= 0.5)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                            <span>({{ $product->reviews_count ?? 0 }}
                                                {{ __('ms_lang.reviews') }})</span>
                                        </p>
                                    @endif

                                    @if ($product->brand)
                                        <p class="brand">{{ $product->brand }}</p>
                                    @endif
                                </div>

                                @if ($product->stock_quantity <= 0)
                                    <div class="out_of_stock">
                                        <p>{{ __('ms_lang.out_of_stock') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h4>{{ __('ms_lang.no_products_found') }}</h4>
                                <p>{{ __('ms_lang.try_different_filters') }}</p>
                                {{-- @if (!empty(array_filter([$min_price, $max_price, $category, $search, $brand])) || $in_stock || $on_sale || $medicine)
                        <button type="button" class="btn btn-primary mt-2" wire:click="resetFilters">
                            {{ __('ms_lang.clear_all_filters') }}
                        </button>
                    @endif --}}
                            </div>
                        </div>
                    @endforelse
                </div>
            @else
                <div class="row">
                    @forelse($products as $product)
                        @php
                            $discount = get_product_discount($product->id);
                            $discountedPrice = get_product_discount_value($product->id);
                            $hasDiscount = $discount > 0;
                        @endphp
                        <div class="col-12">
                            <div class="product_list_item product_item_2 product_item">
                                <div class="row align-items-center">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="product_img">
                                            @if ($product->hasMedia('product_images'))
                                                <img src="{{ $product->getFirstMedia('product_images')->getUrl() }}"
                                                    alt="{{ $product->translation->name ?? 'Product' }}"
                                                    class="img-fluid w-100">
                                            @else
                                                <img src="{{ asset('site/assets/images/default.png') }}"
                                                    alt="Default Product" class="img-fluid w-100">
                                            @endif

                                            <ul class="discount_list">
                                                @if ($product->created_at->diffInDays(now()) <= 7)
                                                    <li class="new">{{ __('ms_lang.new') }}</li>
                                                @endif
                                                @if ($hasDiscount)
                                                    <li class="discount"><b>-</b> {{ $discount }}%</li>
                                                @endif
                                            </ul>

                                            <ul class="btn_list">
                                                <li>
                                                    <livewire:site::site.components.favorite-button :product-id="$product->id"
                                                        :wire:key="'fav-list-'.$product->id" />
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-sm-6">
                                        <div class="product_text">
                                            <a class="title" href="{{ route('productDetails', $product->id) }}">
                                                {{ $product->translation->name ?? 'Product Name' }}
                                            </a>
                                            <p class="price">
                                                @if ($hasDiscount)
                                                    جنيه{{ number_format($discountedPrice, 2) }}
                                                    <del>${{ number_format($product->selling_price, 2) }}</del>
                                                @else
                                                    جنيه{{ number_format($product->selling_price, 2) }}
                                                @endif
                                            </p>
                                            <p class="short_description">
                                                {{ Str::limit($product->translation->description ?? '', 150) }}
                                            </p>

                                            @if ($product->stock_quantity > 0)
                                                <livewire:site::site.components.cart-button :product-id="$product->id"
                                                    :wire:key="'cart-list-'.$product->id" />
                                            @else
                                                <p class="text-danger">{{ __('ms_lang.out_of_stock') }}</p>
                                            @endif

                                            <div class="product_meta mt-2">
                                                <small class="text-muted">
                                                    {{ __('ms_lang.sku') }}: {{ $product->sku ?? $product->code }}
                                                    @if ($product->brand)
                                                        | {{ __('ms_lang.brand') }}: {{ $product->brand }}
                                                    @endif
                                                    @if ($product->category && $product->category->translation)
                                                        | {{ __('ms_lang.category') }}:
                                                        {{ $product->category->translation->name }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h4>{{ __('ms_lang.no_products_found') }}</h4>
                                <p>{{ __('ms_lang.try_different_filters') }}</p>
                                {{-- @if (!empty(array_filter([$min_price, $max_price, $category, $search, $brand])) || $in_stock || $on_sale || $medicine)
                        <button type="button" class="btn btn-primary mt-2" wire:click="resetFilters">
                            {{ __('ms_lang.clear_all_filters') }}
                        </button>
                    @endif --}}
                            </div>
                        </div>
                    @endforelse
                </div>
            @endif

            @if ($products->hasPages())
                <div class="row mt-4">
                    <div class="pagination_area">
                        {{ $products->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
