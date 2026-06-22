<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MiniCart extends Component
{

    public $carts;
    protected $listeners = ['cartUpdated' => 'refreshCart'];
    public function mount()
    {
        $this->carts = Cart::where('user_id', Auth::guard('site')->id())->get();
    }


    public function refreshCart()
    {
        $this->loadCarts();
    }

    private function loadCarts()
    {
        $this->carts = Cart::where('user_id', Auth::guard('site')->id())->get();
    }

    public function removeFromCart($cartId)
    {
        $cart = Cart::where('user_id', Auth::guard('site')->id())
                    ->where('id', $cartId)
                    ->first();

        if ($cart) {
            $cart->delete();

            $this->loadCarts();

            $this->dispatch('cartUpdated');

            toastr()->success('تم حذف المنتج من السلة بنجاح.');
        }
    }

    public function render()
    {

        return view('site::livewire.site.components.mini-cart');
    }
}
