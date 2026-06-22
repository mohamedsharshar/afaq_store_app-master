<?php

namespace Modules\Admin\Filament\Resources\WeeklyDiscountResource\Pages;

use Modules\Admin\Filament\Resources\WeeklyDiscountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWeeklyDiscount extends EditRecord
{
    protected static string $resource = WeeklyDiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
