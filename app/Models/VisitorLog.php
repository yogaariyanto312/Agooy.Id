<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\VisitorLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorLog extends Model
{
    /** @use HasFactory<VisitorLogFactory> */
    use HasFactory;

    /** Someone landed on the portfolio itself. */
    public const TYPE_PAGE_VIEW = 'page_view';

    /** Someone opened the public documents page. */
    public const TYPE_DOCUMENT_PAGE_VIEW = 'document_page_view';

    /** Someone opened one specific document. */
    public const TYPE_DOCUMENT_OPEN = 'document_open';

    protected $fillable = [
        'type',
        'document_id',
        'visitor_hash',
        'referrer',
        'user_agent',
    ];

    /**
     * @return BelongsTo<Document, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * @param  Builder<VisitorLog>  $query
     * @return Builder<VisitorLog>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Rows are stored in UTC; dashboard figures are bucketed into days using
     * this timezone so "today" matches the panel owner's day, not UTC's.
     */
    public static function reportingTimezone(): string
    {
        return config('app.reporting_timezone', config('app.timezone'));
    }

    /**
     * Count visitors of a type within an optional window.
     *
     * Unique counting collapses repeat hits from the same visitor into one.
     */
    public static function countVisitors(
        string $type,
        ?CarbonImmutable $from = null,
        ?CarbonImmutable $until = null,
        bool $unique = true,
    ): int {
        $query = static::query()
            ->ofType($type)
            ->when($from, fn (Builder $query): Builder => $query->where('created_at', '>=', $from->utc()))
            ->when($until, fn (Builder $query): Builder => $query->where('created_at', '<=', $until->utc()));

        return $unique
            ? $query->distinct()->count('visitor_hash')
            : $query->count();
    }

    /**
     * Per-day totals for the last N days (oldest first), keyed by Y-m-d in the
     * reporting timezone. Days without traffic are present with a zero.
     *
     * @return array<string, int>
     */
    public static function dailyTotals(string $type, int $days, bool $unique = true): array
    {
        $timezone = static::reportingTimezone();
        $today = CarbonImmutable::now($timezone)->startOfDay();
        $start = $today->subDays($days - 1);

        $totals = [];

        for ($day = $start; $day->lessThanOrEqualTo($today); $day = $day->addDay()) {
            $totals[$day->format('Y-m-d')] = 0;
        }

        /** @var array<string, array<string, true>> $seen */
        $seen = [];

        static::query()
            ->ofType($type)
            ->where('created_at', '>=', $start->utc())
            ->orderBy('created_at')
            ->get(['visitor_hash', 'created_at'])
            ->each(function (self $log) use (&$totals, &$seen, $timezone, $unique): void {
                $day = $log->created_at->setTimezone($timezone)->format('Y-m-d');

                if (! array_key_exists($day, $totals)) {
                    return;
                }

                if ($unique) {
                    if (isset($seen[$day][$log->visitor_hash])) {
                        return;
                    }

                    $seen[$day][$log->visitor_hash] = true;
                }

                $totals[$day]++;
            });

        return $totals;
    }
}
