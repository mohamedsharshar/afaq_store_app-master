<?php

return [
    // App\Providers\AppServiceProvider::class,
    // App\Providers\Filament\AdminPanelProvider::class,
    
    App\Providers\AppServiceProvider::class,
    Modules\Admin\Providers\AdminPanelProvider::class,
    Modules\Site\Providers\SiteServiceProvider::class,
    Modules\Api\Providers\ApiServiceProvider::class,
  

];
