<?php

namespace Modules\Admin\Filament\Resources\CategoryResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\CreateTranslatable;
use Modules\Admin\Filament\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    use CreateTranslatable;
    protected static string $resource = CategoryResource::class;
}
