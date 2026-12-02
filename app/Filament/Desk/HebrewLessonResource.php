<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HebrewLessonResource\Pages;
use App\Models\HebrewLesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HebrewLessonResource extends Resource
{
    protected static ?string $model = HebrewLesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Hebrew';

    protected static ?string $modelLabel = 'Hebrew Learning';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('lesson_title')->label('Lesson')->required()->maxLength(180),
                Forms\Components\TextInput::make('focus_text')->label('Focus')->required()->maxLength(180),
                Forms\Components\DatePicker::make('taught_on')->label('Taught'),
                Forms\Components\TextInput::make('homework')->label('Homework')->required()->maxLength(180),
                Forms\Components\Select::make('level')->label('Level')->options(['letters' => 'Letters', 'vowels' => 'Vowels', 'siddur' => 'Siddur', 'chumash' => 'Chumash'])->required(),
                Forms\Components\Toggle::make('ready')->label('Ready'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lesson_title')->label('Lesson')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('focus_text')->label('Focus')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('taught_on')->label('Taught')->date()->sortable(),
                Tables\Columns\TextColumn::make('homework')->label('Homework')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('level')->label('Level')->badge()->searchable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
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
