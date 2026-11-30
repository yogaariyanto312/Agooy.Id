<?php

namespace Tests\Feature;

use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_page_carries_the_baseline_headers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('X-XSS-Protection', '0');
    }

    public function test_the_permissions_policy_switches_off_hardware_the_site_never_uses(): void
    {
        $policy = (string) $this->get('/')->headers->get('Permissions-Policy');

        foreach (['camera=()', 'microphone=()', 'geolocation=()', 'payment=()', 'usb=()'] as $directive) {
            $this->assertStringContainsString($directive, $policy);
        }
    }

    public function test_the_public_policy_locks_down_the_dangerous_directives(): void
    {
        $policy = $this->contentSecurityPolicy('/');

        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertStringContainsString("frame-ancestors 'none'", $policy);
        $this->assertStringContainsString("base-uri 'self'", $policy);
        $this->assertStringContainsString("form-action 'self'", $policy);
        $this->assertStringContainsString("default-src 'self'", $policy);
    }

    public function test_the_public_policy_allows_no_inline_or_evaluated_script(): void
    {
        $scriptSrc = $this->scriptSrc('/');

        $this->assertStringContainsString("'nonce-", $scriptSrc);
        $this->assertStringNotContainsString("'unsafe-inline'", $scriptSrc);
        $this->assertStringNotContainsString("'unsafe-eval'", $scriptSrc);
    }

    public function test_the_inline_json_ld_block_carries_the_nonce_from_the_policy(): void
    {
        $response = $this->get('/');

        preg_match("/'nonce-([A-Za-z0-9]+)'/", (string) $response->headers->get('Content-Security-Policy'), $matches);

        $this->assertNotEmpty($matches, 'The policy should carry a nonce.');
        $response->assertSee('nonce="'.$matches[1].'"', escape: false);
    }

    public function test_every_response_gets_its_own_nonce(): void
    {
        $this->assertNotSame(
            $this->contentSecurityPolicy('/'),
            $this->contentSecurityPolicy('/'),
        );
    }

    public function test_the_admin_panel_gets_the_looser_policy_livewire_needs(): void
    {
        $scriptSrc = $this->scriptSrc('/loginadmn/login');

        // Livewire inlines scripts and Alpine evaluates markup expressions, so
        // the panel cannot run under the public page's policy.
        $this->assertStringContainsString("'unsafe-inline'", $scriptSrc);
        $this->assertStringContainsString("'unsafe-eval'", $scriptSrc);
        $this->assertStringContainsString("frame-ancestors 'none'", $this->contentSecurityPolicy('/loginadmn/login'));
    }

    public function test_json_responses_are_marked_nosniff_but_carry_no_policy(): void
    {
        $response = $this->getJson('/api/portfolio');

        $response->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertNull($response->headers->get('Content-Security-Policy'));
    }

    public function test_a_served_document_is_marked_nosniff_but_carries_no_policy(): void
    {
        Storage::fake('public');
        $document = Document::factory()->cv()->create();
        Storage::disk('public')->put($document->file_path, '%PDF-1.4 fake');

        $response = $this->get("/api/documents/{$document->id}");

        $response->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertNull($response->headers->get('Content-Security-Policy'));
    }

    public function test_hsts_is_only_promised_over_https(): void
    {
        $this->assertNull($this->get('http://localhost/')->headers->get('Strict-Transport-Security'));

        $this->get('https://localhost/')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    private function contentSecurityPolicy(string $uri): string
    {
        return (string) $this->get($uri)->headers->get('Content-Security-Policy');
    }

    private function scriptSrc(string $uri): string
    {
        preg_match('/script-src([^;]+)/', $this->contentSecurityPolicy($uri), $matches);

        $this->assertNotEmpty($matches, "No script-src directive on {$uri}.");

        return $matches[1];
    }
}
