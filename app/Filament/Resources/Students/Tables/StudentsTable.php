<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_number')->label('ID Number')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('gender')->badge(),
                TextColumn::make('year_level')->sortable(),
                TextColumn::make('course')->searchable()->wrap(),
                TextColumn::make('section_code')->label('Section Code')->searchable()->sortable()->badge()->placeholder('Unassigned'),
                TextColumn::make('subjects_count')->counts('subjects')->label('Subjects')->sortable(),
                TextColumn::make('grades_avg_grade')
                    ->avg('grades', 'grade')
                    ->label('General average')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('Not graded')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->label('Grade summary')->color('primary'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
