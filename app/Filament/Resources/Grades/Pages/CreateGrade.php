<?php

namespace App\Filament\Resources\Grades\Pages;

use App\Filament\Resources\Grades\GradeResource;
use Filament\Resources\Pages\CreateRecord;
use Livewire\Attributes\Url;

class CreateGrade extends CreateRecord
{
    protected static string $resource = GradeResource::class;

    #[Url(as: 'course')]
    public ?string $selectedCourse = null;

    #[Url(as: 'year')]
    public ?string $selectedYear = null;

    #[Url(as: 'section')]
    public ?string $selectedSection = null;
}
