<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HadithCardResource\Pages;
use App\Models\HadithCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HadithCardResource extends Resource
{
    protected static ?string $model = HadithCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Hadith';

    protected static ?string $modelLabel = 'Hadith of the Day';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('hadith_title')->label('Opening words')->required()->maxLength(180),
                Forms\Components\Select::make('collection')->label('Collection')->options(['bukhari' => 'Bukhari', 'muslim' => 'Muslim', 'abudawud' => 'Abudawud', 'tirmidhi' => 'Tirmidhi', 'nasai' => 'Nasai', 'ibnmajah' => 'Ibnmajah'])->required(),
                Forms\Components\Select::make('grade_name')->label('Grade')->options(['sahih' => 'Sahih', 'hasan' => 'Hasan', 'daif' => 'Daif'])->required(),
                Forms\Components\DatePicker::make('studied_on')->label('Studied'),
                Forms\Components\TextInput::make('number_ref')->label('Number')->required()->maxLength(180),
                Forms\Components\Toggle::make('memorized')->label('Memorized'),
                Forms\Components\Textarea::make('lesson')->label('Lesson')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hadith_title')->label('Opening words')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('collection')->label('Collection')->badge()->searchable(),
                Tables\Columns\TextColumn::make('grade_name')->label('Grade')->badge()->searchable(),
                Tables\Columns\TextColumn::make('studied_on')->label('Studied')->date()->sortable(),
                Tables\Columns\TextColumn::make('number_ref')->label('Number')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('memorized')->label('Memorized')->boolean(),
                Tables\Columns\TextColumn::make('lesson')->label('Lesson')->limit(40)->toggleable(),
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
