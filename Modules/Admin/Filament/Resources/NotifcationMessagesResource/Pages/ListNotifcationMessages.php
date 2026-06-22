<?php

namespace Modules\Admin\Filament\Resources\NotifcationMessagesResource\Pages;

use Modules\Admin\Filament\Resources\NotifcationMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNotifcationMessages extends ListRecords
{
    protected static string $resource = NotifcationMessagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
