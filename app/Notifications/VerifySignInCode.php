<?php

namespace App\Notifications;

use Filament\Auth\MultiFactor\Email\Notifications\VerifyEmailAuthentication;

/**
 * Filament's sign-in code notification, delivered immediately.
 *
 * The stock notification is queued. On a database queue with no worker running
 * that means the code is written to the jobs table and never sent — and since
 * the code is the only way past the login screen, nobody can get in at all. A
 * six-digit code the user is actively waiting for has nothing to gain from
 * being queued, so it goes out on the request that asked for it.
 */
class VerifySignInCode extends VerifyEmailAuthentication
{
    /**
     * @return array<string, string>
     */
    public function viaConnections(): array
    {
        return ['mail' => 'sync'];
    }
}
