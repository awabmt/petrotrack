<?php

namespace App\Filament\Customer\Resources;

use App\Filament\Customer\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use App\Services\WalletService;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\TextInput::make('plate')->required()->maxLength(32),
                \Filament\Forms\Components\TextInput::make('type')->maxLength(64),
                \Filament\Forms\Components\TextInput::make('daily_limit')->numeric()->minValue(0),
                \Filament\Forms\Components\TextInput::make('monthly_limit')->numeric()->minValue(0),
                \Filament\Forms\Components\TextInput::make('per_transaction_limit')->numeric()->minValue(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('plate')->searchable(),
                TextColumn::make('type'),
                TextColumn::make('wallet.balance')->label('Balance')->formatStateUsing(fn ($state) => number_format($state ?? 0) . ' SDG'),
                TextColumn::make('status')->badge(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('organization_id', auth()->user()->organization_id);
    }
}
