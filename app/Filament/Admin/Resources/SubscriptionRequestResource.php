<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SubscriptionRequestResource\Pages;
use App\Models\SubscriptionRequest;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubscriptionRequestResource extends Resource
{
    protected static ?string $model = SubscriptionRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Subscriptions';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->searchable(),
                TextColumn::make('email'),
                TextColumn::make('requester_name'),
                TextColumn::make('plan.name'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptionRequests::route('/'),
            'view' => Pages\ViewSubscriptionRequest::route('/{record}'),
        ];
    }
}
