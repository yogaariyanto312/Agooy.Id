<?php

namespace App\Filament\Widgets;

use App\Models\VisitorLog;
use Carbon\CarbonImmutable;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisitorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Audience';

    protected ?string $description = 'Unique visitors are counted once per person per 30 minutes; bots are ignored.';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $today = CarbonImmutable::now(VisitorLog::reportingTimezone())->startOfDay();
        $startOfMonth = $today->startOfMonth();

        $visitorsToday = VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW, $today);
        $visitorsYesterday = VisitorLog::countVisitors(
            VisitorLog::TYPE_PAGE_VIEW,
            $today->subDay(),
            $today->subSecond(),
        );

        $visitorsThisMonth = VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW, $startOfMonth);
        $visitorsLastMonth = VisitorLog::countVisitors(
            VisitorLog::TYPE_PAGE_VIEW,
            $startOfMonth->subMonthNoOverflow(),
            $startOfMonth->subSecond(),
        );

        $documentPageVisits = VisitorLog::countVisitors(VisitorLog::TYPE_DOCUMENT_PAGE_VIEW);
        $documentOpens = VisitorLog::countVisitors(VisitorLog::TYPE_DOCUMENT_OPEN, unique: false);

        return [
            Stat::make('Visitors today', $visitorsToday)
                ->description($this->comparisonLabel($visitorsToday, $visitorsYesterday, 'yesterday'))
                ->descriptionIcon($this->trendIcon($visitorsToday, $visitorsYesterday))
                ->descriptionColor($this->trendColor($visitorsToday, $visitorsYesterday))
                ->chart(array_values(VisitorLog::dailyTotals(VisitorLog::TYPE_PAGE_VIEW, 7)))
                ->chartColor($this->trendColor($visitorsToday, $visitorsYesterday))
                ->icon(Heroicon::OutlinedUsers),

            Stat::make('Visitors this month', $visitorsThisMonth)
                ->description($this->comparisonLabel($visitorsThisMonth, $visitorsLastMonth, 'last month'))
                ->descriptionIcon($this->trendIcon($visitorsThisMonth, $visitorsLastMonth))
                ->descriptionColor($this->trendColor($visitorsThisMonth, $visitorsLastMonth))
                ->icon(Heroicon::OutlinedCalendarDays),

            Stat::make('Total visitors', VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW))
                ->description(number_format(
                    VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW, unique: false)
                ).' visits all time')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->icon(Heroicon::OutlinedGlobeAlt),

            Stat::make('Documents opened', $documentOpens)
                ->description(number_format($documentPageVisits).' people opened the documents page')
                ->descriptionIcon(Heroicon::OutlinedDocumentText)
                ->chart(array_values(VisitorLog::dailyTotals(VisitorLog::TYPE_DOCUMENT_OPEN, 7, unique: false)))
                ->chartColor('success')
                ->icon(Heroicon::OutlinedFolderOpen),
        ];
    }

    private function comparisonLabel(int $current, int $previous, string $period): string
    {
        $difference = $current - $previous;

        if ($difference === 0) {
            return "Same as {$period} ({$previous})";
        }

        return sprintf('%s%d vs %s (%d)', $difference > 0 ? '+' : '', $difference, $period, $previous);
    }

    private function trendIcon(int $current, int $previous): Heroicon
    {
        return match (true) {
            $current > $previous => Heroicon::OutlinedArrowTrendingUp,
            $current < $previous => Heroicon::OutlinedArrowTrendingDown,
            default => Heroicon::OutlinedMinus,
        };
    }

    private function trendColor(int $current, int $previous): string
    {
        return match (true) {
            $current > $previous => 'success',
            $current < $previous => 'danger',
            default => 'gray',
        };
    }
}
