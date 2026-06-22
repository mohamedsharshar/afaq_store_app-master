<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartIcon extends Component
{
    public $cartCount = 0;

    protected $listeners = ['cartUpdated' => 'refreshCart'];

    public function mount(): void
    {
        $this->refreshCart();
    }

    public function refreshCart(): void
    {
        $user = Auth::guard('site')->user();
        $this->cartCount = $user 
            ? Cart::where('user_id', $user->id)->get()->count()
            : 0;
    }

    public function render()
    {
        return view('site::livewire.site.components.cart-icon');
    }
}
