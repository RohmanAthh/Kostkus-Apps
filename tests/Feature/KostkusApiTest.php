<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KostkusApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(SettingSeeder::class);
    }

    public function test_admin_command_login_and_resident_onboarding_flow(): void
    {
        $this->artisan('kostkus:create-admin', [
            '--name' => 'Pak Budi',
            '--phone' => '081234567890',
            '--email' => 'admin@kostkus.id',
            '--password' => 'AdminPass123',
        ])->assertExitCode(0);

        $login = $this->postJson('/api/v1/login', [
            'login' => '081234567890',
            'password' => 'AdminPass123',
            'device_name' => 'pixel-admin',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.role', 'pengelola')
            ->assertJsonPath('data.must_change_password', false);

        $adminToken = (string) $login->json('data.token');

        $roomResp = $this->withToken($adminToken)->postJson('/api/v1/rooms', [
            'room_number' => 'A-101',
            'floor' => 1,
            'type' => 'AC',
            'monthly_price' => 1500000,
            'facilities' => 'AC, WiFi, KM Dalam',
        ]);

        $roomResp->assertCreated()->assertJsonPath('data.status', 'tersedia');
        $roomId = (int) $roomResp->json('data.id');

        $onboard = $this->withToken($adminToken)->post('/api/v1/residents', [
            'name' => 'Andi Penghuni',
            'phone' => '085711112222',
            'ktp_number' => '3174000011112222',
            'ktp_image' => UploadedFile::fake()->image('ktp.jpg', 800, 500),
            'room_id' => $roomId,
            'start_date' => '2026-11-20',
            'deposit_paid' => true,
        ], ['Accept' => 'application/json']);

        $onboard->assertCreated()
            ->assertJsonPath('data.resident.phone', '6285711112222')
            ->assertJsonPath('data.resident.must_change_password', true)
            ->assertJsonPath('data.initial_password', 'KostkusA101')
            ->assertJsonPath('data.first_payment.amount', 1500000)
            ->assertJsonPath('data.first_payment.status', 'belum_dibayar');

        $residentId = (int) $onboard->json('data.resident.id');
        $this->assertDatabaseHas('rooms', ['id' => $roomId, 'status' => 'terisi']);

        // Kamar yang sudah terisi tidak boleh ditempati penghuni kedua
        $duplicateRoom = $this->withToken($adminToken)->postJson('/api/v1/residents', [
            'name' => 'Rudi',
            'phone' => '085733334444',
            'room_id' => $roomId,
            'start_date' => '2026-11-21',
        ]);
        $duplicateRoom->assertStatus(409)->assertJsonPath('code', 'CONFLICT');

        // Akses KTP menghasilkan signed URL sementara dan tercatat di activity_logs
        $ktpResp = $this->withToken($adminToken)->getJson("/api/v1/residents/{$residentId}/ktp");
        $ktpResp->assertOk();
        $this->assertNotEmpty($ktpResp->json('data.url'));
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'ktp.viewed',
            'subject_type' => 'user',
            'subject_id' => $residentId,
        ]);
    }

    public function test_resident_must_change_initial_password_before_using_app(): void
    {
        $admin = User::factory()->pengelola()->create();
        $room = Room::factory()->create(['monthly_price' => 1200000]);

        $onboard = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/residents', [
            'name' => 'Siti',
            'phone' => '081399998888',
            'room_id' => $room->id,
            'start_date' => today()->toDateString(),
        ]);

        $initialPassword = (string) $onboard->json('data.initial_password');
        $this->app['auth']->forgetGuards();

        $residentLogin = $this->postJson('/api/v1/login', [
            'login' => '081399998888',
            'password' => $initialPassword,
        ]);
        $residentLogin->assertOk()->assertJsonPath('data.must_change_password', true);
        $token = (string) $residentLogin->json('data.token');

        // Diblokir ke dashboard sebelum ganti password
        $this->withToken($token)
            ->getJson('/api/v1/dashboard')
            ->assertStatus(403)
            ->assertJsonPath('code', 'PASSWORD_CHANGE_REQUIRED');

        // Ganti password berhasil
        $this->withToken($token)
            ->patchJson('/api/v1/me/password', [
                'current_password' => $initialPassword,
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertOk()
            ->assertJsonPath('data.must_change_password', false);

        // Setelah ganti password, dashboard dapat diakses
        $this->withToken($token)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('data.active_lease.room.id', $room->id);

        // Pengelola mereset password dengan opsi tanpa wajib ganti sandi
        $expectedResetPass = User::defaultPasswordForRoom($room->room_number);
        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/residents/'.$onboard->json('data.resident.id').'/reset-password', [
                'must_change_password' => false,
            ])
            ->assertOk()
            ->assertJsonPath('data.temporary_password', $expectedResetPass)
            ->assertJsonPath('data.must_change_password', false);

        $this->app['auth']->forgetGuards();
        $directLogin = $this->postJson('/api/v1/login', [
            'login' => '081399998888',
            'password' => $expectedResetPass,
        ]);
        $directLogin->assertOk()->assertJsonPath('data.must_change_password', false);
    }

    public function test_payment_proof_history_late_fee_and_verification_flow(): void
    {
        $admin = User::factory()->pengelola()->create();
        $room = Room::factory()->create(['monthly_price' => 1500000]);

        $onboard = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/residents', [
            'name' => 'Deni',
            'phone' => '081200001111',
            'room_id' => $room->id,
            'start_date' => today()->subDays(3)->toDateString(),
        ]);

        $resident = User::query()->findOrFail($onboard->json('data.resident.id'));
        $resident->must_change_password = false;
        $resident->save();

        $paymentId = (int) $onboard->json('data.first_payment.id');

        // Upload bukti pertama (sebelum denda dieksekusi)
        $this->actingAs($resident, 'sanctum')->post("/api/v1/payments/{$paymentId}/proofs", [
            'image' => UploadedFile::fake()->image('bukti1.jpg'),
            'note' => 'Transfer BCA',
        ], ['Accept' => 'application/json'])->assertCreated();

        // Dobel upload saat menunggu_verifikasi ditolak 409
        $this->actingAs($resident, 'sanctum')->post("/api/v1/payments/{$paymentId}/proofs", [
            'image' => UploadedFile::fake()->image('bukti-dobel.jpg'),
        ], ['Accept' => 'application/json'])->assertStatus(409);

        // Tagihan menunggu_verifikasi TIDAK kena denda meski lewat due_date
        Artisan::call('kostkus:apply-late-fees');
        $this->assertSame(0, Payment::query()->findOrFail($paymentId)->late_fee);

        // Pengelola menolak bukti pertama
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/payments/{$paymentId}/verify", [
            'action' => 'reject',
            'rejection_reason' => 'Nominal buram',
        ])->assertOk()->assertJsonPath('data.status', 'ditolak');

        // Sekarang status ditolak & lewat due_date -> kena denda 10% sekali saja (Rp150.000)
        Artisan::call('kostkus:apply-late-fees');
        Artisan::call('kostkus:apply-late-fees');
        $payment = Payment::query()->findOrFail($paymentId);
        $this->assertSame(150000, $payment->late_fee);
        $this->assertSame(1650000, $payment->totalAmount());

        // Upload ulang bukti kedua -> riwayat bukti tetap tersimpan (total 2 baris di payment_proofs)
        $this->actingAs($resident, 'sanctum')->post("/api/v1/payments/{$paymentId}/proofs", [
            'image' => UploadedFile::fake()->image('bukti2.jpg'),
            'note' => 'Upload ulang jelas + denda',
        ], ['Accept' => 'application/json'])->assertCreated();

        $this->assertDatabaseCount('payment_proofs', 2);

        // Pengelola menyetujui
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/payments/{$paymentId}/verify", [
            'action' => 'approve',
        ])->assertOk()->assertJsonPath('data.status', 'lunas');

        // Kwitansi dapat diakses
        $this->actingAs($resident, 'sanctum')
            ->getJson("/api/v1/payments/{$paymentId}/receipt")
            ->assertOk()
            ->assertJsonPath('data.total', 1650000);
    }

    public function test_idor_ownership_and_checkout_revokes_resident_tokens(): void
    {
        $admin = User::factory()->pengelola()->create();
        $roomA = Room::factory()->create(['room_number' => 'B-101']);
        $roomB = Room::factory()->create(['room_number' => 'B-102']);
        $roomC = Room::factory()->create(['room_number' => 'B-103']);

        $resA = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/residents', [
            'name' => 'Penghuni A',
            'phone' => '08111111111',
            'room_id' => $roomA->id,
            'start_date' => today()->toDateString(),
        ]);
        $resB = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/residents', [
            'name' => 'Penghuni B',
            'phone' => '08222222222',
            'room_id' => $roomB->id,
            'start_date' => today()->toDateString(),
        ]);

        $userA = User::query()->findOrFail($resA->json('data.resident.id'));
        $userB = User::query()->findOrFail($resB->json('data.resident.id'));
        $userA->update(['must_change_password' => false]);
        $userB->update(['must_change_password' => false]);
        $userA->must_change_password = false;
        $userA->save();
        $userB->must_change_password = false;
        $userB->save();

        $paymentAId = (int) $resA->json('data.first_payment.id');

        // Penghuni B mencoba mengintip tagihan & inventaris kamar Penghuni A -> 404 NOT_FOUND
        $this->actingAs($userB, 'sanctum')
            ->getJson("/api/v1/payments/{$paymentAId}")
            ->assertNotFound()
            ->assertJsonPath('code', 'NOT_FOUND');

        $this->actingAs($userB, 'sanctum')
            ->getJson("/api/v1/rooms/{$roomA->id}/inventories")
            ->assertNotFound();

        // Penghuni tidak boleh melihat daftar seluruh kamar kost -> 403 FORBIDDEN
        $this->actingAs($userB, 'sanctum')
            ->getJson('/api/v1/rooms')
            ->assertStatus(403)
            ->assertJsonPath('code', 'FORBIDDEN');

        // Pindah kamar Penghuni A dari B-101 ke B-103
        $leaseAId = (int) $userA->activeLease->id;
        $moveResp = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/leases/{$leaseAId}/move", [
            'new_room_id' => $roomC->id,
            'move_date' => today()->toDateString(),
        ]);
        $moveResp->assertOk();
        $newLeaseId = (int) $moveResp->json('data.id');
        $this->assertDatabaseHas('rooms', ['id' => $roomA->id, 'status' => 'tersedia']);
        $this->assertDatabaseHas('rooms', ['id' => $roomC->id, 'status' => 'terisi']);

        // Token aktif Penghuni A sebelum checkout
        $tokenA = $userA->createToken('hp-user-a')->plainTextToken;

        // Lunasi tagihan tunai lalu checkout
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/payments/{$paymentAId}/cash")->assertOk();

        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/leases/{$newLeaseId}/checkout", [
            'end_date' => today()->toDateString(),
            'deposit_returned_amount' => 100000,
            'deposit_deduction_notes' => 'Potong duplikat kunci Rp50.000',
        ])->assertOk();

        $this->assertDatabaseHas('rooms', ['id' => $roomC->id, 'status' => 'tersedia']);
        $this->assertDatabaseHas('users', ['id' => $userA->id, 'is_active' => false]);
        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Token lama Penghuni A otomatis tidak berlaku lagi setelah checkout
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenA)->getJson('/api/v1/me')->assertStatus(401);
    }

    public function test_complaints_packages_inventories_and_cctv_expiry(): void
    {
        $admin = User::factory()->pengelola()->create();
        $room = Room::factory()->create();

        $res = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/residents', [
            'name' => 'Rina',
            'phone' => '081912345678',
            'room_id' => $room->id,
            'start_date' => today()->toDateString(),
        ]);
        $resident = User::query()->findOrFail($res->json('data.resident.id'));
        $resident->must_change_password = false;
        $resident->save();

        // Pelaporan kendala
        $complaint = $this->actingAs($resident, 'sanctum')->post('/api/v1/complaints', [
            'category' => 'ac',
            'title' => 'AC kurang dingin',
            'description' => 'Sejak kemarin sore hanya keluar angin.',
            'photo' => UploadedFile::fake()->image('ac.jpg'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $complaintId = (int) $complaint->json('data.id');

        $this->actingAs($admin, 'sanctum')->patchJson("/api/v1/complaints/{$complaintId}/schedule", [
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'technician_notes' => 'Teknisi AC datang besok pagi',
        ])->assertOk()->assertJsonPath('data.status', 'dijadwalkan');

        $this->actingAs($admin, 'sanctum')->post("/api/v1/complaints/{$complaintId}/resolve", [
            'technician_notes' => 'Sudah cuci AC & tambah freon',
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.status', 'selesai');

        // Paket datang & serah terima
        $pkg = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/packages', [
            'user_id' => $resident->id,
            'courier_name' => 'JNE',
            'tracking_number' => 'JNE12345',
        ])->assertCreated();
        $pkgId = (int) $pkg->json('data.id');

        $this->actingAs($admin, 'sanctum')->patchJson("/api/v1/packages/{$pkgId}/pickup", [
            'picked_up_by_name' => 'Rina',
        ])->assertOk()->assertJsonPath('data.status', 'sudah_diambil');

        // Inventaris kamar + log terkait kendala
        $inv = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/rooms/{$room->id}/inventories", [
            'item_name' => 'AC Daikin 1/2 PK',
            'quantity' => 1,
        ])->assertCreated();
        $invId = (int) $inv->json('data.id');

        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/inventories/{$invId}/logs", [
            'action' => 'diperbaiki',
            'description' => 'Cuci AC & tambah freon',
            'cost' => 150000,
            'complaint_id' => $complaintId,
        ])->assertCreated();

        // CCTV > 60 menit ditolak 422
        $this->actingAs($resident, 'sanctum')->postJson('/api/v1/cctv-requests', [
            'incident_date' => today()->toDateString(),
            'time_range_start' => '10:00',
            'time_range_end' => '12:00',
            'camera_area' => 'Parkiran Motor',
            'reason' => 'Helm hilang',
        ])->assertStatus(422);

        // CCTV <= 60 menit berhasil & link otomatis tersembunyi setelah lewat masa berlaku
        $cctv = $this->actingAs($resident, 'sanctum')->postJson('/api/v1/cctv-requests', [
            'incident_date' => today()->toDateString(),
            'time_range_start' => '10:00',
            'time_range_end' => '10:30',
            'camera_area' => 'Parkiran Motor',
            'reason' => 'Helm hilang',
        ])->assertCreated();
        $cctvId = (int) $cctv->json('data.id');

        $this->actingAs($admin, 'sanctum')->patchJson("/api/v1/cctv-requests/{$cctvId}/process", [
            'action' => 'approve',
            'footage_url' => 'https://drive.example.com/clip-123',
            'footage_expires_at' => now()->addHour()->toDateTimeString(),
        ])->assertOk()->assertJsonPath('data.footage_url', 'https://drive.example.com/clip-123');

        $this->travel(2)->hours();
        $this->actingAs($resident, 'sanctum')
            ->getJson("/api/v1/cctv-requests/{$cctvId}")
            ->assertOk()
            ->assertJsonPath('data.footage_url', null)
            ->assertJsonPath('data.is_footage_expired', true);
    }
}
