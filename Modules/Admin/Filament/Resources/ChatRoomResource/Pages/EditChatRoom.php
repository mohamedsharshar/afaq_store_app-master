<?php

namespace Modules\Admin\Filament\Resources\ChatRoomResource\Pages;

use Modules\Admin\Filament\Resources\ChatRoomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChatRoom extends EditRecord
{
    protected static string $resource = ChatRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
