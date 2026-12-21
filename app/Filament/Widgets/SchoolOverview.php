<?php

namespace App\Filament\Widgets;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Students', Student::count())
                ->icon(Heroicon::OutlinedAcademicCap)
                ->description('Registered students')
                ->url(route('filament.admin.resources.students.index')),
            Stat::make('Subjects', Subject::count())
                ->icon(Heroicon::OutlinedBookOpen)
                ->description('Available subjects')
                ->url(route('filament.admin.resources.subjects.index')),
            Stat::make('Grades', Grade::count())
                ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                ->description('Recorded grades')
                ->url(route('filament.admin.resources.grades.index')),
            Stat::make('Users', User::count())
                ->icon(Heroicon::OutlinedUsers)
                ->description('Admin accounts')
                ->url(route('filament.admin.resources.users.index')),
        ];
    }
}
