<?php

namespace App\Filament\Books;

use App\Filament\Books\TransportBackupRecordResource\Pages;
use App\Models\TransportBackupRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportBackupRecordResource extends Resource
{
    protected static ?string $model = TransportBackupRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Transport Backup';

    protected static ?string $modelLabel = 'Transport Backup';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('unit_code')->label('Unit')->required()->maxLength(180),
                Forms\Components\TextInput::make('plate_no')->label('Plate')->required()->maxLength(180),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('unit_code')->label('Unit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plate_no')->label('Plate')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
