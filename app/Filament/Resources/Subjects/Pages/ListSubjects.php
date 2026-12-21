<?php

namespace App\Filament\Resources\Subjects\Pages;

use App\Filament\Resources\Pages\AcademicListRecords;
use App\Filament\Resources\Subjects\SubjectResource;
use Filament\Actions\CreateAction;
use Illuminate\Database\Eloquent\Builder;

class ListSubjects extends AcademicListRecords
{
    protected static string $resource = SubjectResource::class;

    protected function studentRelationship(): string
    {
        return 'students';
    }

    protected function navigationDescription(): ?string
    {
        return filled($this->selectedCourse)
            ? 'Subjects shown are enrolled by students in this academic group. Enrollments are managed from Students.'
            : null;
    }

    protected function getTableQuery(): Builder
    {
        return parent::getTableQuery()->withCount([
            'students' => fn (Builder $query) => $query->inAcademicGroup(
                $this->selectedCourse, $this->selectedYear, $this->selectedSection,
            ),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
