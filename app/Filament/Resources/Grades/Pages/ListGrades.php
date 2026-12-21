<?php

namespace App\Filament\Resources\Grades\Pages;

use App\Filament\Resources\Grades\GradeResource;
use App\Filament\Resources\Pages\AcademicListRecords;
use Filament\Actions\CreateAction;

class ListGrades extends AcademicListRecords
{
    protected static string $resource = GradeResource::class;

    protected function studentRelationship(): string
    {
        return 'student';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->url(fn (): string => GradeResource::getUrl('create', $this->groupParameters())),
        ];
    }
}
