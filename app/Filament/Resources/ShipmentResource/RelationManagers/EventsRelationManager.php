<?php

namespace App\Filament\Resources\ShipmentResource\RelationManagers;

use App\Models\Shipment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';
    protected static ?string $title = 'Historique de suivi';
    protected static ?string $modelLabel = 'Étape';
    protected static ?string $pluralModelLabel = 'Étapes';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('status')
                ->label('Nouveau statut')
                ->options(Shipment::$statuses)
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, Forms\Set $set, $livewire) {
                    $livewire->ownerRecord->update(['current_status' => $state]);
                }),

            Forms\Components\TextInput::make('location')
                ->label('Lieu')
                ->required()
                ->maxLength(100)
                ->placeholder('Ex: Port de Cotonou'),

            Forms\Components\DateTimePicker::make('happened_at')
                ->label('Date et heure')
                ->required()
                ->default(now()),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(2)
                ->maxLength(500)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'gray'    => 'prepare',
                        'warning' => 'charge',
                        'info'    => 'en_route',
                        'primary' => 'arrive',
                        'success' => 'livre',
                    ])
                    ->formatStateUsing(fn ($state) => Shipment::$statuses[$state] ?? $state),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lieu'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(60),

                Tables\Columns\TextColumn::make('happened_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('happened_at', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Ajouter une étape'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
