<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\RobotLogin;
use App\Models\User;
use App\Notifications\VerifySignInCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'owner@example.com',
            'password' => 'current-password',
        ]);
    }

    public function test_the_sign_in_screen_renders_the_robot(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('data-robot-scene', escape: false)
            // The fields carry the hooks the robot script watches for; without
            // them it has nothing to react to.
            ->assertSee('data-robot-field="email"', escape: false)
            ->assertSee('data-robot-field="password"', escape: false);
    }

    public function test_the_scene_is_the_livewire_root_element(): void
    {
        // Livewire adopts the first element in the view as the component root.
        // If anything renders above the scene — an asset tag, a stray comment
        // node — that gets adopted instead, and every re-render morphs it while
        // the page on screen never changes.
        $html = ltrim(Livewire::test(RobotLogin::class)->html());

        $this->assertStringStartsWith('<div', $html);
        $this->assertStringContainsString('robot-scene', $html);
    }

    public function test_the_code_form_actually_appears_after_a_correct_password(): void
    {
        Notification::fake();

        $login = Livewire::test(RobotLogin::class);

        $login->assertDontSee('multiFactorChallengeForm', escape: false);

        $login->fillForm(['email' => 'owner@example.com', 'password' => 'current-password'])
            ->call('authenticate')
            // Asserting on the rendered markup, not just the property: the
            // property was set correctly even when the form never reached the
            // screen.
            ->assertSee('multiFactorChallengeForm', escape: false);
    }

    public function test_the_right_password_alone_does_not_sign_you_in(): void
    {
        Notification::fake();

        $login = $this->submitCredentials();

        $this->assertGuest();
        $this->assertNotNull($login->get('userUndertakingMultiFactorAuthentication'));

        Notification::assertSentTo($this->admin, VerifySignInCode::class);
    }

    public function test_a_wrong_password_never_reaches_the_code_step(): void
    {
        Notification::fake();

        Livewire::test(RobotLogin::class)
            ->fillForm([
                'email' => 'owner@example.com',
                'password' => 'not-the-password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors();

        $this->assertGuest();

        // No code goes out for a failed password, so the mailbox cannot be used
        // to probe whether an address exists.
        Notification::assertNothingSent();
    }

    public function test_the_wrong_code_leaves_you_signed_out(): void
    {
        Notification::fake();

        $this->submitCredentials()
            ->fillForm(['email_code.code' => '000000'], 'multiFactorChallengeForm')
            ->call('authenticate')
            ->assertHasFormErrors(['email_code.code'], 'multiFactorChallengeForm');

        $this->assertGuest();
    }

    public function test_the_emailed_code_completes_the_sign_in(): void
    {
        Notification::fake();

        $login = $this->submitCredentials();

        $login->fillForm(['email_code.code' => $this->sentCode()], 'multiFactorChallengeForm')
            ->call('authenticate');

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_a_code_cannot_be_replayed_for_a_second_sign_in(): void
    {
        Notification::fake();

        $this->submitCredentials()
            ->fillForm(['email_code.code' => $code = $this->sentCode()], 'multiFactorChallengeForm')
            ->call('authenticate');

        $this->assertAuthenticatedAs($this->admin);

        $this->app['auth']->guard()->logout();

        $this->submitCredentials()
            ->fillForm(['email_code.code' => $code], 'multiFactorChallengeForm')
            ->call('authenticate')
            ->assertHasFormErrors(['email_code.code'], 'multiFactorChallengeForm');

        $this->assertGuest();
    }

    public function test_the_sign_in_code_is_never_left_sitting_in_a_queue(): void
    {
        // Deliberately no Notification::fake() here — faking would bypass the
        // queue and hide the very thing this test is about. Queued behind a
        // worker that may not be running, the code never arrives, and the
        // login screen becomes impassable for everyone.
        config(['queue.default' => 'database']);

        $this->submitCredentials();

        $this->assertSame(0, DB::table('jobs')->count(), 'The sign-in code was queued instead of sent.');
    }

    private function submitCredentials(): Testable
    {
        return Livewire::test(RobotLogin::class)
            ->fillForm([
                'email' => 'owner@example.com',
                'password' => 'current-password',
            ])
            ->call('authenticate');
    }

    /**
     * Read the code out of the message that was just sent.
     */
    private function sentCode(): string
    {
        $code = null;

        Notification::assertSentTo(
            $this->admin,
            VerifySignInCode::class,
            function (VerifySignInCode $notification) use (&$code): bool {
                $code = $notification->code;

                return true;
            },
        );

        return (string) $code;
    }
}
