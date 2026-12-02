<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SunnahActResource\Pages;
use App\Models\SunnahAct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SunnahActResource extends Resource
{
    protected static ?string $model = SunnahAct::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Sunnah';

    protected static ?string $modelLabel = 'Sunnah Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sunnah_name')->label('Sunnah')->required()->maxLength(180),
                Forms\Components\DatePicker::make('acted_on')->label('Day'),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\TextInput::make('hadith_ref')->label('Hadith')->required()->maxLength(180),
                Forms\Components\TextInput::make('streak')->label('Streak')->numeric(),
                Forms\Components\Select::make('time_of_day')->label('When')->options(['morning' => 'Morning', 'day' => 'Day', 'evening' => 'Evening', 'sleep' => 'Sleep'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sunnah_name')->label('Sunnah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('acted_on')->label('Day')->date()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('hadith_ref')->label('Hadith')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('streak')->label('Streak')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('time_of_day')->label('When')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
