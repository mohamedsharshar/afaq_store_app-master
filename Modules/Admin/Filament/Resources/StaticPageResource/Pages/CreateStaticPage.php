<?php

namespace Modules\Admin\Filament\Resources\StaticPageResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\CreateTranslatable;
use Modules\Admin\Filament\Resources\StaticPageResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStaticPage extends CreateRecord
{
    use CreateTranslatable;
    
    protected static string $resource = StaticPageResource::class;
}
