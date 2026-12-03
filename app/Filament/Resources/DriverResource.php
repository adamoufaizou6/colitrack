<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverResource\Pages;
use App\Models\Driver;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'Chauffeurs';
    protected static ?string $modelLabel = 'Chauffeur';
    protected static ?string $pluralModelLabel = 'Chauffeurs';
    protected static ?string $navigationGroup = 'Flotte';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nom complet')
                ->required()
                ->maxLength(100),

            Forms\Components\TextInput::make('phone')
                ->label('Téléphone')
                ->tel()
                ->maxLength(20)
                ->placeholder('+229 97 00 00 00'),

            Forms\Components\TextInput::make('license_number')
                ->label('N° Permis')
                ->maxLength(30),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options(Driver::$statuses)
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->weight('semibold'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->copyable(),

                Tables\Columns\TextColumn::make('license_number')
                    ->label('Permis')
                    ->fontFamily('mono'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'disponible',
                        'warning' => 'en_mission',
                        'gray'    => 'conge',
                    ])
                    ->formatStateUsing(fn ($state) => Driver::$statuses[$state] ?? $state),

                Tables\Columns\TextColumn::make('shipments_count')
                    ->label('Missions')
                    ->counts('shipments'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Driver::$statuses),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'edit'   => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}
