<?php

namespace App\Filament\Widgets;

use App\Models\VisitorLog;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

class VisitorTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Visitors & document opens';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public ?string $filter = '30';

    /**
     * @return array<string, string>
     */
    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 days',
            '30' => 'Last 30 days',
            '90' => 'Last 90 days',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $days = (int) ($this->filter ?? 30);

        $visitors = VisitorLog::dailyTotals(VisitorLog::TYPE_PAGE_VIEW, $days);
        $documentOpens = VisitorLog::dailyTotals(VisitorLog::TYPE_DOCUMENT_OPEN, $days, unique: false);

        return [
            'datasets' => [
                [
                    'label' => 'Visitors',
                    'data' => array_values($visitors),
                    'borderColor' => '#22d3ee',
                    'backgroundColor' => 'rgba(34, 211, 238, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Document opens',
                    'data' => array_values($documentOpens),
                    'borderColor' => '#a3e635',
                    'backgroundColor' => 'rgba(163, 230, 53, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => array_map(
                fn (string $date): string => CarbonImmutable::parse($date)->format('j M'),
                array_keys($visitors),
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
