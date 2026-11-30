<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Support\PasswordChangeVerification;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

class EditAdminProfile extends EditProfile
{
    private const CODE_FIELD = 'passwordChangeCode';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
                $this->getPasswordChangeCodeFormComponent(),
            ]);
    }

    /**
     * Only shown once a new password has been typed — there is nothing to
     * confirm until then.
     */
    protected function getPasswordChangeCodeFormComponent(): Component
    {
        return TextInput::make(self::CODE_FIELD)
            ->label('Email confirmation code')
            ->belowContent('Changing your password needs a code from your inbox as well as your current password.')
            ->numeric()
            ->autocomplete('one-time-code')
            ->required()
            ->visible(fn (Get $get): bool => filled($get('password')))
            ->dehydrated(false)
            ->suffixAction(
                Action::make('sendPasswordChangeCode')
                    ->label('Send code')
                    ->icon('heroicon-m-paper-airplane')
                    ->action(function (): void {
                        $this->sendPasswordChangeCode();
                    }),
            );
    }

    public function sendPasswordChangeCode(): void
    {
        /** @var User $user */
        $user = $this->getUser();

        if (! PasswordChangeVerification::send($user)) {
            Notification::make()
                ->title('Too many codes requested')
                ->body('Please wait a few minutes before asking for another one.')
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Code sent')
            ->body("Check {$user->email} for a 6-digit code. It expires in ".PasswordChangeVerification::EXPIRY_MINUTES.' minutes.')
            ->success()
            ->send();
    }

    /**
     * Runs after the rest of the form has validated, so a mistyped confirmation
     * elsewhere does not burn the code the person just received.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(#[SensitiveParameter] array $data): array
    {
        if (array_key_exists('password', $data)) {
            $this->assertPasswordChangeIsConfirmed();
        }

        return parent::mutateFormDataBeforeSave($data);
    }

    private function assertPasswordChangeIsConfirmed(): void
    {
        /** @var User $user */
        $user = $this->getUser();

        $code = $this->data[self::CODE_FIELD] ?? null;

        if (PasswordChangeVerification::verify($user, is_string($code) ? $code : null)) {
            $this->data[self::CODE_FIELD] = null;

            return;
        }

        // Keyed by the field's full state path so Filament shows the message
        // on the input rather than at the top of the page.
        throw ValidationException::withMessages([
            'data.'.self::CODE_FIELD => 'That code is wrong or has expired. Send yourself a new one.',
        ]);
    }
}
