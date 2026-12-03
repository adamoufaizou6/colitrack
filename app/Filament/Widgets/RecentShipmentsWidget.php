<?php

namespace App\Filament\Widgets;

use App\Models\Shipment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentShipmentsWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Expéditions récentes';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Shipment::with(['truck', 'driver'])
                    ->latest()
                    ->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('tracking_number')
                    ->label('N° Suivi')
                    ->fontFamily('mono')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('recipient_name')
                    ->label('Destinataire'),

                Tables\Columns\TextColumn::make('origin')
                    ->label('De'),

                Tables\Columns\TextColumn::make('destination')
                    ->label('Vers'),

                Tables\Columns\TextColumn::make('driver.name')
                    ->label('Chauffeur')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('truck.plate_number')
                    ->label('Camion')
                    ->fontFamily('mono')
                    ->placeholder('—'),

                Tables\Columns\BadgeColumn::make('current_status')
                    ->label('Statut')
                    ->colors([
                        'gray'    => 'prepare',
                        'warning' => 'charge',
                        'info'    => 'en_route',
                        'primary' => 'arrive',
                        'success' => 'livre',
                    ])
                    ->formatStateUsing(fn ($state) => Shipment::$statuses[$state] ?? $state),

                Tables\Columns\IconColumn::make('is_late')
                    ->label('Retard')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
            ]);
    }
}
