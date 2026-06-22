<?php

namespace Modules\Admin\Filament\Resources\SettingMsResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\EditTranslatable;
use Modules\Admin\Filament\Resources\SettingMsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSettingMs extends EditRecord
{
    use EditTranslatable;
    protected static string $resource = SettingMsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
