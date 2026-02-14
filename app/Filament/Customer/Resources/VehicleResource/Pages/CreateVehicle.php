<?php

namespace App\Filament\Customer\Resources\VehicleResource\Pages;

use App\Filament\Customer\Resources\VehicleResource;
use App\Services\WalletService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateVehicle extends CreateRecord
{
    protected static string $resource = VehicleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $data['organization_id'] = auth()->user()->organization_id;
        $data['qr_token'] = Str::uuid()->toString();
        $data['pin_hash'] = \Hash::make($pin);
        $data['status'] = Vehicle::STATUS_ACTIVE;
        $this->pinDisplayOnce = $pin;
        return $data;
    }

    protected ?string $pinDisplayOnce = null;

    protected function afterCreate(): void
    {
        $vehicle = $this->record;
        app(WalletService::class)->getOrCreateWallet($vehicle, 'vehicle');
        if ($this->pinDisplayOnce !== null) {
            \Filament\Notifications\Notification::make()
                ->title('Vehicle created. PIN (save it, shown once): ' . $this->pinDisplayOnce)
                ->warning()
                ->send();
        }
    }
}
