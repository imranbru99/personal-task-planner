<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PlannedTaskResource\Pages;
use App\Models\PlannedTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlannedTaskResource extends Resource
{
    protected static ?string $model = PlannedTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Plan';

    protected static ?string $modelLabel = 'Personal Task Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\Select::make('weekday')->label('Weekday')->options(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'])->required(),
                Forms\Components\Select::make('daypart')->label('Daypart')->options(['morning' => 'Morning', 'afternoon' => 'Afternoon', 'evening' => 'Evening'])->required(),
                Forms\Components\Toggle::make('planned')->label('Planned'),
                Forms\Components\Textarea::make('detail')->label('Detail')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('weekday')->label('Weekday')->badge()->searchable(),
                Tables\Columns\TextColumn::make('daypart')->label('Daypart')->badge()->searchable(),
                Tables\Columns\IconColumn::make('planned')->label('Planned')->boolean(),
                Tables\Columns\TextColumn::make('detail')->label('Detail')->limit(40)->toggleable(),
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
