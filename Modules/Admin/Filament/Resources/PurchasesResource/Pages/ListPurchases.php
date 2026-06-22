<?php

namespace Modules\Admin\Filament\Resources\PurchasesResource\Pages;

use Modules\Admin\Filament\Resources\PurchasesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurchases extends ListRecords
{
    protected static string $resource = PurchasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
