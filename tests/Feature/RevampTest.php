<?php

namespace Tests\Feature;

use App\Models\EmailOtp;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevampTest extends TestCase
{
    use RefreshDatabase;

    private function order(User $buyer, User $seller, string $method)
    {
        $menu = Menu::factory()->create(['user_id' => $seller->id, 'daily_quota' => 10]);
        return $this->actingAs($buyer)->post(route('orders.pre-order'), [
            'order_date' => now()->toDateString(),
            'payment_method' => $method,
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
        ]);
    }

    public function test_cash_blocked_for_non_pradita_and_unverified_flag()
    {
        $seller = User::factory()->seller()->create();

        $gmail = User::factory()->create(['email' => 'a@gmail.com', 'is_cash_verified' => true]);
        $this->order($gmail, $seller, 'cash')->assertSessionHasErrors('payment_method');

        $flagOff = User::factory()->create(['email' => 'b@pradita.ac.id', 'is_cash_verified' => false]);
        $this->order($flagOff, $seller, 'cash')->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cash_allowed_for_verified_pradita()
    {
        $seller = User::factory()->seller()->create();
        $mhs = User::factory()->create(['email' => 'c@student.pradita.ac.id', 'is_cash_verified' => true]);

        $this->order($mhs, $seller, 'cash')->assertRedirect();
        $this->assertDatabaseHas('payments', ['method' => 'cash', 'status' => 'pending']);
    }

    public function test_proof_and_chat_only_for_customer_and_related_seller()
    {
        Storage::fake('local');
        $seller = User::factory()->seller()->create();
        $otherSeller = User::factory()->seller()->create();
        $buyer = User::factory()->create();
        $stranger = User::factory()->create();

        $this->order($buyer, $seller, 'qris');
        $order = Order::first();

        $this->actingAs($buyer)->post(route('payments.proof.store', $order), [
            'proof' => UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionHasNoErrors();
        $proof = $order->payment->proofs()->first();
        $this->assertSame('pending', $order->payment->fresh()->status);

        $this->actingAs($buyer)->get(route('payments.proof.show', $proof))->assertOk();
        $this->actingAs($seller)->get(route('payments.proof.show', $proof))->assertOk();
        $this->actingAs($stranger)->get(route('payments.proof.show', $proof))->assertStatus(403);
        $this->actingAs($otherSeller)->get(route('payments.proof.show', $proof))->assertStatus(403);

        $this->actingAs($stranger)->get(route('orders.messages', $order))->assertStatus(403);
        $this->actingAs($stranger)->postJson(route('orders.messages', $order), ['body' => 'hai'])->assertStatus(403);
        $this->actingAs($buyer)->postJson(route('orders.messages', $order), ['body' => 'hai'])->assertStatus(201);
        $this->actingAs($seller)->getJson(route('orders.messages', $order))->assertOk()->assertJsonCount(1);

        // penjual lain tidak boleh confirm; penjual terkait boleh
        $this->actingAs($otherSeller)->post(route('payments.confirm', $order))->assertStatus(403);
        $this->actingAs($seller)->post(route('payments.confirm', $order));
        $this->assertSame('paid', $order->payment->fresh()->status);
    }

    public function test_otp_verifies_once_and_sets_cash_flag()
    {
        $user = User::factory()->unverified()->create(['email' => 'd@student.pradita.ac.id']);
        EmailOtp::create(['user_id' => $user->id, 'code' => Hash::make('123456'), 'expires_at' => now()->addMinutes(10)]);

        $this->actingAs($user)->post(route('otp.verify'), ['code' => '123456'])->assertRedirect(route('dashboard'));
        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->is_cash_verified);

        // OTP yang sama tidak bisa dipakai lagi
        $this->actingAs($user)->post(route('otp.verify'), ['code' => '123456'])->assertSessionHasErrors('code');
    }

    public function test_expired_otp_rejected()
    {
        $user = User::factory()->unverified()->create();
        EmailOtp::create(['user_id' => $user->id, 'code' => Hash::make('111111'), 'expires_at' => now()->subMinute()]);

        $this->actingAs($user)->post(route('otp.verify'), ['code' => '111111'])->assertSessionHasErrors('code');
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_paid_order_cannot_be_cancelled_by_customer()
{
    $seller = User::factory()->seller()->create();
    $buyer = User::factory()->create();
    $this->order($buyer, $seller, 'qris');
    $order = Order::first();
    $order->payment->update(['status' => 'paid']);

    $this->actingAs($buyer)->delete(route('orders.destroy', $order))->assertSessionHas('error');
    $this->assertDatabaseHas('orders', ['id' => $order->id]);
}

public function test_unpaid_order_can_be_cancelled_by_customer()
{
    $seller = User::factory()->seller()->create();
    $buyer = User::factory()->create();
    $this->order($buyer, $seller, 'qris');
    $order = Order::first();

    $this->actingAs($buyer)->delete(route('orders.destroy', $order))->assertRedirect(route('orders.index'));
    $this->assertDatabaseMissing('orders', ['id' => $order->id]);
}
}