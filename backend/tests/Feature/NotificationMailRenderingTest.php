<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\ContactRequest;
use App\Models\Order;
use App\Models\User;
use App\Notifications\AdminContactRequestCreatedNotification;
use App\Notifications\AdminManualNotification;
use App\Notifications\AdminOrderCreatedNotification;
use App\Notifications\AdminPaymentStatusUpdatedNotification;
use App\Notifications\ClientResetPasswordNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Notifications\Channels\MailChannel;
use Tests\TestCase;

class NotificationMailRenderingTest extends TestCase
{
    public function test_outgoing_frilo_notifications_have_branded_french_html_and_plain_text(): void
    {
        config([
            'app.url' => 'https://frilo.example',
            'app.frontend_url' => 'https://frilo.example',
            'mail.default' => 'array',
        ]);
        app()->setLocale('en');

        $user = new User(['name' => 'Alice', 'email' => 'alice@example.test']);
        $order = new Order;
        $order->id = 42;
        $contact = new ContactRequest(['subject' => 'Mon projet']);
        $notifications = [
            [new ClientResetPasswordNotification('jeton-de-test'), 'Réinitialiser mon mot de passe'],
            [new OrderStatusUpdatedNotification($order, OrderStatus::Pending, OrderStatus::Processing), 'Suivre ma commande'],
            [new AdminOrderCreatedNotification($order, true), 'Voir la commande'],
            [new AdminContactRequestCreatedNotification($contact, true), 'Ouvrir le support'],
            [new AdminPaymentStatusUpdatedNotification($order, PaymentStatus::AwaitingPayment, PaymentStatus::Paid, true), 'Voir la commande'],
            [new AdminManualNotification(['title' => 'Information', 'message' => "Bonjour à tous.\n\nVotre site est prêt. <exemple>"], true), null],
        ];

        foreach ($notifications as [$notification, $action]) {
            $email = app(MailChannel::class)->send($user, $notification)->getOriginalMessage();
            $html = $email->getHtmlBody();
            $plain = $email->getTextBody();

            $this->assertStringContainsString('lang="fr"', $html);
            $this->assertStringContainsString('https://frilo.example/brand/frilo-logo-black.png', $html);
            foreach ([$html, $plain] as $body) {
                $this->assertStringContainsString('Bonjour', $body);
                $this->assertStringContainsString('L’équipe FRILO', $body);
                $this->assertStringNotContainsString('Regards,', $body);
                $this->assertStringNotContainsString('If you', $body);
            }
            if ($action !== null) {
                $this->assertStringContainsString($action, $html);
                $this->assertStringContainsString($action, $plain);
                $this->assertStringContainsString('Si le bouton ne fonctionne pas', $plain);
            } else {
                $this->assertStringNotContainsString('Si le bouton ne fonctionne pas', $plain);
                $this->assertStringContainsString('Votre site est prêt.', $html);
                $this->assertStringContainsString('&lt;exemple&gt;', $html);
                $this->assertStringContainsString('<exemple>', $plain);
            }

            if ($notification instanceof ClientResetPasswordNotification) {
                $this->assertStringContainsString('https://frilo.example/reset-password?token=jeton-de-test&email=alice%40example.test', $plain);
            }
        }
    }
}
