<?php

namespace App\Filament\Admin\Resources\SubscriptionRequestResource\Pages;

use App\Filament\Admin\Resources\SubscriptionRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionRequests extends ListRecords
{
    protected static string $resource = SubscriptionRequestResource::class;
}
