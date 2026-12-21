<?php

namespace App\Filament\Resources\Grades\Tables;

use App\Models\Grade;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GradesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Student')->searchable()->sortable(),
                TextColumn::make('subject.name')->label('Subject')->searchable()->sortable(),
                TextColumn::make('grade')->numeric(decimalPlaces: 2)->sortable(),
                TextColumn::make('result')
                    ->state(fn (Grade $record): string => $record->isPassing() ? 'Passed' : 'Failed')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Passed' ? 'success' : 'danger'),
                TextColumn::make('graded_on')->label('Date Recorded')->date()->sortable(),
                TextColumn::make('remarks')->limit(60)->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('student')->relationship('student', 'name')->searchable()->preload(),
                SelectFilter::make('subject')->relationship('subject', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
