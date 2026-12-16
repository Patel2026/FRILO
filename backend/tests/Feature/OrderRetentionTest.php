<?php

namespace Tests\Feature;

use App\Models\CashEntry;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Sector;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderRetentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_purge_requires_verified_closure_and_preserves_accounting_records(): void
    {
        $this->freezeTime();
        $cutoff = now()->subYearsNoOverflow(3)->startOfDay();
        $user = User::factory()->create();
        $sector = Sector::create(['name' => 'Test', 'slug' => 'test']);
        $template = Template::create(['sector_id' => $sector->id, 'name' => 'Test', 'slug' => 'test', 'price' => 35000]);

        $makeOrder = function (array $attributes = []) use ($user, $template, $cutoff): Order {
            $order = new Order([
                'user_id' => $user->id, 'template_id' => $template->id, 'price' => 35000,
                'status' => 'completed', 'payment_status' => 'paid',
                'client_feedback' => 'Retour opérationnel', 'delivery_note' => 'Note de livraison',
            ]);
            $order->forceFill(array_replace(['created_at' => $cutoff->copy()->subDay(), 'updated_at' => $cutoff], $attributes))->save();
            $order->instruction()->create(['specific_instructions' => 'Informations de production']);
            $order->instruction()->update(['updated_at' => $cutoff]);

            return $order;
        };

        $eligible = $makeOrder();
        $recent = $makeOrder();
        $active = $makeOrder(['status' => 'processing']);
        $hosting = $makeOrder(['hosting_expires_at' => now()->addDay()]);
        $unreviewed = $makeOrder();
        $recentInstruction = $makeOrder();
        $recentInstruction->instruction()->update(['updated_at' => now()]);
        $payment = PaymentTransaction::create(['order_id' => $eligible->id, 'amount' => 35000, 'raw_payload' => ['reference' => 'preuve-01']]);
        $cash = CashEntry::factory()->create(['user_id' => $user->id, 'entry_date' => $cutoff]);
        $paymentBefore = $payment->fresh()->getRawOriginal();
        $cashBefore = $cash->fresh()->getRawOriginal();

        foreach ([$eligible, $hosting, $recentInstruction] as $order) {
            $this->artisan('frilo:order-follow-up-closed', ['order' => $order->id, 'date' => $cutoff->toDateString()])->assertSuccessful();
        }
        $this->artisan('frilo:order-follow-up-closed', ['order' => $recent->id, 'date' => $cutoff->copy()->addDay()->toDateString()])->assertSuccessful();
        $this->artisan('frilo:order-follow-up-closed', ['order' => $active->id, 'date' => $cutoff->toDateString()])->assertFailed();
        $this->artisan('frilo:order-follow-up-closed', ['order' => $unreviewed->id, 'date' => '2020-02-30'])->assertFailed();

        $this->artisan('frilo:retention-orders')->expectsOutput('Dossiers éligibles : 1')->assertSuccessful();
        $this->assertNotNull($eligible->fresh()->client_feedback);
        $this->artisan('frilo:retention-orders', ['--apply' => true])->assertFailed();
        $this->artisan('frilo:retention-orders', ['--apply' => true, '--id' => [$eligible->id, $recent->id]])->assertFailed();
        $this->assertNotNull($eligible->fresh()->client_feedback);

        $this->artisan('frilo:retention-orders', ['--apply' => true, '--id' => [$eligible->id]])->assertSuccessful();
        $this->assertModelExists($eligible);
        $this->assertSame(35000, $eligible->fresh()->price);
        $this->assertSame('paid', $eligible->fresh()->payment_status->value);
        $this->assertNull($eligible->fresh()->client_feedback);
        $this->assertNull($eligible->instruction()->firstOrFail()->specific_instructions);
        $this->assertSame($paymentBefore, $payment->fresh()->getRawOriginal());
        $this->assertSame($cashBefore, $cash->fresh()->getRawOriginal());
        foreach ([$recent, $active, $hosting, $unreviewed, $recentInstruction] as $order) {
            $this->assertNotNull($order->fresh()->client_feedback);
        }
        $this->artisan('frilo:retention-orders')->expectsOutput('Dossiers éligibles : 0')->assertSuccessful();
    }
}
