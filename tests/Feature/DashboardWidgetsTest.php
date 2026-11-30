<?php

namespace Tests\Feature;

use App\Filament\Widgets\TopDocuments;
use App\Filament\Widgets\VisitorStatsOverview;
use App\Filament\Widgets\VisitorTrendChart;
use App\Models\Document;
use App\Models\User;
use App\Models\VisitorLog;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardWidgetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_all_three_widgets_are_registered_on_the_admin_dashboard(): void
    {
        $widgets = Filament::getPanel('admin')->getWidgets();

        $this->assertContains(VisitorStatsOverview::class, $widgets);
        $this->assertContains(VisitorTrendChart::class, $widgets);
        $this->assertContains(TopDocuments::class, $widgets);
    }

    public function test_the_stats_widget_renders_visitor_and_document_figures(): void
    {
        $today = CarbonImmutable::now(VisitorLog::reportingTimezone())->startOfDay();
        $cv = Document::factory()->cv()->create();

        VisitorLog::factory()->count(3)->recordedAt($today->addHours(10))->create();
        VisitorLog::factory()->count(2)->documentPageView()->recordedAt($today->addHours(11))->create();
        VisitorLog::factory()->count(4)->documentOpen($cv)->recordedAt($today->addHours(11))->create();
        VisitorLog::factory()->recordedAt($today->subDays(3))->create();

        Livewire::test(VisitorStatsOverview::class)
            ->assertOk()
            ->assertSee('Visitors today')
            ->assertSee('Total visitors')
            ->assertSee('Documents opened');

        $this->assertSame(3, VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW, $today));
        $this->assertSame(4, VisitorLog::countVisitors(VisitorLog::TYPE_PAGE_VIEW));
        $this->assertSame(2, VisitorLog::countVisitors(VisitorLog::TYPE_DOCUMENT_PAGE_VIEW));
        $this->assertSame(4, VisitorLog::countVisitors(VisitorLog::TYPE_DOCUMENT_OPEN, unique: false));
    }

    public function test_the_stats_widget_renders_on_an_empty_database(): void
    {
        Livewire::test(VisitorStatsOverview::class)->assertOk();
    }

    public function test_the_trend_chart_renders_for_each_range_filter(): void
    {
        VisitorLog::factory()->count(2)->create();

        Livewire::test(VisitorTrendChart::class)
            ->assertOk()
            ->set('filter', '7')
            ->assertOk()
            ->set('filter', '90')
            ->assertOk();
    }

    public function test_the_top_documents_widget_ranks_by_opens_and_counts_people_once(): void
    {
        $cv = Document::factory()->cv()->create();
        $certificate = Document::factory()->create(['title' => 'AWS Cloud Practitioner']);
        $reader = str_repeat('c', 64);

        VisitorLog::factory()->count(3)->documentOpen($cv)->create();
        VisitorLog::factory()->count(2)->documentOpen($cv)->fromVisitor($reader)->create();
        VisitorLog::factory()->documentOpen($certificate)->create();

        Livewire::test(TopDocuments::class)
            ->assertOk()
            ->assertSee('Curriculum Vitae')
            ->assertSee('AWS Cloud Practitioner')
            ->assertCanSeeTableRecords([$cv, $certificate], inOrder: true);

        $ranked = Livewire::test(TopDocuments::class)->instance()->getTable()->getRecords();

        $this->assertSame(5, $ranked->firstWhere('id', $cv->id)->opens_count);
        $this->assertSame(4, (int) $ranked->firstWhere('id', $cv->id)->unique_readers_count);
        $this->assertSame(1, $ranked->firstWhere('id', $certificate->id)->opens_count);
    }
}
