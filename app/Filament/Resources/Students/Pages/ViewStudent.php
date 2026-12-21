<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use App\Models\Grade;
use App\Models\Student;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ViewStudent extends ViewRecord
{
    protected static string $resource = StudentResource::class;

    protected static ?string $title = 'Student grade summary';

    protected static ?string $breadcrumb = 'Grade summary';

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.student-grade-summary')
                ->viewData(fn (): array => $this->summaryData())
                ->columnSpanFull(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToStudents')
                ->label('Back to students')
                ->color('gray')
                ->url(fn (): string => StudentResource::getUrl('index', [
                    'course' => $this->getRecord()->course,
                    'year' => $this->getRecord()->year_level,
                    'section' => $this->getRecord()->section_code ?? 'unassigned',
                ])),
            EditAction::make()->label('Edit student'),
        ];
    }

    private function summaryData(): array
    {
        /** @var Student $student */
        $student = $this->getRecord();
        $student->load(['subjects', 'grades.subject']);

        $grades = $student->grades;
        $gradesBySubject = $grades->keyBy('subject_id');
        $subjects = $student->subjects
            ->merge($grades->pluck('subject')->filter())
            ->sortBy('code');
        $generalAverage = $grades->avg('grade');
        $passed = $grades->filter(fn (Grade $grade): bool => $grade->isPassing())->count();
        $failed = $grades->count() - $passed;
        $ungraded = $subjects->count() - $gradesBySubject->count();
        $passingGrade = Grade::PASSING_GRADE;

        return compact('student', 'subjects', 'gradesBySubject', 'generalAverage', 'passed', 'failed', 'ungraded', 'passingGrade');
    }
}
