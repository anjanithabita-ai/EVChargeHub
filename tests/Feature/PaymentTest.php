<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Payment;
use App\Models\Location;
use App\Models\Charger;
use App\Models\Vehicle;
use App\Models\Tariff;
use App\Models\ChargingSession;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(
        string $username = 'paymentuser',
        string $role = 'user',
        float $saldo = 150000
    ): User {
        return User::create([
            'nama' => 'Pengguna Payment',
            'username' => $username,
            'email' => $username . '@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_akun' => 'aktif',
            'saldo' => $saldo,
        ]);
    }

    private function createSession(
        User $user,
        string $status = 'selesai',
        float $totalBiaya = 50000
    ): ChargingSession {
        $location = Location::create([
            'nama_lokasi' => 'Lokasi Payment',
            'alamat' => 'Yogyakarta',
            'latitude' => -7.797068,
            'longitude' => 110.370529,
            'jam_buka' => '00:00:00',
            'jam_tutup' => '23:59:59',
            'fasilitas' => 'Parkir',
            'status' => 'aktif',
        ]);

        $charger = Charger::create([
            'id_location' => $location->id_location,
            'kode_perangkat' => 'PAY-' . uniqid(),
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50,
            'status' => 'tersedia',
        ]);

        $vehicle = Vehicle::create([
            'id_user' => $user->id_user,
            'merek' => 'Hyundai',
            'model' => 'Ioniq 5',
            'nomor_polisi' => 'AB' . rand(1000, 9999) . 'XY',
            'tipe_konektor' => 'CCS2',
        ]);

        $tariff = Tariff::create([
            'id_location' => $location->id_location,
            'harga_per_kwh' => 2500,
            'biaya_minimum' => 10000,
            'biaya_parkir' => 0,
            'berlaku_mulai' => now()->subDay(),
            'berlaku_selesai' => null,
            'status' => 'aktif',
        ]);

        return ChargingSession::create([
            'id_user' => $user->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'id_charger' => $charger->id_charger,
            'id_tariff' => $tariff->id_tariff,
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now(),
            'energi_kwh' => 20,
            'durasi_menit' => 60,
            'total_biaya' => $totalBiaya,
            'status' => $status,
        ]);
    }

    private function createPayment(
        ChargingSession $session,
        string $metode = 'qr',
        string $status = 'pending',
        float $jumlah = 50000
    ): Payment {
        return Payment::create([
            'id_session' => $session->id_session,
            'metode' => $metode,
            'jumlah' => $jumlah,
            'status' => $status,
            'created_at' => now(),
        ]);
    }

    public function test_user_can_view_payment_page(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->actingAs($user)
            ->get(route('payment.create', $session->id_session))
            ->assertOk();
    }

    public function test_payment_page_rejects_unfinished_session(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user, 'berlangsung');

        $this->actingAs($user)
            ->get(route('payment.create', $session->id_session))
            ->assertRedirect();
    }

    public function test_user_cannot_access_another_users_payment_page(): void
    {
        $owner = $this->createUser('owner');
        $other = $this->createUser('other');
        $session = $this->createSession($owner);

        $this->actingAs($other)
            ->get(route('payment.create', $session->id_session))
            ->assertForbidden();
    }

    public function test_user_can_create_qr_payment(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->actingAs($user)
            ->post(route('payment.process', $session->id_session), [
                'metode' => 'qr',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id_session' => $session->id_session,
            'metode' => 'qr',
            'status' => 'pending',
        ]);
    }

    public function test_user_can_create_virtual_account_payment(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->actingAs($user)
            ->post(route('payment.process', $session->id_session), [
                'metode' => 'virtual_account',
                'bank_va' => 'bca',
            ])
            ->assertRedirect();

        $payment = Payment::where(
            'id_session',
            $session->id_session
        )->firstOrFail();

        $this->assertSame('pending', $payment->status);
        $this->assertStringStartsWith('VA|bca|', $payment->referensi_gateway);
    }

    public function test_user_can_create_card_payment(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->actingAs($user)
            ->post(route('payment.process', $session->id_session), [
                'metode' => 'card',
                'card_type' => 'visa',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id_session' => $session->id_session,
            'metode' => 'card',
            'status' => 'pending',
        ]);
    }

    public function test_payment_cannot_be_created_with_invalid_method(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->actingAs($user)
            ->post(route('payment.process', $session->id_session), [
                'metode' => 'bitcoin',
            ])
            ->assertSessionHasErrors('metode');

        $this->assertDatabaseMissing('payments', [
            'id_session' => $session->id_session,
        ]);
    }

    public function test_user_can_complete_qr_payment(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);
        $payment = $this->createPayment($session);

        $this->actingAs($user)
            ->post(route('payment.complete', $payment->id_payment))
            ->assertRedirect(route('payment.invoice', $payment->id_payment));

        $this->assertDatabaseHas('payments', [
            'id_payment' => $payment->id_payment,
            'status' => 'berhasil',
        ]);
    }

    public function test_user_can_complete_saldo_payment(): void
    {
        $user = $this->createUser('saldo-user', 'user', 100000);
        $session = $this->createSession($user, 'selesai', 50000);
        $payment = $this->createPayment($session, 'saldo', 'pending', 50000);

        $this->actingAs($user)
            ->post(route('payment.complete', $payment->id_payment))
            ->assertRedirect(route('payment.invoice', $payment->id_payment));

        $this->assertEquals(50000, (float) $user->fresh()->saldo);

        $this->assertDatabaseHas('wallet_transactions', [
            'id_user' => $user->id_user,
            'type' => 'debit',
            'amount' => 50000,
            'reference' => 'PAYMENT-' . $payment->id_payment,
        ]);
    }

    public function test_saldo_payment_fails_when_balance_is_insufficient(): void
    {
        $user = $this->createUser('lowbalance', 'user', 10000);
        $session = $this->createSession($user, 'selesai', 50000);
        $payment = $this->createPayment($session, 'saldo', 'pending', 50000);

        $this->actingAs($user)
            ->post(route('payment.complete', $payment->id_payment))
            ->assertRedirect(route('payment.create', $session->id_session));

        $this->assertEquals(10000, (float) $user->fresh()->saldo);

        $this->assertDatabaseHas('payments', [
            'id_payment' => $payment->id_payment,
            'status' => 'gagal',
        ]);
    }

    public function test_user_can_fail_pending_payment(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);
        $payment = $this->createPayment($session);

        $this->actingAs($user)
            ->post(route('payment.fail', $payment->id_payment))
            ->assertRedirect(route('payment.create', $session->id_session));

        $this->assertDatabaseHas('payments', [
            'id_payment' => $payment->id_payment,
            'status' => 'gagal',
        ]);
    }

    public function test_expired_payment_cannot_be_completed(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);
        $payment = $this->createPayment($session);

        DB::table('payments')
            ->where('id_payment', $payment->id_payment)
            ->update([
                'created_at' => now()->subMinutes(20),
            ]);

        $this->actingAs($user)
            ->post(route('payment.complete', $payment->id_payment))
            ->assertRedirect(route('payment.create', $session->id_session));

        $this->assertDatabaseHas('payments', [
            'id_payment' => $payment->id_payment,
            'status' => 'gagal',
        ]);
    }

    public function test_user_can_top_up_wallet(): void
    {
        $user = $this->createUser('topupuser', 'user', 50000);

        $this->actingAs($user)
            ->post(route('user.wallet.topup'), [
                'amount' => 100000,
            ])
            ->assertRedirect(route('user.wallet'));

        $this->assertEquals(150000, (float) $user->fresh()->saldo);

        $this->assertDatabaseHas('wallet_transactions', [
            'id_user' => $user->id_user,
            'type' => 'credit',
            'amount' => 100000,
        ]);
    }

    public function test_top_up_rejects_amount_below_minimum(): void
    {
        $user = $this->createUser('topupmin', 'user', 50000);

        $this->actingAs($user)
            ->post(route('user.wallet.topup'), [
                'amount' => 5000,
            ])
            ->assertSessionHasErrors('amount');

        $this->assertEquals(50000, (float) $user->fresh()->saldo);
    }

    public function test_top_up_rejects_amount_above_maximum(): void
    {
        $user = $this->createUser('topupmax', 'user', 50000);

        $this->actingAs($user)
            ->post(route('user.wallet.topup'), [
                'amount' => 6000000,
            ])
            ->assertSessionHasErrors('amount');

        $this->assertEquals(50000, (float) $user->fresh()->saldo);
    }

    public function test_admin_can_refund_successful_payment(): void
    {
        $user = $this->createUser('refunduser', 'user', 50000);
        $admin = $this->createUser('refundadmin', 'admin', 0);
        $session = $this->createSession($user);
        $payment = $this->createPayment($session, 'qr', 'berhasil', 50000);

        $this->actingAs($admin)
            ->post(route('admin.payments.refund', $payment->id_payment))
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id_payment' => $payment->id_payment,
            'status' => 'refund',
        ]);

        $this->assertEquals(100000, (float) $user->fresh()->saldo);

        $this->assertDatabaseHas('wallet_transactions', [
            'id_user' => $user->id_user,
            'type' => 'refund',
            'reference' => 'REFUND-' . $payment->id_payment,
        ]);
    }

    public function test_refund_cannot_be_given_twice(): void
    {
        $user = $this->createUser('refundtwice', 'user', 50000);
        $admin = $this->createUser('refundadmin2', 'admin', 0);
        $session = $this->createSession($user);
        $payment = $this->createPayment($session, 'qr', 'berhasil', 50000);

        $this->actingAs($admin)
            ->post(route('admin.payments.refund', $payment->id_payment));

        $this->actingAs($admin)
            ->post(route('admin.payments.refund', $payment->id_payment));

        $this->assertEquals(100000, (float) $user->fresh()->saldo);

        $this->assertDatabaseCount('wallet_transactions', 1);
    }

    public function test_guest_cannot_access_payment_page(): void
    {
        $user = $this->createUser();
        $session = $this->createSession($user);

        $this->get(route('payment.create', $session->id_session))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_top_up_wallet(): void
    {
        $this->post(route('user.wallet.topup'), [
            'amount' => 100000,
        ])->assertRedirect(route('login'));
    }
}
