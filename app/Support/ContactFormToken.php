<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use JsonException;

/**
 * A short-lived, single-use ticket the contact form must present.
 *
 * It raises the cost of automated spam: a bot can no longer POST blindly at
 * the endpoint, it has to fetch a token first, wait like a human would, and
 * fetch a fresh one for every single message. It is not a CAPTCHA — a patient,
 * targeted bot can still play along — but it removes the drive-by traffic that
 * makes up almost all contact form spam.
 */
class ContactFormToken
{
    /** Nobody reads a form and writes a message this fast. */
    private const MIN_AGE_SECONDS = 2;

    /** Long enough to draft a message, short enough to bound token reuse. */
    private const MAX_AGE_SECONDS = 7200;

    private const CACHE_PREFIX = 'contact-token:';

    public static function issue(): string
    {
        return Crypt::encryptString(json_encode([
            'iat' => now()->timestamp,
            'nonce' => Str::random(24),
        ], JSON_THROW_ON_ERROR));
    }

    /**
     * Tokens are encrypted with the app key, so a forged one cannot decrypt;
     * the nonce is burned on first use, so a valid one cannot be replayed.
     */
    public static function isValid(mixed $token): bool
    {
        if (! is_string($token) || $token === '') {
            return false;
        }

        try {
            /** @var array{iat?: mixed, nonce?: mixed} $payload */
            $payload = json_decode(Crypt::decryptString($token), true, flags: JSON_THROW_ON_ERROR);
        } catch (DecryptException|JsonException) {
            return false;
        }

        $issuedAt = $payload['iat'] ?? null;
        $nonce = $payload['nonce'] ?? null;

        if (! is_int($issuedAt) || ! is_string($nonce) || $nonce === '') {
            return false;
        }

        $age = now()->timestamp - $issuedAt;

        if ($age < self::MIN_AGE_SECONDS || $age > self::MAX_AGE_SECONDS) {
            return false;
        }

        return Cache::add(self::CACHE_PREFIX.$nonce, true, self::MAX_AGE_SECONDS);
    }
}
