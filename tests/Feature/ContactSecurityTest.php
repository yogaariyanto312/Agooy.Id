<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Tests\TestCase;

class ContactSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0 Safari/537.36';

    public function test_a_valid_message_is_stored(): void
    {
        $this->submit()->assertCreated();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Rina Hartono',
            'email' => 'rina@example.com',
            'is_read' => false,
        ]);
    }

    public function test_the_sender_is_fingerprinted_without_storing_their_ip(): void
    {
        $this->submit()->assertCreated();

        $message = ContactMessage::query()->sole();

        $this->assertSame(64, strlen((string) $message->ip_hash));
        $this->assertStringNotContainsString('127.0.0.1', (string) $message->ip_hash);
        $this->assertSame(self::BROWSER_AGENT, $message->user_agent);
    }

    public function test_two_messages_from_one_sender_share_a_fingerprint(): void
    {
        [$first, $second] = $this->issueTokens(2);

        $this->submit(token: $first)->assertCreated();
        $this->submit(['email' => 'rina.work@example.com'], token: $second)->assertCreated();

        $this->assertCount(1, ContactMessage::query()->distinct()->pluck('ip_hash'));
    }

    public function test_a_submission_without_a_form_token_is_rejected(): void
    {
        $this->postJson('/api/contact', $this->payload(), ['User-Agent' => self::BROWSER_AGENT])
            ->assertStatus(422)
            ->assertJsonValidationErrors('form_token');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_a_forged_form_token_is_rejected(): void
    {
        $this->submit(token: 'not-a-real-token')
            ->assertStatus(422)
            ->assertJsonValidationErrors('form_token');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_a_token_cannot_be_replayed(): void
    {
        [$token] = $this->issueTokens(1);

        $this->submit(token: $token)->assertCreated();
        $this->submit(token: $token)->assertStatus(422)->assertJsonValidationErrors('form_token');

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_a_token_submitted_instantly_is_rejected(): void
    {
        // No travel(): the token is milliseconds old, which no human manages.
        $token = $this->getJson('/api/contact/token')->json('token');

        $this->submit(token: $token)->assertStatus(422)->assertJsonValidationErrors('form_token');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_a_stale_token_is_rejected(): void
    {
        $token = $this->getJson('/api/contact/token')->json('token');

        $this->travel(3)->hours();

        $this->submit(token: $token)->assertStatus(422)->assertJsonValidationErrors('form_token');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_the_honeypot_answers_like_a_success_but_stores_nothing(): void
    {
        $this->postJson('/api/contact', [
            ...$this->payload(),
            '_gotcha' => 'i am a bot',
        ], ['User-Agent' => self::BROWSER_AGENT])->assertCreated();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_the_endpoint_is_rate_limited(): void
    {
        $tokens = $this->issueTokens(6);

        foreach (array_slice($tokens, 0, 5) as $token) {
            $this->submit(token: $token)->assertCreated();
        }

        $this->submit(token: $tokens[5])->assertStatus(429);

        $this->assertDatabaseCount('contact_messages', 5);
    }

    public function test_an_oversized_body_is_rejected_before_anything_else_runs(): void
    {
        $this->postJson('/api/contact', [
            ...$this->payload(),
            'message' => str_repeat('a', 40_000),
        ], ['User-Agent' => self::BROWSER_AGENT])->assertStatus(413);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_a_name_containing_a_link_is_rejected(): void
    {
        $this->submit(['name' => 'Cheap pills https://spam.example'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_a_name_spanning_several_lines_is_rejected(): void
    {
        $this->submit(['name' => "Rina\r\nBcc: victim@example.com"])
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_a_message_stuffed_with_links_is_rejected(): void
    {
        $this->submit(['message' => 'Buy now https://a.example https://b.example https://c.example www.d.example'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');
    }

    public function test_a_message_may_still_carry_a_couple_of_links(): void
    {
        $this->submit(['message' => 'Here is my brief https://a.example and my site https://b.example, thanks!'])
            ->assertCreated();
    }

    public function test_an_invalid_email_is_rejected(): void
    {
        $this->submit(['email' => 'rina[at]example.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_a_one_word_message_is_rejected(): void
    {
        $this->submit(['message' => 'hi'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');
    }

    public function test_the_read_flag_cannot_be_set_from_the_public_endpoint(): void
    {
        $this->submit(['is_read' => true])->assertCreated();

        $this->assertFalse(ContactMessage::query()->sole()->is_read);
    }

    public function test_a_script_tag_in_a_message_is_stored_verbatim(): void
    {
        $payload = 'Hello <script>alert(1)</script> please reply';

        $this->submit(['message' => $payload])->assertCreated();

        // Stored exactly as sent: escaping belongs to the renderer, not the
        // database, so the panel never shows a double-escaped mess and never
        // has to guess whether a value was already sanitised.
        $this->assertSame($payload, ContactMessage::query()->sole()->message);
    }

    public function test_the_panel_escapes_a_script_tag_instead_of_running_it(): void
    {
        $message = ContactMessage::query()->create([
            'name' => 'Rina Hartono',
            'email' => 'rina@example.com',
            'message' => 'Hello <script>alert(1)</script> please reply',
        ]);

        $this->actingAs(User::factory()->create());

        $rendered = Livewire::test(EditContactMessage::class, ['record' => $message->getRouteKey()])
            ->assertOk()
            ->html();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $rendered);
        $this->assertStringContainsString('alert(1)', $rendered);
    }

    /**
     * @return array<string, string>
     */
    private function payload(): array
    {
        return [
            'name' => 'Rina Hartono',
            'email' => 'rina@example.com',
            'message' => 'Hello, I would like to talk about a project.',
        ];
    }

    /**
     * Fetch tokens up front, then age them past the minimum in one jump so the
     * rate limiter's window does not move between submissions.
     *
     * @return array<int, string>
     */
    private function issueTokens(int $count): array
    {
        $tokens = [];

        for ($i = 0; $i < $count; $i++) {
            $tokens[] = $this->getJson('/api/contact/token')->json('token');
        }

        $this->travel(3)->seconds();

        return $tokens;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function submit(array $overrides = [], ?string $token = null): TestResponse
    {
        if ($token === null) {
            [$token] = $this->issueTokens(1);
        }

        return $this->postJson('/api/contact', [
            ...$this->payload(),
            ...$overrides,
            'form_token' => $token,
        ], ['User-Agent' => self::BROWSER_AGENT]);
    }
}
