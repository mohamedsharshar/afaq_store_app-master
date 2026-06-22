<?php

namespace Modules\Admin\Filament\Resources\AdvertisingResource\Pages;

use Modules\Admin\Filament\Resources\AdvertisingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdvertisings extends ListRecords
{
    protected static string $resource = AdvertisingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
