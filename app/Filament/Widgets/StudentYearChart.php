<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Widgets\ChartWidget;

class StudentYearChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Students by year level';

    protected ?string $description = 'Number of registered students in each year level';

    protected ?string $maxHeight = '260px';

    protected ?array $options = [
        'plugins' => ['legend' => ['display' => false]],
        'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
    ];

    protected function getData(): array
    {
        $years = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
        $counts = Student::query()->selectRaw('year_level, COUNT(*) as total')
            ->groupBy('year_level')->pluck('total', 'year_level');

        return [
            'datasets' => [[
                'label' => 'Students',
                'data' => array_map(fn (string $year): int => (int) ($counts[$year] ?? 0), $years),
                'backgroundColor' => '#b64860',
                'borderRadius' => 6,
            ]],
            'labels' => $years,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
