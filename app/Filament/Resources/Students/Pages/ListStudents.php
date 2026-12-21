<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Pages\AcademicListRecords;
use App\Filament\Resources\Students\StudentResource;
use Filament\Actions\CreateAction;

class ListStudents extends AcademicListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->url(fn (): string => StudentResource::getUrl('create', $this->groupParameters())),
        ];
    }
}
