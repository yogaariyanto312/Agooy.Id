<?php

namespace Tests\Feature;

use App\Filament\Resources\Experiences\Pages\EditExperience;
use App\Filament\Resources\Skills\Pages\EditSkill;
use App\Models\BuildingItem;
use App\Models\Experience;
use App\Models\HighlightItem;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RichTextTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36';

    public function test_bold_italic_and_alignment_reach_the_browser(): void
    {
        $this->skill('<p style="text-align: center"><strong>Bold</strong> and <em>italic</em></p>');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('<strong>Bold</strong>', $description);
        $this->assertStringContainsString('<em>italic</em>', $description);
        $this->assertStringContainsString('text-align: center', $description);
    }

    public function test_highlighted_text_reaches_the_browser(): void
    {
        $this->skill('<p><mark>highlighted</mark></p>');

        $this->assertStringContainsString('<mark>highlighted</mark>', $this->fetchDescription());
    }

    public function test_content_pasted_from_a_word_processor_survives(): void
    {
        // The toolbar has no heading or image button, but pasting brings both
        // in — they are styled rather than dropped, so a paste never leaves a
        // card looking broken.
        $this->skill('<h2>Pasted heading</h2><p><img src="/storage/skills/diagram.png" alt="Diagram"></p>');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('<h2>Pasted heading</h2>', $description);
        $this->assertStringContainsString('src="/storage/skills/diagram.png"', $description);
    }

    public function test_lists_and_links_reach_the_browser(): void
    {
        $this->skill('<ul><li>One</li></ul><p><a href="https://example.com">A link</a></p>');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('<li>One</li>', $description);
        $this->assertStringContainsString('href="https://example.com"', $description);
    }

    public function test_a_script_tag_never_reaches_the_browser(): void
    {
        // The editor's value travels over Livewire, so a tampered request can
        // put anything in this column. The API is the last gate before it
        // becomes markup on the public page.
        $this->skill('<p>Fine</p><script>alert(1)</script>');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('Fine', $description);
        $this->assertStringNotContainsString('<script>', $description);
        $this->assertStringNotContainsString('alert(1)', $description);
    }

    public function test_an_inline_event_handler_never_reaches_the_browser(): void
    {
        $this->skill('<p onmouseover="steal()">Hover me</p><img src="x" onerror="steal()">');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('Hover me', $description);
        $this->assertStringNotContainsString('onmouseover', $description);
        $this->assertStringNotContainsString('onerror', $description);
        $this->assertStringNotContainsString('steal()', $description);
    }

    public function test_a_javascript_url_never_reaches_the_browser(): void
    {
        $this->skill('<p><a href="javascript:steal()">Click</a></p>');

        $description = $this->fetchDescription();

        $this->assertStringNotContainsString('javascript:', $description);
    }

    public function test_an_iframe_never_reaches_the_browser(): void
    {
        $this->skill('<p>Text</p><iframe src="https://evil.example"></iframe>');

        $description = $this->fetchDescription();

        $this->assertStringContainsString('Text', $description);
        $this->assertStringNotContainsString('<iframe', $description);
    }

    /**
     * Every description field in the panel is rich text, so every one of them
     * has to be sanitised on the way out — a single missed resource is a
     * stored-XSS hole on the public page.
     */
    public function test_every_description_in_the_payload_is_sanitised(): void
    {
        $payload = '<p>Fine</p><script>alert(1)</script>';

        $this->skill($payload);

        Experience::query()->create([
            'title' => 'QC Engineer', 'organization' => 'Acme', 'period_label' => '2023',
            'description' => $payload, 'sort_order' => 1,
        ]);
        Project::query()->create([
            'title' => 'A project', 'description' => $payload,
            'status_label' => 'Live', 'is_live' => true, 'tags' => ['php'], 'sort_order' => 1,
        ]);
        BuildingItem::query()->create([
            'title' => 'A build', 'description' => $payload, 'icon' => 'solar:rocket-bold',
            'progress_percent' => 40, 'sort_order' => 1,
        ]);
        HighlightItem::query()->create([
            'category' => 'open_source', 'title' => 'A repo', 'description' => $payload, 'sort_order' => 1,
        ]);

        $payloadJson = $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->json();

        $descriptions = [
            $payloadJson['skills'][0]['description'],
            $payloadJson['experiences'][0]['description'],
            $payloadJson['projects'][0]['description'],
            $payloadJson['building'][0]['description'],
            $payloadJson['highlights']['open_source'][0]['description'],
        ];

        foreach ($descriptions as $index => $description) {
            $this->assertStringContainsString('Fine', $description, "Payload {$index} lost its content.");
            $this->assertStringNotContainsString('<script>', $description, "Payload {$index} was not sanitised.");
        }
    }

    public function test_the_edit_form_renders_its_toolbar(): void
    {
        // Filament only resolves toolbar button names when the field renders,
        // so a typo in the toolbar config would otherwise surface the first
        // time someone opened a skill.
        $skill = $this->skill('<p>Text</p>');

        $this->actingAs(User::factory()->create());

        Livewire::test(EditSkill::class, ['record' => $skill->getRouteKey()])
            ->assertOk()
            ->assertSee('fi-fo-rich-editor', escape: false);

        $experience = Experience::query()->create([
            'title' => 'QC Engineer', 'organization' => 'Acme', 'period_label' => '2023',
            'description' => '<p>Text</p>', 'sort_order' => 1,
        ]);

        Livewire::test(EditExperience::class, ['record' => $experience->getRouteKey()])
            ->assertOk()
            ->assertSee('fi-fo-rich-editor', escape: false);
    }

    private function skill(string $description): Skill
    {
        return Skill::query()->create([
            'icon' => 'solar:code-square-bold-duotone',
            'title' => 'Web Development',
            'meta' => '2 yrs',
            'description' => $description,
            'sort_order' => 1,
        ]);
    }

    private function fetchDescription(): string
    {
        return (string) $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->json('skills.0.description');
    }
}
