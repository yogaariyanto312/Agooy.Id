<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_navigation_links_move_between_pages_without_reloading(): void
    {
        // Filament only adds this attribute when the panel is in SPA mode, and
        // without it every menu click is a full document load — which no entry
        // animation can paper over.
        $this->get(route('filament.admin.pages.dashboard'))
            ->assertOk()
            ->assertSee('wire:navigate', escape: false);
    }

    public function test_the_page_transition_styles_are_injected_into_the_panel(): void
    {
        $this->get(route('filament.admin.pages.dashboard'))
            ->assertOk()
            ->assertSee('fi-page-enter', escape: false)
            ->assertSee('prefers-reduced-motion', escape: false);
    }

    public function test_a_resource_page_still_renders_under_spa_mode(): void
    {
        $this->get(route('filament.admin.resources.skills.index'))
            ->assertOk()
            ->assertSee('Skills');
    }
}
