<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\EditAdminProfile;
use App\Models\User;
use App\Notifications\VerifyPasswordChange;
use App\Support\PasswordChangeVerification;
use Filament\Auth\Notifications\NoticeOfEmailChangeRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccountTest extends TestCase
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

        $this->actingAs($this->admin);
    }

    public function test_the_second_factor_is_always_on_and_cannot_be_switched_off(): void
    {
        $this->assertTrue($this->admin->hasEmailAuthentication());

        $this->admin->toggleEmailAuthentication(false);

        $this->assertTrue($this->admin->fresh()->hasEmailAuthentication());
    }

    public function test_the_owner_can_reach_the_panel_outside_a_local_environment(): void
    {
        // Without this, Filament falls back to "local environment only" and
        // the panel answers 403 in production.
        $this->assertTrue($this->admin->canAccessPanel(filament()->getDefaultPanel()));
    }

    public function test_the_profile_page_loads(): void
    {
        Livewire::test(EditAdminProfile::class)
            ->assertOk()
            ->assertSee('New password')
            ->assertSee('Two-factor authentication');
    }

    public function test_the_code_field_only_appears_once_a_new_password_is_typed(): void
    {
        Livewire::test(EditAdminProfile::class)
            ->assertDontSee('Email confirmation code')
            ->fillForm(['password' => 'a-brand-new-password'])
            ->assertSee('Email confirmation code');
    }

    public function test_the_name_can_be_changed_without_any_confirmation(): void
    {
        Livewire::test(EditAdminProfile::class)
            ->fillForm(['name' => 'Yoga A.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Yoga A.', $this->admin->fresh()->name);
    }

    public function test_changing_the_password_is_refused_without_an_emailed_code(): void
    {
        Livewire::test(EditAdminProfile::class)
            ->fillForm([
                'password' => 'a-brand-new-password',
                'passwordConfirmation' => 'a-brand-new-password',
                'currentPassword' => 'current-password',
            ])
            ->call('save')
            ->assertHasFormErrors(['passwordChangeCode']);

        $this->assertTrue(Hash::check('current-password', $this->admin->fresh()->password));
    }

    public function test_changing_the_password_is_refused_with_the_wrong_code(): void
    {
        PasswordChangeVerification::send($this->admin);

        Livewire::test(EditAdminProfile::class)
            ->fillForm([
                'password' => 'a-brand-new-password',
                'passwordConfirmation' => 'a-brand-new-password',
                'currentPassword' => 'current-password',
                'passwordChangeCode' => '000000',
            ])
            ->call('save')
            ->assertHasFormErrors(['passwordChangeCode']);

        $this->assertTrue(Hash::check('current-password', $this->admin->fresh()->password));
    }

    public function test_the_code_is_emailed_to_the_account_address(): void
    {
        Notification::fake();

        Livewire::test(EditAdminProfile::class)->call('sendPasswordChangeCode');

        Notification::assertSentTo($this->admin, VerifyPasswordChange::class);
    }

    public function test_the_password_changes_once_the_code_is_given(): void
    {
        $code = $this->captureCode();

        Livewire::test(EditAdminProfile::class)
            ->fillForm([
                'password' => 'a-brand-new-password',
                'passwordConfirmation' => 'a-brand-new-password',
                'currentPassword' => 'current-password',
                'passwordChangeCode' => $code,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('a-brand-new-password', $this->admin->fresh()->password));
    }

    public function test_a_code_cannot_be_spent_twice(): void
    {
        $code = $this->captureCode();

        $this->assertTrue(PasswordChangeVerification::verify($this->admin, $code));
        $this->assertFalse(PasswordChangeVerification::verify($this->admin, $code));
    }

    public function test_a_code_stops_working_once_it_expires(): void
    {
        $code = $this->captureCode();

        $this->travel(PasswordChangeVerification::EXPIRY_MINUTES + 1)->minutes();

        $this->assertFalse(PasswordChangeVerification::verify($this->admin, $code));
    }

    public function test_codes_stop_being_sent_after_a_few_requests(): void
    {
        Notification::fake();

        $sent = collect(range(1, 5))->map(fn (): bool => PasswordChangeVerification::send($this->admin));

        $this->assertSame(3, $sent->filter()->count());
    }

    public function test_a_new_email_only_takes_effect_once_the_new_address_confirms_it(): void
    {
        Notification::fake();

        Livewire::test(EditAdminProfile::class)
            ->fillForm([
                'email' => 'new-owner@example.com',
                'currentPassword' => 'current-password',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('owner@example.com', $this->admin->fresh()->email);

        // The old address is told what is happening, so a hijacked session
        // cannot quietly walk off with the account.
        Notification::assertSentTo($this->admin, NoticeOfEmailChangeRequest::class);
    }

    public function test_the_break_glass_command_updates_the_account(): void
    {
        $this->artisan('admin:account', [
            '--email' => 'recovered@example.com',
            '--password' => 'recovered-password-1',
        ])->assertSuccessful();

        $admin = $this->admin->fresh();

        $this->assertSame('recovered@example.com', $admin->email);
        $this->assertTrue(Hash::check('recovered-password-1', $admin->password));
    }

    public function test_the_break_glass_command_refuses_a_weak_password(): void
    {
        $this->artisan('admin:account', ['--password' => 'short'])->assertFailed();

        $this->assertTrue(Hash::check('current-password', $this->admin->fresh()->password));
    }

    /**
     * Send a real code and read it back out of the notification.
     */
    private function captureCode(): string
    {
        Notification::fake();

        PasswordChangeVerification::send($this->admin);

        $code = null;

        Notification::assertSentTo(
            $this->admin,
            VerifyPasswordChange::class,
            function (VerifyPasswordChange $notification) use (&$code): bool {
                $code = $notification->code;

                return true;
            },
        );

        return (string) $code;
    }
}
