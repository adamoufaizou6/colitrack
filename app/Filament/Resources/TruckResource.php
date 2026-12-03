<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TruckResource\Pages;
use App\Models\Truck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TruckResource extends Resource
{
    protected static ?string $model = Truck::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Camions';
    protected static ?string $modelLabel = 'Camion';
    protected static ?string $pluralModelLabel = 'Camions';
    protected static ?string $navigationGroup = 'Flotte';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('plate_number')
                ->label('Immatriculation')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(20)
                ->placeholder('Ex: BJ-1234-AB'),

            Forms\Components\TextInput::make('model')
                ->label('Modèle')
                ->required()
                ->maxLength(100)
                ->placeholder('Ex: Mercedes Actros 2545'),

            Forms\Components\TextInput::make('capacity')
                ->label('Capacité')
                ->maxLength(50)
                ->placeholder('Ex: 20 tonnes'),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options(Truck::$statuses)
                ->required()
                ->default('disponible'),

            Forms\Components\Textarea::make('notes')
                ->label('Notes')
                ->rows(2)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plate_number')
                    ->label('Immatriculation')
                    ->searchable()
                    ->fontFamily('mono')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('model')
                    ->label('Modèle')
                    ->searchable(),

                Tables\Columns\TextColumn::make('capacity')
                    ->label('Capacité'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'disponible',
                        'warning' => 'en_mission',
                        'danger'  => 'en_maintenance',
                    ])
                    ->formatStateUsing(fn ($state) => Truck::$statuses[$state] ?? $state),

                Tables\Columns\TextColumn::make('shipments_count')
                    ->label('Missions')
                    ->counts('shipments'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Truck::$statuses),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTrucks::route('/'),
            'create' => Pages\CreateTruck::route('/create'),
            'edit'   => Pages\EditTruck::route('/{record}/edit'),
        ];
    }
}
