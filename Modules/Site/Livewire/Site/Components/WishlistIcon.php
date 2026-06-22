<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class WishlistIcon extends Component
{
    public $favorites = [];

    protected $listeners = ['favorite-toggled' => 'refreshFavorites'];

    public function mount(): void
    {
        $this->loadFavorites();
    }

    public function refreshFavorites(): void
    {
        $this->loadFavorites();
    }

    private function loadFavorites(): void
    {
        $user = Auth::guard('site')->user();
        $this->favorites = $user 
            ? Favorite::where('user_id', $user->id)->get() 
            : collect();
    }

    public function render()
    {
        return view('site::livewire.site.components.wishlist-icon');
    }
}
