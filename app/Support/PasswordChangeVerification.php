<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\VerifyPasswordChange;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use SensitiveParameter;

/**
 * A second factor for changing the account password.
 *
 * Knowing the current password is not enough on its own — a borrowed laptop
 * with a live session, or a password lifted from somewhere else, would be. The
 * emailed code proves the person at the keyboard still controls the mailbox.
 *
 * Deliberately separate from the sign-in code: a code issued to get past the
 * login screen should not be spendable on changing the password.
 */
class PasswordChangeVerification
{
    public const EXPIRY_MINUTES = 10;

    private const MAX_SENDS_PER_WINDOW = 3;

    private const SEND_WINDOW_SECONDS = 600;

    /**
     * @return bool Whether a code was sent, or false if too many were asked for.
     */
    public static function send(User $user): bool
    {
        $rateLimitingKey = 'password-change-verification:'.$user->getKey();

        if (RateLimiter::tooManyAttempts($rateLimitingKey, self::MAX_SENDS_PER_WINDOW)) {
            return false;
        }

        RateLimiter::hit($rateLimitingKey, self::SEND_WINDOW_SECONDS);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Hashed, so a leaked session store still does not hand over a usable
        // code, and scoped to the user it was issued for.
        session()->put(self::codeKey($user), Hash::make($code));
        session()->put(self::expiryKey($user), now()->addMinutes(self::EXPIRY_MINUTES));

        $user->notify(new VerifyPasswordChange($code, self::EXPIRY_MINUTES));

        return true;
    }

    /**
     * A correct code is spent immediately, so it cannot be replayed.
     */
    public static function verify(User $user, #[SensitiveParameter] ?string $code): bool
    {
        if (blank($code)) {
            return false;
        }

        $codeHash = session(self::codeKey($user));
        $expiresAt = session(self::expiryKey($user));

        if (blank($codeHash) || blank($expiresAt) || now()->greaterThan($expiresAt)) {
            return false;
        }

        if (! Hash::check($code, $codeHash)) {
            return false;
        }

        self::forget($user);

        return true;
    }

    public static function forget(User $user): void
    {
        session()->forget([self::codeKey($user), self::expiryKey($user)]);
    }

    private static function codeKey(User $user): string
    {
        return 'password_change_code:'.$user->getKey();
    }

    private static function expiryKey(User $user): string
    {
        return 'password_change_code_expires_at:'.$user->getKey();
    }
}
