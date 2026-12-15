<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Str;

final class FriloMailMessage extends MailMessage
{
    public function __construct()
    {
        $this->view(['html' => 'mail.frilo.notification', 'text' => 'mail.frilo.notification-text']);
    }

    public function data(): array
    {
        return [
            ...parent::data(),
            'heading' => Str::after($this->subject ?? 'Message de FRILO', 'FRILO — '),
            'logoUrl' => rtrim((string) config('app.frontend_url'), '/').'/brand/frilo-logo-black.png',
        ];
    }
}
