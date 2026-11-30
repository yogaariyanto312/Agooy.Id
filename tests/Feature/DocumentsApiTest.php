<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\VisitorLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentsApiTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0 Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_the_documents_endpoint_groups_by_category_and_records_the_visit(): void
    {
        $this->storedDocument(Document::factory()->cv());
        $this->storedDocument(Document::factory()->coverLetter());
        $this->storedDocument(Document::factory()->state(['title' => 'AWS Cloud Practitioner']));

        $this->getJson('/api/documents', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonCount(1, 'documents.cv')
            ->assertJsonCount(1, 'documents.cover_letter')
            ->assertJsonCount(1, 'documents.certificate')
            ->assertJsonPath('documents.certificate.0.title', 'AWS Cloud Practitioner')
            ->assertJsonPath('owner.name', 'Your Name');

        $this->assertDatabaseCount('visitor_logs', 1);
        $this->assertDatabaseHas('visitor_logs', [
            'type' => VisitorLog::TYPE_DOCUMENT_PAGE_VIEW,
            'document_id' => null,
        ]);
    }

    public function test_documents_are_listed_in_the_admin_defined_order(): void
    {
        $this->storedDocument(Document::factory()->state(['title' => 'Second', 'sort_order' => 2]));
        $this->storedDocument(Document::factory()->state(['title' => 'First', 'sort_order' => 1]));

        $this->getJson('/api/documents', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonPath('documents.certificate.0.title', 'First')
            ->assertJsonPath('documents.certificate.1.title', 'Second');
    }

    public function test_opening_a_document_serves_it_inline_and_records_the_open(): void
    {
        $document = $this->storedDocument(Document::factory()->cv());

        $response = $this->get("/api/documents/{$document->id}", ['User-Agent' => self::BROWSER_AGENT]);

        $response->assertOk();
        $this->assertStringStartsWith('inline', (string) $response->headers->get('content-disposition'));

        $this->assertDatabaseHas('visitor_logs', [
            'type' => VisitorLog::TYPE_DOCUMENT_OPEN,
            'document_id' => $document->id,
        ]);
    }

    public function test_opening_two_documents_counts_as_two_opens(): void
    {
        $cv = $this->storedDocument(Document::factory()->cv());
        $certificate = $this->storedDocument(Document::factory());

        $this->get("/api/documents/{$cv->id}", ['User-Agent' => self::BROWSER_AGENT])->assertOk();
        $this->get("/api/documents/{$certificate->id}", ['User-Agent' => self::BROWSER_AGENT])->assertOk();
        // A second open of the same document within the throttle window is
        // the same read, not a new one.
        $this->get("/api/documents/{$cv->id}", ['User-Agent' => self::BROWSER_AGENT])->assertOk();

        $this->assertSame(2, VisitorLog::countVisitors(VisitorLog::TYPE_DOCUMENT_OPEN, unique: false));
    }

    public function test_opening_a_document_whose_file_is_missing_returns_404(): void
    {
        $document = Document::factory()->create(['file_path' => 'documents/gone.pdf']);

        $this->get("/api/documents/{$document->id}", ['User-Agent' => self::BROWSER_AGENT])
            ->assertNotFound();

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_the_portfolio_payload_says_whether_there_is_anything_to_show(): void
    {
        $this->getJson('/api/portfolio', ['User-Agent' => self::BROWSER_AGENT])
            ->assertOk()
            ->assertJsonPath('has_documents', false);

        $this->storedDocument(Document::factory()->cv());

        $this->getJson('/api/portfolio', ['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Safari/605.1'])
            ->assertOk()
            ->assertJsonPath('has_documents', true);
    }

    /**
     * @param  Factory<Document>  $factory
     */
    private function storedDocument($factory): Document
    {
        $document = $factory->create();

        Storage::disk('public')->put($document->file_path, '%PDF-1.4 fake');

        return $document;
    }
}
