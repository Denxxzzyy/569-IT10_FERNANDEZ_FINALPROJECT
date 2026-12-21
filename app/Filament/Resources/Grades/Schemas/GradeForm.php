<?php

namespace App\Filament\Resources\Grades\Schemas;

use App\Filament\Resources\Grades\Pages\CreateGrade;
use App\Models\Grade;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class GradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Grade Details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('student_id')
                            ->label('Student')
                            ->relationship(
                                'student',
                                'name',
                                modifyQueryUsing: fn (Builder $query, $livewire): Builder => $livewire instanceof CreateGrade
                                    ? $query->inAcademicGroup($livewire->selectedCourse, $livewire->selectedYear, $livewire->selectedSection)
                                    : $query,
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('subject_id', null))
                            ->required(),
                        Select::make('subject_id')
                            ->label('Subject')
                            ->options(fn (Get $get, ?Grade $record): array => self::availableSubjects($get('student_id'), $record))
                            ->disabled(fn (Get $get): bool => blank($get('student_id')))
                            ->searchable()
                            ->rule(fn (Get $get) => Rule::exists('student_subject', 'subject_id')->where('student_id', $get('student_id')))
                            ->rule(fn (Get $get, ?Grade $record) => Rule::unique('grades', 'subject_id')->where('student_id', $get('student_id'))->ignore($record?->id))
                            ->validationMessages([
                                'unique' => 'This student already has a grade for this subject. Edit the existing grade from the Grades list.',
                                'in' => 'Select an enrolled subject that does not already have a grade.',
                            ])
                            ->helperText(fn (Get $get, ?Grade $record) => view('filament.grade-subject-hint', [
                                'student' => Student::find($get('student_id')),
                                'hasAvailableSubjects' => self::availableSubjects($get('student_id'), $record) !== [],
                                'editing' => $record !== null,
                            ]))
                            ->required(),
                        TextInput::make('grade')
                            ->label('Grade (0–100)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),
                        DatePicker::make('graded_on')
                            ->label('Date Recorded')
                            ->default(today())
                            ->required(),
                        Textarea::make('remarks')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function availableSubjects(int|string|null $studentId, ?Grade $record): array
    {
        $student = Student::find($studentId);

        if (! $student) {
            return [];
        }

        return $student->subjects()
            ->whereDoesntHave('grades', fn (Builder $query) => $query
                ->where('student_id', $student->id)
                ->when($record, fn (Builder $query) => $query->whereKeyNot($record->getKey())))
            ->orderBy('subjects.name')
            ->pluck('subjects.name', 'subjects.id')
            ->all();
    }
}
