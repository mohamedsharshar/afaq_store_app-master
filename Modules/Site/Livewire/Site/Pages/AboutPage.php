<?php

namespace Modules\Site\Livewire\Site\Pages;

use Livewire\Component;

class AboutPage extends Component
{
    public function render()
    {
        // dd('aa');
        return view('site::livewire.site.pages.about-page')
            ->layout('site::livewire.site.layouts.app');
    }
}
