<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subject Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Subject Code')
                            ->unique()
                            ->maxLength(30)
                            ->required(),
                        TextInput::make('name')
                            ->label('Subject Name')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('units')
                            ->integer()
                            ->minValue(1)
                            ->maxValue(20)
                            ->required(),
                        Select::make('semester')
                            ->options(['First Semester' => 'First Semester', 'Second Semester' => 'Second Semester', 'Summer' => 'Summer'])
                            ->required(),
                        Textarea::make('description')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
