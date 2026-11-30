<?php

namespace App\Filament\Auth;

use App\Notifications\VerifySignInCode;
use Filament\Actions\Action;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;

class MandatoryEmailAuthentication extends EmailAuthentication
{
    /**
     * Sent on the spot rather than queued — see {@see VerifySignInCode}.
     */
    public function getCodeNotification(): string
    {
        return VerifySignInCode::class;
    }

    /**
     * Filament normally offers "set up" and "disable" buttons here. This panel
     * has neither: the second factor is always on for every account, so the
     * profile page shows its status and nothing to press.
     *
     * @return array<Action>
     */
    public function getActions(): array
    {
        return [];
    }
}
