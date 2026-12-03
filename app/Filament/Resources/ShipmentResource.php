<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShipmentResource\Pages;
use App\Filament\Resources\ShipmentResource\RelationManagers;
use App\Models\Shipment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShipmentResource extends Resource
{
    protected static ?string $model = Shipment::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Expéditions';
    protected static ?string $modelLabel = 'Expédition';
    protected static ?string $pluralModelLabel = 'Expéditions';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations générales')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->label('Type')
                        ->options(Shipment::$types)
                        ->required()
                        ->default('colis'),

                    Forms\Components\TextInput::make('tracking_number')
                        ->label('Numéro de suivi')
                        ->placeholder('Généré automatiquement')
                        ->unique(ignoreRecord: true)
                        ->maxLength(30),

                    Forms\Components\TextInput::make('description')
                        ->label('Description du contenu')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Expéditeur')
                ->schema([
                    Forms\Components\TextInput::make('shipper_name')
                        ->label('Nom de l\'expéditeur')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('shipper_phone')
                        ->label('Téléphone expéditeur')
                        ->tel()
                        ->maxLength(20),
                ])
                ->columns(2),

            Forms\Components\Section::make('Destinataire')
                ->schema([
                    Forms\Components\TextInput::make('recipient_name')
                        ->label('Nom du destinataire')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('recipient_phone')
                        ->label('Téléphone destinataire')
                        ->tel()
                        ->maxLength(20),
                ])
                ->columns(2),

            Forms\Components\Section::make('Itinéraire')
                ->schema([
                    Forms\Components\TextInput::make('origin')
                        ->label('Origine')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('destination')
                        ->label('Destination')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Select::make('current_status')
                        ->label('Statut actuel')
                        ->options(Shipment::$statuses)
                        ->required()
                        ->default('prepare'),

                    Forms\Components\DatePicker::make('expected_arrival_date')
                        ->label('Date d\'arrivée prévue')
                        ->displayFormat('d/m/Y'),

                    Forms\Components\Textarea::make('notes')
                        ->label('Notes internes')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Affectation flotte')
                ->schema([
                    Forms\Components\Select::make('truck_id')
                        ->label('Camion')
                        ->relationship('truck', 'plate_number')
                        ->searchable()
                        ->preload()
                        ->placeholder('Aucun camion affecté'),

                    Forms\Components\Select::make('driver_id')
                        ->label('Chauffeur')
                        ->relationship('driver', 'name')
                        ->searchable()
                        ->preload()
                        ->placeholder('Aucun chauffeur affecté'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tracking_number')
                    ->label('N° Suivi')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono'),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'colis',
                        'warning' => 'conteneur',
                    ])
                    ->formatStateUsing(fn ($state) => Shipment::$types[$state] ?? $state),

                Tables\Columns\TextColumn::make('shipper_name')
                    ->label('Expéditeur')
                    ->searchable(),

                Tables\Columns\TextColumn::make('recipient_name')
                    ->label('Destinataire')
                    ->searchable(),

                Tables\Columns\TextColumn::make('origin')
                    ->label('De'),

                Tables\Columns\TextColumn::make('destination')
                    ->label('Vers'),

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

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options(Shipment::$types),

                Tables\Filters\SelectFilter::make('current_status')
                    ->label('Statut')
                    ->options(Shipment::$statuses),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\EventsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListShipments::route('/'),
            'create' => Pages\CreateShipment::route('/create'),
            'view'   => Pages\ViewShipment::route('/{record}'),
            'edit'   => Pages\EditShipment::route('/{record}/edit'),
        ];
    }
}
