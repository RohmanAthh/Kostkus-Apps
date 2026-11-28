<?php

namespace Tests\Feature;

use App\Models\Payment;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkflowHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(SettingSeeder::class);
    }

    private function adminToken(): string
    {
        $this->artisan('kostkus:create-admin', [
            '--name' => 'Pak Budi',
            '--phone' => '081234567890',
            '--email' => 'admin@kostkus.id',
            '--password' => 'AdminPass123',
        ])->assertExitCode(0);

        return (string) $this->postJson('/api/v1/login', [
            'login' => '081234567890',
            'password' => 'AdminPass123',
        ])->json('data.token');
    }

    private function room(string $token, string $number): int
    {
        return (int) $this->withToken($token)->postJson('/api/v1/rooms', [
            'room_number' => $number, 'floor' => 1, 'type' => 'AC', 'monthly_price' => 1500000,
        ])->json('data.id');
    }

    public function test_change_password_revokes_other_devices_but_keeps_current(): void
    {
        $admin = $this->adminToken();
        $roomId = $this->room($admin, 'A-101');

        $this->withToken($admin)->post('/api/v1/residents', [
            'name' => 'Andi', 'phone' => '085711112222', 'room_id' => $roomId,
            'start_date' => '2026-11-20', 'must_change_password' => false,
        ], ['Accept' => 'application/json'])->assertCreated();

        $phoneA = $this->postJson('/api/v1/login', ['login' => '085711112222', 'password' => 'KostkusA101'])->json('data.token');
        $phoneB = $this->postJson('/api/v1/login', ['login' => '085711112222', 'password' => 'KostkusA101'])->json('data.token');

        $this->app['auth']->forgetGuards();
        $this->withToken($phoneA)->patchJson('/api/v1/me/password', [
            'current_password' => 'KostkusA101',
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withToken($phoneA)->getJson('/api/v1/me')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($phoneB)->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_checkout_blocks_arrears_from_previous_room_after_move(): void
    {
        $admin = $this->adminToken();
        $roomA = $this->room($admin, 'A-101');
        $roomB = $this->room($admin, 'A-102');

        $onboard = $this->withToken($admin)->post('/api/v1/residents', [
            'name' => 'Budi', 'phone' => '085700001111', 'room_id' => $roomA, 'start_date' => '2026-10-01',
        ], ['Accept' => 'application/json'])->assertCreated();

        $leaseId = (int) $onboard->json('data.resident.active_lease.id');

        $moved = $this->withToken($admin)->postJson("/api/v1/leases/{$leaseId}/move", [
            'new_room_id' => $roomB, 'move_date' => '2026-11-01',
        ])->assertOk();
        $newLeaseId = (int) $moved->json('data.id');

        $this->assertGreaterThan(0, Payment::query()->where('status', 'belum_dibayar')->count());

        $payload = ['end_date' => '2026-11-27', 'deposit_returned_amount' => 0];

        $this->withToken($admin)->postJson("/api/v1/leases/{$newLeaseId}/checkout", $payload)
            ->assertStatus(409);

        $this->withToken($admin)->postJson("/api/v1/leases/{$newLeaseId}/checkout", [...$payload, 'force' => true])
            ->assertOk();
    }

    public function test_announcements_are_admin_only_to_write_and_shown_on_dashboards(): void
    {
        $admin = $this->adminToken();
        $roomId = $this->room($admin, 'A-101');

        $this->withToken($admin)->post('/api/v1/residents', [
            'name' => 'Andi', 'phone' => '085711112222', 'room_id' => $roomId,
            'start_date' => '2026-11-20', 'must_change_password' => false,
        ], ['Accept' => 'application/json'])->assertCreated();

        $resident = $this->postJson('/api/v1/login', ['login' => '085711112222', 'password' => 'KostkusA101'])->json('data.token');

        $this->app['auth']->forgetGuards();
        $this->withToken($resident)->postJson('/api/v1/announcements', ['title' => 'X', 'body' => 'Y'])->assertForbidden();

        $this->app['auth']->forgetGuards();
        $this->withToken($admin)->postJson('/api/v1/announcements', [
            'title' => 'Kuras Tandon', 'body' => 'Air mati Sabtu 09.00-11.00',
        ])->assertCreated();

        $this->app['auth']->forgetGuards();
        $this->withToken($resident)->getJson('/api/v1/dashboard')
            ->assertOk()->assertJsonPath('data.announcements.0.title', 'Kuras Tandon');

        $this->app['auth']->forgetGuards();
        $this->withToken($admin)->getJson('/api/v1/dashboard')
            ->assertOk()->assertJsonPath('data.announcements.0.title', 'Kuras Tandon');
    }
}
