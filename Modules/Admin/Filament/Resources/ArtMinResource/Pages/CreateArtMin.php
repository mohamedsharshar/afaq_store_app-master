<?php

namespace Modules\Admin\Filament\Resources\ArtMinResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\CreateTranslatable;
use Modules\Admin\Filament\Resources\ArtMinResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateArtMin extends CreateRecord
{
    use CreateTranslatable;
    protected static string $resource = ArtMinResource::class;
}
