<?php

namespace Modules\Admin\Filament\Resources\CustomersResource\Pages;

use Modules\Admin\Filament\Resources\CustomersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomers extends CreateRecord
{
    protected static string $resource = CustomersResource::class;
}
