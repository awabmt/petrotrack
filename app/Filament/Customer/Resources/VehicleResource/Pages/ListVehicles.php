<?php

namespace App\Filament\Customer\Resources\VehicleResource\Pages;

use App\Filament\Customer\Resources\VehicleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVehicles extends ListRecords
{
    protected static string $resource = VehicleResource::class;
}
