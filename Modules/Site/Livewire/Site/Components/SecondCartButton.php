<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SecondCartButton extends Component
{
    public int $productId;
    public int $quantity = 1;

    public function mount(int $productId): void
    {
        $this->productId = $productId;
    }

    public function increment(): void
    {
        $this->quantity++;
    }

    public function decrement(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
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
            $cartItem->increment('quantity', $this->quantity);
            toastr()->success('تم تحديث الكمية في السلة !');
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $this->productId,
                'quantity' => $this->quantity,
            ]);
            toastr()->success('تم إضافة المنتج للسلة !');
        }

        $this->dispatch('cartUpdated');
        $this->quantity = 1;
    }

    public function buyNow(): void
    {
        $user = Auth::guard('site')->user();

        if (!$user) {
            $this->dispatch('cart-auth-required');
            toastr()->error('يرجى تسجيل الدخول أولاً !');
            redirect()->route('login');
            return;
        }

        $cartItemExists = Cart::where('user_id', $user->id)
            ->where('product_id', $this->productId)
            ->exists();

        if (!$cartItemExists) {
            $this->addToCart();
        }
        
        redirect()->route('carts');
    }

    public function render()
    {
        return view('site::livewire.site.components.second-cart-button');
    }
}
