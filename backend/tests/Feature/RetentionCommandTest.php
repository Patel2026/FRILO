<?php

namespace Tests\Feature;

use App\Models\CashEntry;
use App\Models\ContactRequest;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Sector;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetentionCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_expired_closed_unlinked_and_reviewed_contacts_can_be_purged(): void
    {
        $this->freezeTime();
        $cutoff = now()->subMonthsNoOverflow(12);
        $expired = $this->contact($cutoff);
        $unreviewed = $this->contact($cutoff);
        $recent = $this->contact($cutoff->copy()->addSecond());
        $open = $this->contact($cutoff, ['status' => 'in_progress']);
        $linked = $this->contact($cutoff, ['order_reference' => 'ORD-7']);
        $customer = User::factory()->create();
        $sector = Sector::create(['name' => 'Test', 'slug' => 'test']);
        $template = Template::create(['sector_id' => $sector->id, 'name' => 'Test', 'slug' => 'test', 'price' => 35000]);
        $order = Order::create(['user_id' => $customer->id, 'template_id' => $template->id, 'price' => 35000]);
        $payment = PaymentTransaction::create(['order_id' => $order->id, 'amount' => 35000]);
        $accounting = CashEntry::factory()->create(['user_id' => $customer->id, 'entry_date' => now()->subYears(4)]);
        $customerContact = $this->contact($cutoff, ['email' => $customer->email]);

        $this->artisan('frilo:retention-contacts')->expectsOutput('Demandes éligibles : 2')->assertSuccessful();
        $this->assertDatabaseCount('contact_requests', 6);

        $this->artisan('frilo:retention-contacts', ['--apply' => true])->assertFailed();
        $this->artisan('frilo:retention-contacts', [
            '--apply' => true, '--id' => [$expired->id, $recent->id, $open->id, $linked->id, $customerContact->id],
        ])->assertFailed();
        $this->assertDatabaseCount('contact_requests', 6);

        $this->artisan('frilo:retention-contacts', [
            '--apply' => true, '--id' => [$expired->id],
        ])->assertSuccessful();
        $this->assertModelMissing($expired);
        foreach ([$unreviewed, $recent, $open, $linked, $customerContact, $order, $payment, $accounting] as $contact) {
            $this->assertModelExists($contact);
        }
    }

    private function contact($date, array $overrides = []): ContactRequest
    {
        return ContactRequest::withoutTimestamps(function () use ($date, $overrides) {
            $contact = new ContactRequest(array_replace([
                'name' => 'Exemple',
                'email' => 'contact@example.test',
                'subject' => 'Demande',
                'message' => 'Test',
                'status' => 'done',
                'processed_at' => $date,
            ], $overrides));
            $contact->created_at = $date;
            $contact->updated_at = $date;
            $contact->save();

            return $contact;
        });
    }
}
