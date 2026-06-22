<?php

namespace Modules\Admin\Filament\Resources\BookingResource\Pages;

use Modules\Admin\Filament\Resources\BookingResource;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;
}
