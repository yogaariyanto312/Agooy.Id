<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use SensitiveParameter;

class VerifyPasswordChange extends Notification
{
    use Queueable;

    public function __construct(
        #[SensitiveParameter] public string $code,
        public int $expiryMinutes,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Confirm your password change')
            ->line('Someone asked to change the password on your admin account. Enter this code to confirm it:')
            ->line('**'.$this->code.'**')
            ->line("The code expires in {$this->expiryMinutes} minutes.")
            ->line('If this was not you, do not enter the code — your password has not changed, but you should sign in and change it yourself.');
    }
}
