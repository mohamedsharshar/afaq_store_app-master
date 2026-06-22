<?php

namespace Modules\Site\Livewire\Site\Home;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class Home extends Component
{


  public function mount() {}
  public function render()
  {
    // dd('sss');
    return view('site::livewire.site.home.home')
      ->layout('site::livewire.site.layouts.app');
  }
}
