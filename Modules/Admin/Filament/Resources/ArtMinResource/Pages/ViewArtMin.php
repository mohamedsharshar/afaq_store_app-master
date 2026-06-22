<?php

namespace Modules\Admin\Filament\Resources\ArtMinResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\ViewTranslatable;
use Modules\Admin\Filament\Resources\ArtMinResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewArtMin extends ViewRecord
{
    use ViewTranslatable;
    protected static string $resource = ArtMinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
