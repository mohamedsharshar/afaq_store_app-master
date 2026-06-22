<?php

namespace Modules\Admin\Filament\Resources\OrdersResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Admin\Filament\Resources\OrdersResource;
use Modules\Admin\Filament\Resources\OrderResource\RelationManagers\OrderDetailsRelationManager;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrdersResource::class;

    protected function getRelations(): array
    {
        return [
            OrderDetailsRelationManager::class,
        ];
    }
}
