<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Notifications\TemporaryPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;

class TemporaryPasswordNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa il metodo toMail della notifica TemporaryPasswordNotification.
     *
     * @return void
     */
    public function testToMail()
    {
        // Definisce una password temporanea per il test
        $temporaryPassword = 'temporary_password';
        
        // Crea una nuova istanza della notifica con la password temporanea
        $notification = new TemporaryPasswordNotification($temporaryPassword);

        // Crea un oggetto notifiable fittizio per il test
        $notifiable = new class {
            public function routeNotificationForMail()
            {
                return 'test@example.com';
            }
        };

        // Ottiene il messaggio email dalla notifica
        $mailMessage = $notification->toMail($notifiable);

        // Verifica che il messaggio email sia un'istanza di MailMessage
        $this->assertInstanceOf(MailMessage::class, $mailMessage);
        
        // Verifica che il messaggio email contenga la password temporanea
        $this->assertStringContainsString('Your temporary password is: ' . $temporaryPassword, $mailMessage->render());
    }
}
