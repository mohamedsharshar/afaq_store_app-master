<?php

namespace Modules\Admin\Filament\Resources\SettingMsResource\Pages;

use CactusGalaxy\FilamentAstrotomic\Resources\Pages\Record\CreateTranslatable;
use Modules\Admin\Filament\Resources\SettingMsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSettingMs extends CreateRecord
{
    use CreateTranslatable;
    protected static string $resource = SettingMsResource::class;
}
