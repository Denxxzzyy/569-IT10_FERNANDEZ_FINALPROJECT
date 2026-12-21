<?php

namespace App\Filament\Widgets;

use App\Models\Grade;
use Filament\Widgets\ChartWidget;

class GradeDistributionChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Grade distribution';

    protected ?string $description = 'Recorded grades grouped by score range';

    protected ?string $maxHeight = '260px';

    protected ?array $options = [
        'plugins' => ['legend' => ['display' => false]],
        'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
    ];

    protected function getData(): array
    {
        $bands = ['Below 60', '60-69', '70-79', '80-89', '90-100'];
        $counts = Grade::query()
            ->selectRaw("CASE WHEN grade >= 90 THEN '90-100' WHEN grade >= 80 THEN '80-89' WHEN grade >= 70 THEN '70-79' WHEN grade >= 60 THEN '60-69' ELSE 'Below 60' END as band, COUNT(*) as total")
            ->groupBy('band')
            ->pluck('total', 'band');

        return [
            'datasets' => [[
                'label' => 'Grades',
                'data' => array_map(fn (string $band): int => (int) ($counts[$band] ?? 0), $bands),
                'backgroundColor' => '#aa781d',
                'borderRadius' => 6,
            ]],
            'labels' => $bands,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
