<?php

namespace App\Filament\Resources;

use App\Exports\ShipmentsExport;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Factures';
    protected static ?string $modelLabel = 'Facture';
    protected static ?string $pluralModelLabel = 'Factures';
    protected static ?string $navigationGroup = 'Facturation';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Facture')
                ->schema([
                    Forms\Components\TextInput::make('invoice_number')
                        ->label('N° Facture')->required()->maxLength(30)
                        ->default(fn () => Invoice::generateNumber()),
                    Forms\Components\Select::make('status')
                        ->label('Statut')->options(Invoice::$statuses)->required()->default('en_attente'),
                    Forms\Components\DatePicker::make('issued_at')
                        ->label('Date d\'émission')->required()->displayFormat('d/m/Y')->default(today()),
                    Forms\Components\DatePicker::make('due_date')
                        ->label('Échéance')->required()->displayFormat('d/m/Y')->default(today()->addDays(15)),
                ])->columns(2),

            Forms\Components\Section::make('Client')
                ->schema([
                    Forms\Components\Select::make('subscription_id')
                        ->label('Abonnement lié')
                        ->relationship('subscription', 'client_name')
                        ->searchable()->preload()->nullable()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('client_name')->label('Client')->required()->maxLength(100),
                    Forms\Components\TextInput::make('client_email')->label('Email')->email()->maxLength(150),
                    Forms\Components\TextInput::make('client_phone')->label('Téléphone')->tel()->maxLength(20),
                ])->columns(3),

            Forms\Components\Section::make('Montant')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->label('Description')->required()->rows(3)->columnSpanFull(),
                    Forms\Components\TextInput::make('amount')
                        ->label('Montant (FCFA)')->numeric()->required()->suffix('FCFA'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('N° Facture')->searchable()->fontFamily('mono')->weight('bold'),
                Tables\Columns\TextColumn::make('client_name')->label('Client')->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->formatStateUsing(fn ($s) => number_format($s, 0, ',', ' ') . ' FCFA')
                    ->weight('semibold'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors(['warning' => 'en_attente', 'success' => 'payee', 'danger' => 'annulee'])
                    ->formatStateUsing(fn ($s) => Invoice::$statuses[$s] ?? $s),
                Tables\Columns\TextColumn::make('issued_at')->label('Émise le')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('due_date')->label('Échéance')->date('d/m/Y'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_expeditions')
                    ->label('Exporter expéditions (Excel)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn () => Excel::download(new ShipmentsExport, 'expeditions-atral-' . now()->format('Y-m-d') . '.xlsx')),
            ])
            ->actions([
                Tables\Actions\Action::make('download_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Invoice $record) => route('invoices.download', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('marquer_payee')
                    ->label('Marquer payée')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Invoice $record) => $record->status === 'en_attente')
                    ->action(fn (Invoice $record) => $record->update(['status' => 'payee']))
                    ->requiresConfirmation(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit'   => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
