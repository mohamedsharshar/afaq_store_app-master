<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Favorite;
use App\Models\UserAddress;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Address extends Component
{
    public array $address = [];

    public function mount(array $address): void
    {
        $this->address = $address;
    }


    public function render()
    {
        return view('site::livewire.site.components.address');
    }

    public function selectAddress($id)
    {
        $user = Auth::guard('site')->user();


        UserAddress::where('user_id', $user->id)->update(['is_default' => 0]);


        $selected = UserAddress::where('id', $id)->where('user_id', $user->id)->first();

      
        if ($selected) {
            $selected->is_default = 1;
            $selected->save();
        }


  
        toastr()->success('تم تغيير العنوان الافتراضي !');
      //  redirect()->route('user_addresses');
    }
}
