<div>
    @if($designType == 'default')
        <style>
            .add-to-fav img {
                transition: filter 0.3s ease;
            }
            .add-to-fav.active img {
                filter: hue-rotate(300deg) saturate(5);
            }
        </style>
        <a href="javascript:void(0)"
            wire:click.prevent="toggle"
            class="add-to-fav {{ $isFavorite ? 'active' : '' }}"
            style="{{ $isFavorite ? 'background-color: #ffa500; border-radius: 50%;' : '' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            title="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}">
            <img src="{{ asset('site/assets/images/love_icon_white.svg') }}"
                alt="Favorite"
                class="img-fluid">
        </a>
    @elseif ($designType == 'btn')
        <a href="javascript:void(0)"
            wire:click.prevent="toggle"
            title="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}">
            <i class="{{ $isFavorite ? 'fas fa-heart text-danger' : 'fal fa-heart' }}"></i>
            {{ $isFavorite ? __('ms_lang.remove_from_wishlist') : __('ms_lang.add_Wishlist') }}
        </a>
    @endif
</div>
