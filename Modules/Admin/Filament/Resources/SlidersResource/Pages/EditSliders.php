<?php

namespace Modules\Admin\Filament\Resources\SlidersResource\Pages;

use Modules\Admin\Filament\Resources\SlidersResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSliders extends EditRecord
{
    protected static string $resource = SlidersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
