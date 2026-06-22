<?php

namespace Modules\Admin\Filament\Resources\ArtMinResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\ListTranslatable;
use Modules\Admin\Filament\Resources\ArtMinResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListArtMins extends ListRecords
{
    use ListTranslatable;
    protected static string $resource = ArtMinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
