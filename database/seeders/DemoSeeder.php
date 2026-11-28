<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CctvRequest;
use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\Package;
use App\Models\Payment;
use App\Models\ResidentProfile;
use App\Models\Room;
use App\Models\RoomInventory;
use App\Models\User;
use App\Notifications\KostkusNotification;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SettingSeeder::class);

        $admin = User::query()->firstOrCreate(
            ['phone' => '6281234567890'],
            [
                'name' => 'Pengelola Kostkus',
                'email' => 'admin@kostkus.local',
                'password' => 'Password123',
            ],
        );
        $admin->role = 'pengelola';
        $admin->is_active = true;
        $admin->must_change_password = false;
        $admin->save();

        $roomsData = [
            ['room_number' => 'A-101', 'floor' => 1, 'type' => 'AC', 'monthly_price' => 1500000, 'facilities' => 'AC, Kasur Queen, Lemari, KM Dalam, Wi-Fi', 'status' => 'terisi'],
            ['room_number' => 'A-102', 'floor' => 1, 'type' => 'AC', 'monthly_price' => 1500000, 'facilities' => 'AC, Kasur, Lemari, KM Dalam, Wi-Fi', 'status' => 'terisi'],
            ['room_number' => 'A-103', 'floor' => 1, 'type' => 'AC', 'monthly_price' => 1500000, 'facilities' => 'AC, Kasur, Lemari, KM Dalam, Wi-Fi', 'status' => 'tersedia'],
            ['room_number' => 'A-104', 'floor' => 1, 'type' => 'Non-AC', 'monthly_price' => 1100000, 'facilities' => 'Kipas, Kasur, Lemari, KM Dalam', 'status' => 'terisi'],
            ['room_number' => 'B-201', 'floor' => 2, 'type' => 'VIP', 'monthly_price' => 1850000, 'facilities' => 'AC, TV, Kulkas Mini, Water Heater, Balkon', 'status' => 'tersedia'],
            ['room_number' => 'B-202', 'floor' => 2, 'type' => 'AC', 'monthly_price' => 1500000, 'facilities' => 'AC, Kasur, Lemari, KM Dalam', 'status' => 'perbaikan'],
        ];

        $rooms = [];
        foreach ($roomsData as $r) {
            $rooms[$r['room_number']] = Room::query()->firstOrCreate(['room_number' => $r['room_number']], $r);
        }

        // Demo Penghuni Utama (A-101)
        $andi = $this->seedResident('Andi Pratama', '6285711112222', $rooms['A-101'], '2026-09-01');
        $siti = $this->seedResident('Siti Rahma', '6285733334444', $rooms['A-102'], '2026-10-01');
        $budi = $this->seedResident('Budi Santoso', '6285755556666', $rooms['A-104'], '2026-10-15');

        $now = now();
        $prev = now()->subMonth();

        // Pembayaran Andi (bulan lalu lunas, bulan ini belum dibayar)
        $this->seedPayment($andi['lease'], $prev->month, $prev->year, 1500000, 0, 'lunas', $admin->id);
        $this->seedPayment($andi['lease'], $now->month, $now->year, 1500000, 0, 'belum_dibayar');
        // Siti (menunggu verifikasi) & Budi (terlambat + denda)
        $this->seedPayment($siti['lease'], $now->month, $now->year, 1500000, 0, 'menunggu_verifikasi');
        $this->seedPayment($budi['lease'], $now->month, $now->year, 1100000, 110000, 'belum_dibayar', null, $now->copy()->subDays(5)->toDateString());

        // Inventaris A-101
        if (RoomInventory::query()->where('room_id', $rooms['A-101']->id)->count() === 0) {
            RoomInventory::query()->create(['room_id' => $rooms['A-101']->id, 'item_name' => 'AC Daikin 1/2 PK', 'brand_or_code' => 'DK-01', 'quantity' => 1, 'condition' => 'baik']);
            RoomInventory::query()->create(['room_id' => $rooms['A-101']->id, 'item_name' => 'Kasur Springbed Queen', 'brand_or_code' => 'KS-101', 'quantity' => 1, 'condition' => 'baik']);
            RoomInventory::query()->create(['room_id' => $rooms['A-101']->id, 'item_name' => 'Lemari Pakaian 2 Pintu', 'brand_or_code' => 'LM-101', 'quantity' => 1, 'condition' => 'baik']);
        }

        // Kendala, Paket, CCTV
        if (Complaint::query()->count() === 0) {
            Complaint::query()->create([
                'user_id' => $andi['user']->id,
                'room_id' => $rooms['A-101']->id,
                'category' => 'ac',
                'title' => 'AC kurang dingin',
                'description' => 'Sejak kemarin sore AC hanya keluar angin, mohon dicek freon/filternya.',
                'status' => 'dijadwalkan',
                'scheduled_at' => now()->addDay()->setTime(10, 0),
                'technician_notes' => 'Teknisi dijadwalkan besok jam 10.00 WIB.',
            ]);
            Complaint::query()->create([
                'user_id' => $siti['user']->id,
                'room_id' => $rooms['A-102']->id,
                'category' => 'air',
                'title' => 'Kran wastafel menetes',
                'description' => 'Kran kamar mandi menetes terus meski sudah ditutup rapat.',
                'status' => 'dilaporkan',
            ]);
        }

        if (Package::query()->count() === 0) {
            Package::query()->create([
                'user_id' => $andi['user']->id,
                'room_id' => $rooms['A-101']->id,
                'courier_name' => 'JNE Express',
                'tracking_number' => 'JNE882910384',
                'status' => 'menunggu_diambil',
                'received_by' => $admin->id,
                'received_at' => now()->subHours(3),
            ]);
            Package::query()->create([
                'user_id' => $siti['user']->id,
                'room_id' => $rooms['A-102']->id,
                'courier_name' => 'Shopee Express',
                'tracking_number' => 'SPX99102938',
                'status' => 'sudah_diambil',
                'received_by' => $admin->id,
                'received_at' => now()->subDays(2),
                'picked_up_at' => now()->subDay(),
                'picked_up_by_name' => 'Siti Rahma',
            ]);
        }

        if (CctvRequest::query()->count() === 0) {
            CctvRequest::query()->create([
                'user_id' => $andi['user']->id,
                'room_id' => $rooms['A-101']->id,
                'incident_date' => now()->subDay()->toDateString(),
                'time_range_start' => '21:00',
                'time_range_end' => '21:30',
                'camera_area' => 'Parkiran Motor Lantai 1',
                'reason' => 'Helm tertukar di parkiran depan.',
                'status' => 'diajukan',
            ]);
        }

        if (Expense::query()->count() === 0) {
            Expense::query()->create(['category' => 'listrik', 'amount' => 450000, 'spent_at' => now()->startOfMonth()->addDays(2), 'description' => 'Token listrik area umum & pompa air', 'created_by' => $admin->id]);
            Expense::query()->create(['category' => 'air', 'amount' => 180000, 'spent_at' => now()->startOfMonth()->addDays(4), 'description' => 'Tagihan PDAM bulanan', 'created_by' => $admin->id]);
        }

        if (Announcement::query()->count() === 0) {
            Announcement::query()->create([
                'title' => 'Jadwal Kuras Tandon Air',
                'body' => 'Pembersihan tandon air dilakukan Sabtu pukul 09.00–11.00 WIB. Mohon menampung air secukupnya.',
                'created_by' => $admin->id,
            ]);
            $andi['user']->notify(new KostkusNotification('Selamat Datang di Kostkus', 'Akun demo penghuni siap digunakan.', 'info'));
        }
    }

    /**
     * @return array{user: User, lease: Lease}
     */
    private function seedResident(string $name, string $phone, Room $room, string $startDate): array
    {
        $user = User::query()->firstOrCreate(
            ['phone' => $phone],
            ['name' => $name, 'password' => 'Password123'],
        );
        $user->role = 'penghuni';
        $user->is_active = true;
        $user->must_change_password = false;
        $user->save();

        ResidentProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['data_consent_at' => now()],
        );

        $lease = Lease::query()->firstOrCreate(
            ['user_id' => $user->id, 'room_id' => $room->id, 'status' => 'aktif'],
            [
                'start_date' => $startDate,
                'monthly_price' => $room->monthly_price,
                'billing_day' => 5,
                'deposit_amount' => 150000,
                'deposit_paid_at' => now(),
            ],
        );

        return ['user' => $user, 'lease' => $lease];
    }

    private function seedPayment(Lease $lease, int $month, int $year, int $amount, int $lateFee, string $status, ?int $verifierId = null, ?string $dueDate = null): void
    {
        $exists = Payment::query()->where('lease_id', $lease->id)->where('billing_month', $month)->where('billing_year', $year)->exists();
        if ($exists) {
            return;
        }

        $p = new Payment([
            'lease_id' => $lease->id,
            'user_id' => $lease->user_id,
            'room_id' => $lease->room_id,
            'billing_month' => $month,
            'billing_year' => $year,
            'amount' => $amount,
            'due_date' => $dueDate ?? now()->setDay(5)->toDateString(),
        ]);
        $p->status = $status;
        $p->late_fee = $lateFee;
        if ($status === 'lunas') {
            $p->payment_method = 'transfer';
            $p->paid_at = now()->subDays(2);
            $p->verified_by = $verifierId;
            $p->verified_at = now()->subDays(2);
        }
        $p->save();
        $p->invoice_number = Payment::formatInvoiceNumber($p->id, $year, $month);
        $p->save();
    }
}
