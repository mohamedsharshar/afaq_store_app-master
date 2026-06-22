<div class="d-flex flex-wrap align-items-center">
    <div class="details_qty_input">
        <button type="button" class="minus" wire:click="decrement">
            <i class="fal fa-minus"></i>
        </button>
        <input type="text" wire:model="quantity" placeholder="1" readonly>
        <button type="button" class="plus" wire:click="increment">
            <i class="fal fa-plus"></i>
        </button>
    </div>
    <div class="details_btn_area">
        <a class="common_btn buy_now" href="javascript:void(0)" wire:click.prevent="buyNow">
            {{ __('ms_lang.Buy Now') }} <i class="fas fa-long-arrow-right"></i>
        </a>
        <a class="common_btn" href="javascript:void(0)" wire:click.prevent="addToCart">
            {{ __('ms_lang.Add to cart') }} <i class="fas fa-long-arrow-right"></i>
        </a>
    </div>
</div>
