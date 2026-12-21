<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Enums\StudentEnums;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Information')
                    ->description('Enter the student details and select their enrolled subjects.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('id_number')
                            ->label('ID Number')
                            ->maxLength(5)
                            ->unique()
                            ->required(),
                        TextInput::make('name')
                            ->maxLength(255)
                            ->required(),
                        Select::make('gender')
                            ->options(StudentEnums::getGenderOptions())
                            ->required(),
                        Select::make('year_level')
                            ->options(StudentEnums::getYearLevelOptions())
                            ->required(),
                        Select::make('course')
                            ->options(StudentEnums::getCourseOptions())
                            ->required(),
                        TextInput::make('section_code')
                            ->label('Section Code')
                            ->inputMode('numeric')
                            ->regex('/^\d{1,10}$/')
                            ->maxLength(10)
                            ->placeholder('101')
                            ->helperText('Enter the numeric section code for this course and year level.')
                            ->required(),
                        Select::make('subjects')
                            ->relationship('subjects', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->helperText('Removing an enrolled subject also removes its recorded grade.'),
                    ]),
            ]);
    }
}
