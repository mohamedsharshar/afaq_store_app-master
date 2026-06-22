<?php

namespace Modules\Admin\Filament\Resources\SettingMsResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\ListTranslatable;
use Modules\Admin\Filament\Resources\SettingMsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettingMs extends ListRecords
{
    use ListTranslatable;
    protected static string $resource = SettingMsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
