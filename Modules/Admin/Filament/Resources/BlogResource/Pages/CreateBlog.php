<?php

namespace Modules\Admin\Filament\Resources\BlogResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\CreateTranslatable;
use Modules\Admin\Filament\Resources\BlogResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBlog extends CreateRecord
{
    use CreateTranslatable;
    protected static string $resource = BlogResource::class;


     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
