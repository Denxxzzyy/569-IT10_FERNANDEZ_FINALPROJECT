<?php

namespace App\Filament\Resources\Pages;

use App\Enums\StudentEnums;
use App\Models\Student;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

abstract class AcademicListRecords extends ListRecords
{
    #[Url(as: 'course')]
    public ?string $selectedCourse = null;

    #[Url(as: 'year')]
    public ?string $selectedYear = null;

    #[Url(as: 'section')]
    public ?string $selectedSection = null;

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.student-navigation')->viewData(fn (): array => $this->navigationData()),
            $this->getTabsContentComponent(),
            RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE),
            EmbeddedTable::make(),
            RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER),
        ]);
    }

    protected function getTableQuery(): Builder
    {
        return $this->queryForGroup($this->selectedCourse, $this->selectedYear, $this->selectedSection);
    }

    protected function studentRelationship(): ?string
    {
        return null;
    }

    protected function navigationDescription(): ?string
    {
        return null;
    }

    protected function groupParameters(): array
    {
        return array_filter([
            'course' => $this->selectedCourse,
            'year' => $this->selectedYear,
            'section' => $this->selectedSection,
        ], fn (?string $value): bool => filled($value));
    }

    private function queryForGroup(?string $course, ?string $year, ?string $section): Builder
    {
        $query = static::getResource()::getEloquentQuery();

        if (blank($course) && blank($year) && blank($section)) {
            return $query;
        }

        $relationship = $this->studentRelationship();

        if ($relationship === null) {
            return $query->inAcademicGroup($course, $year, $section);
        }

        return $query->whereHas($relationship, fn (Builder $students) => $students->inAcademicGroup($course, $year, $section));
    }

    private function navigationData(): array
    {
        $course = $this->selectedCourse;
        $year = $this->selectedYear;
        $section = $this->selectedSection;
        $resource = static::getResource();
        $singularLabel = ucfirst($resource::getModelLabel());
        $pluralLabel = ucfirst($resource::getPluralModelLabel());
        $description = $this->navigationDescription();
        $cards = [];

        if (blank($course)) {
            foreach (StudentEnums::getCourseOptions() as $value => $label) {
                $cards[] = [
                    'label' => $label,
                    'count' => $this->queryForGroup($value, null, null)->count(),
                    'parameters' => ['course' => $value],
                ];
            }
        } elseif (blank($year)) {
            foreach (StudentEnums::getYearLevelOptions() as $value => $label) {
                $cards[] = [
                    'label' => $label,
                    'count' => $this->queryForGroup($course, $value, null)->count(),
                    'parameters' => ['course' => $course, 'year' => $value],
                ];
            }
        } else {
            $sectionCodes = Student::query()
                ->inAcademicGroup($course, $year, null)
                ->distinct()
                ->orderBy('section_code')
                ->pluck('section_code');

            foreach ($sectionCodes as $code) {
                $sectionValue = $code ?? 'unassigned';
                $cards[] = [
                    'label' => $code === null ? 'Unassigned' : 'Section '.$code,
                    'count' => $this->queryForGroup($course, $year, $sectionValue)->count(),
                    'parameters' => ['course' => $course, 'year' => $year, 'section' => $sectionValue],
                ];
            }
        }

        return compact('course', 'year', 'section', 'resource', 'singularLabel', 'pluralLabel', 'description', 'cards');
    }
}
