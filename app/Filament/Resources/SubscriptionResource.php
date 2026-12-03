<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Models\Invoice;
use App\Models\Subscription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Abonnements';
    protected static ?string $modelLabel = 'Abonnement';
    protected static ?string $pluralModelLabel = 'Abonnements';
    protected static ?string $navigationGroup = 'Facturation';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Client')
                ->schema([
                    Forms\Components\TextInput::make('client_name')
                        ->label('Nom du client')->required()->maxLength(100),
                    Forms\Components\TextInput::make('client_email')
                        ->label('Email')->email()->maxLength(150),
                    Forms\Components\TextInput::make('client_phone')
                        ->label('Téléphone')->tel()->maxLength(20),
                ])->columns(3),

            Forms\Components\Section::make('Formule')
                ->schema([
                    Forms\Components\Select::make('plan')
                        ->label('Formule')
                        ->options(Subscription::$plans)
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                            $set('price', Subscription::$planPrices[$state] ?? 0)
                        ),

                    Forms\Components\TextInput::make('price')
                        ->label('Prix (FCFA)')
                        ->numeric()->required()->suffix('FCFA'),

                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options(Subscription::$statuses)
                        ->required()->default('active'),

                    Forms\Components\DatePicker::make('start_date')
                        ->label('Début')->required()->displayFormat('d/m/Y')
                        ->default(today()),

                    Forms\Components\DatePicker::make('end_date')
                        ->label('Fin')->required()->displayFormat('d/m/Y')
                        ->default(today()->addMonth()),

                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')->rows(2)->columnSpanFull(),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_name')->label('Client')->searchable()->weight('semibold'),
                Tables\Columns\TextColumn::make('client_email')->label('Email')->toggleable(),
                Tables\Columns\TextColumn::make('client_phone')->label('Téléphone'),
                Tables\Columns\BadgeColumn::make('plan')
                    ->label('Formule')
                    ->colors(['gray' => 'essentiel', 'primary' => 'standard', 'warning' => 'premium'])
                    ->formatStateUsing(fn ($s) => Subscription::$plans[$s] ?? $s),
                Tables\Columns\TextColumn::make('price')
                    ->label('Prix')
                    ->formatStateUsing(fn ($s) => number_format($s, 0, ',', ' ') . ' FCFA'),
                Tables\Columns\TextColumn::make('end_date')->label('Expire le')->date('d/m/Y')->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors(['success' => 'active', 'danger' => 'expire', 'gray' => 'annule'])
                    ->formatStateUsing(fn ($s) => Subscription::$statuses[$s] ?? $s),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('plan')->label('Formule')->options(Subscription::$plans),
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(Subscription::$statuses),
            ])
            ->actions([
                Tables\Actions\Action::make('generer_facture')
                    ->label('Générer facture')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->action(function (Subscription $record) {
                        Invoice::create([
                            'invoice_number'  => Invoice::generateNumber(),
                            'subscription_id' => $record->id,
                            'client_name'     => $record->client_name,
                            'client_email'    => $record->client_email,
                            'client_phone'    => $record->client_phone,
                            'description'     => 'Abonnement ' . Subscription::$plans[$record->plan] . ' — ' . $record->start_date->format('M Y') . ' à ' . $record->end_date->format('M Y'),
                            'amount'          => $record->price,
                            'status'          => 'en_attente',
                            'issued_at'       => today(),
                            'due_date'        => today()->addDays(15),
                        ]);
                    })
                    ->successNotificationTitle('Facture générée avec succès'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSubscriptions::route('/'),
            'create' => Pages\CreateSubscription::route('/create'),
            'edit'   => Pages\EditSubscription::route('/{record}/edit'),
        ];
    }
}
