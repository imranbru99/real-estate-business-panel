<?php

namespace App\Filament\Books;

use App\Filament\Books\RealEstateBusinessPanelPartyResource\Pages;
use App\Models\RealEstateBusinessPanelParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RealEstateBusinessPanelPartyResource extends Resource
{
    protected static ?string $model = RealEstateBusinessPanelParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Real Estate Business Panel';

    protected static ?string $modelLabel = 'Accounts · Real Estate Business Panel';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\Toggle::make('credit_ok')->label('Credit ok'),
                Forms\Components\Textarea::make('account_note')->label('Account note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('credit_ok')->label('Credit ok')->boolean(),
                Tables\Columns\TextColumn::make('account_note')->label('Account note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
