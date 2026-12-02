<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CrmContactResource\Pages;
use App\Models\CrmContact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CrmContactResource extends Resource
{
    protected static ?string $model = CrmContact::class;

    protected static ?string $navigationIcon = 'heroicon-o-address-book';

    protected static ?string $navigationLabel = 'Contacts';

    protected static ?string $modelLabel = 'Contact Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(180),
                Forms\Components\TextInput::make('company')->label('Company')->required()->maxLength(180),
                Forms\Components\TextInput::make('role')->label('Role')->required()->maxLength(180),
                Forms\Components\Select::make('reach')->label('Best reach')->options(['email' => 'Email', 'phone' => 'Phone', 'whatsapp' => 'Whatsapp'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('company')->label('Company')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Role')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reach')->label('Best reach')->badge()->searchable(),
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
