<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartButton extends Component
{
    public int $productId;

    public function mount(int $productId): void
    {
        $this->productId = $productId;
    }

    public function addToCart(): void
    {
        $user = Auth::guard('site')->user();

        if (!$user) {
            $this->dispatch('cart-auth-required');
            toastr()->error('يرجى تسجيل الدخول أولاً !');
            redirect()->route('login');
            return;
        }

 
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $this->productId)
            ->first();

        if ($cartItem) {
            
            $cartItem->increment('quantity');
            toastr()->success('تم تحديث الكمية في السلة !');
        } else {

            Cart::create([
                'user_id' => $user->id,
                'product_id' => $this->productId,
                'quantity' => 1,
            ]);
            toastr()->success('تم إضافة المنتج للسلة !');
        }

  
         $this->dispatch('cartUpdated');
    }

    public function render()
    {
        return view('site::livewire.site.components.cart-button');
    }
}
