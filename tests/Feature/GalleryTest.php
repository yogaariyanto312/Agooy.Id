<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36';

    public function test_the_gallery_is_empty_until_photos_are_added(): void
    {
        // The section removes itself from the page on an empty array, so this
        // is what keeps a bare carousel off the site.
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonCount(0, 'gallery');
    }

    public function test_photos_reach_the_page_in_the_admin_defined_order(): void
    {
        GalleryItem::factory()->create(['title' => 'Second', 'sort_order' => 2]);
        GalleryItem::factory()->create(['title' => 'First', 'sort_order' => 1]);

        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonCount(2, 'gallery')
            ->assertJsonPath('gallery.0.title', 'First')
            ->assertJsonPath('gallery.1.title', 'Second');
    }

    public function test_a_photo_is_served_from_the_public_storage_url(): void
    {
        GalleryItem::factory()->create(['image_path' => 'gallery/esp32.jpg']);

        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonPath('gallery.0.image_url', '/storage/gallery/esp32.jpg');
    }

    public function test_a_photo_without_a_caption_reports_null(): void
    {
        GalleryItem::factory()->create(['caption' => null]);

        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonPath('gallery.0.caption', null);
    }

    public function test_a_caption_is_sanitised_like_every_other_rich_text_field(): void
    {
        GalleryItem::factory()->create(['caption' => '<p>Fine</p><script>alert(1)</script>']);

        $caption = (string) $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->json('gallery.0.caption');

        $this->assertStringContainsString('Fine', $caption);
        $this->assertStringNotContainsString('<script>', $caption);
    }
}
