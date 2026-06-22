<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FavoriteButton extends Component
{
    public int $productId;
    public string $designType = 'default';
    public bool $isFavorite = false;

    public function mount(int $productId, string $designType = 'default'): void
    {

        $this->designType = $designType;
        $this->productId = $productId;

        $userId = Auth::guard('site')->id();
       // dd($userId);
        if ($userId) {
            $this->isFavorite = Favorite::where('user_id', $userId)
                ->where('product_id', $this->productId)
                ->exists();
        }
    }

    public function toggle(): void
    {

        $userId = Auth::guard('site')->id();
        if (!$userId) {
            $this->dispatch('favorite-auth-required');
            toastr()->error('يرجى تسجيل الدخول أولاً !');
            redirect()->route('login');
            return;
        }

        $existing = Favorite::where('user_id', $userId)
            ->where('product_id', $this->productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->isFavorite = false;

            $this->dispatch('favorite-toggled', productId: $this->productId, isFavorite: false);
            toastr()->success('تم حذف المنتج من المفضلة !');
        } else {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $this->productId,
            ]);
            $this->isFavorite = true;
            $this->dispatch('favorite-toggled', productId: $this->productId, isFavorite: $this->isFavorite);

            toastr()->success('تم إضافة المنتج للمفضلة !');
        }
    }

    public function render()
    {
        return view('site::livewire.site.components.favorite-button');
    }
}
