<?php

namespace Tests\Feature;

use App\Models\VisitorLog;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorTrackingTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0 Safari/537.36';

    public function test_loading_the_portfolio_records_a_page_view(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])->assertOk();

        $this->assertDatabaseCount('visitor_logs', 1);
        $this->assertDatabaseHas('visitor_logs', ['type' => VisitorLog::TYPE_PAGE_VIEW]);
    }

    public function test_the_same_visitor_is_only_counted_once_per_throttle_window(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])->assertOk();
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])->assertOk();

        $this->assertDatabaseCount('visitor_logs', 1);
    }

    public function test_a_different_visitor_is_counted_separately(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])->assertOk();
        $this->getJson('/api/portfolio', ['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Safari/605.1'])->assertOk();

        $this->assertDatabaseCount('visitor_logs', 2);
    }

    public function test_bot_traffic_is_not_recorded(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->assertOk();

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_the_raw_ip_address_is_never_stored(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])->assertOk();

        $log = VisitorLog::query()->sole();

        $this->assertSame(64, strlen($log->visitor_hash));
        $this->assertStringNotContainsString('127.0.0.1', $log->visitor_hash);
    }

    public function test_daily_totals_fill_quiet_days_with_zero_and_collapse_repeat_visitors(): void
    {
        $today = CarbonImmutable::now(VisitorLog::reportingTimezone())->startOfDay();
        $returningVisitor = str_repeat('a', 64);

        VisitorLog::factory()->fromVisitor($returningVisitor)->recordedAt($today->addHours(9))->create();
        VisitorLog::factory()->fromVisitor($returningVisitor)->recordedAt($today->addHours(20))->create();
        VisitorLog::factory()->recordedAt($today->subDays(2)->addHours(3))->create();

        $totals = VisitorLog::dailyTotals(VisitorLog::TYPE_PAGE_VIEW, 7);

        $this->assertCount(7, $totals);
        $this->assertSame(1, $totals[$today->format('Y-m-d')]);
        $this->assertSame(0, $totals[$today->subDay()->format('Y-m-d')]);
        $this->assertSame(1, $totals[$today->subDays(2)->format('Y-m-d')]);
        $this->assertSame(2, VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW));
        $this->assertSame(3, VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW, unique: false));
    }
}
