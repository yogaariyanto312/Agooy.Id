<?php

namespace App\Support;

use App\Models\Document;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VisitorTracker
{
    /**
     * Crawlers, previewers, and uptime pingers. They hit the public API far
     * more often than people do, so they'd drown out the real numbers.
     */
    private const BOT_SIGNATURES = [
        'bot', 'crawl', 'spider', 'slurp', 'facebookexternalhit', 'embedly',
        'preview', 'curl', 'wget', 'python-requests', 'okhttp', 'headless',
        'lighthouse', 'pingdom', 'uptime', 'monitor', 'scraper', 'postman',
    ];

    /**
     * Log one visitor event, ignoring repeats from the same visitor inside the
     * throttle window so a page refresh isn't counted as a new person.
     *
     * @param  Document|null  $document  The document the event is about, for
     *                                   per-document events. Also scopes the
     *                                   throttle, so opening two documents in a
     *                                   row counts as two opens.
     * @return bool Whether the event was actually recorded.
     */
    public static function record(
        string $type,
        Request $request,
        int $throttleMinutes = 30,
        ?Document $document = null,
    ): bool {
        if (static::isBot($request->userAgent())) {
            return false;
        }

        $visitorHash = static::visitorHash($request);

        if ($throttleMinutes > 0 && ! Cache::add(
            "visitor-log:{$type}:{$document?->getKey()}:{$visitorHash}",
            true,
            now()->addMinutes($throttleMinutes),
        )) {
            return false;
        }

        VisitorLog::query()->create([
            'type' => $type,
            'document_id' => $document?->getKey(),
            'visitor_hash' => $visitorHash,
            'referrer' => Str::limit((string) $request->headers->get('referer'), 250) ?: null,
            'user_agent' => Str::limit((string) $request->userAgent(), 500) ?: null,
        ]);

        return true;
    }

    /**
     * A stable, non-reversible id for a visitor. The raw IP is never stored —
     * the hash only has to be good enough to tell two visitors apart.
     */
    public static function visitorHash(Request $request): string
    {
        return hash('sha256', implode('|', [
            $request->ip() ?? 'unknown',
            $request->userAgent() ?? 'unknown',
            config('app.key'),
        ]));
    }

    private static function isBot(?string $userAgent): bool
    {
        if (blank($userAgent)) {
            return true;
        }

        return Str::contains(Str::lower($userAgent), self::BOT_SIGNATURES);
    }
}
