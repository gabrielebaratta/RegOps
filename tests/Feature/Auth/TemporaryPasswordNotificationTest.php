<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Notifications\TemporaryPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;

class TemporaryPasswordNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function testToMail()
    {
        $temporaryPassword = 'temporary_password';
        $notification = new TemporaryPasswordNotification($temporaryPassword);

        $notifiable = new class {
            public function routeNotificationForMail()
            {
                return 'test@example.com';
            }
        };

        $mailMessage = $notification->toMail($notifiable);

        $this->assertInstanceOf(MailMessage::class, $mailMessage);
        $this->assertStringContainsString('Your temporary password is: ' . $temporaryPassword, $mailMessage->render());
    }
}
