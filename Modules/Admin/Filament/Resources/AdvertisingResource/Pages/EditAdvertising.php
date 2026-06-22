<?php

namespace Modules\Admin\Filament\Resources\AdvertisingResource\Pages;

use Modules\Admin\Filament\Resources\AdvertisingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdvertising extends EditRecord
{
    protected static string $resource = AdvertisingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
