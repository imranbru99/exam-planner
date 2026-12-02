<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ExamPlanResource\Pages;
use App\Models\ExamPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamPlanResource extends Resource
{
    protected static ?string $model = ExamPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationLabel = 'Exams';

    protected static ?string $modelLabel = 'Exam Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('exam')->label('Exam')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Textarea::make('topics_left')->label('Topics left')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('calm')->label('Plan feels calm'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('exam')->label('Exam')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('topics_left')->label('Topics left')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('calm')->label('Plan feels calm')->boolean(),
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
