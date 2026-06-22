<?php

namespace Modules\Admin\Filament\Resources\OrdersResource\Pages;

use Modules\Admin\Filament\Resources\OrdersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOrders extends CreateRecord
{
    protected static string $resource = OrdersResource::class;
}
