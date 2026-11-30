<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

/**
 * The sign-in page, wearing the robot.
 *
 * Only the presentation changes: this extends Filament's own Login page, so
 * the rate limiting, the timing-boxed credential check and the emailed
 * second-factor challenge all still run exactly as before.
 */
class RobotLogin extends Login
{
    protected string $view = 'filament.pages.auth.robot-login';

    protected function getEmailFormComponent(): Component
    {
        /** @var TextInput $component */
        $component = parent::getEmailFormComponent();

        return $component
            ->placeholder('you@example.com')
            // Tagged so the robot script can find the field without depending
            // on the ids Filament generates.
            ->extraInputAttributes(['data-robot-field' => 'email']);
    }

    protected function getPasswordFormComponent(): Component
    {
        /** @var TextInput $component */
        $component = parent::getPasswordFormComponent();

        return $component
            ->placeholder('Super secret password')
            ->extraInputAttributes(['data-robot-field' => 'password']);
    }
}
