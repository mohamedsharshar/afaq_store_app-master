<?php

namespace Modules\Admin\Filament\Resources\WeeklyDiscountResource\Pages;

use Modules\Admin\Filament\Resources\WeeklyDiscountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWeeklyDiscounts extends ListRecords
{
    protected static string $resource = WeeklyDiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
