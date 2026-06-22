<?php

namespace Modules\Admin\Filament\Resources\ArtMinResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\EditTranslatable;
use Modules\Admin\Filament\Resources\ArtMinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArtMin extends EditRecord
{
    use EditTranslatable;
    protected static string $resource = ArtMinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
