<?php

namespace App\Filament\Resources\Students\Pages;

use App\Enums\StudentEnums;
use App\Filament\Resources\Students\StudentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    public function mount(): void
    {
        parent::mount();

        $course = request()->query('course');
        $year = request()->query('year');
        $section = request()->query('section');
        $defaults = [];

        if (is_string($course) && array_key_exists($course, StudentEnums::getCourseOptions())) {
            $defaults['course'] = $course;
        }
        if (is_string($year) && array_key_exists($year, StudentEnums::getYearLevelOptions())) {
            $defaults['year_level'] = $year;
        }
        if (is_string($section) && preg_match('/^\d{1,10}$/', $section)) {
            $defaults['section_code'] = $section;
        }

        if ($defaults !== []) {
            $this->form->fill(array_merge($this->data ?? [], $defaults));
        }
    }
}
