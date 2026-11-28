<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    protected $signature = 'kostkus:create-admin
        {--name= : Nama lengkap pengelola}
        {--phone= : Nomor HP/WA pengelola}
        {--email= : Email pengelola (opsional)}
        {--password= : Password akun pengelola}';

    protected $description = 'Membuat akun Pengelola/Admin Kostkus';

    public function handle(): int
    {
        $name = (string) ($this->option('name') ?: $this->ask('Nama lengkap pengelola', 'Admin Kostkus'));
        $rawPhone = (string) ($this->option('phone') ?: $this->ask('Nomor HP/WA (contoh: 081234567890)'));
        $email = $this->option('email') ?: null;
        $password = (string) ($this->option('password') ?: $this->secret('Password minimal 8 karakter'));

        $phone = User::normalizePhone($rawPhone);

        if ($phone === '' || strlen($password) < 8) {
            $this->error('Nomor HP tidak valid atau password kurang dari 8 karakter.');

            return self::FAILURE;
        }

        if (User::withTrashed()->where('phone', $phone)->exists()) {
            $this->error("Nomor HP {$phone} sudah terdaftar.");

            return self::FAILURE;
        }

        $admin = new User([
            'name' => $name,
            'phone' => $phone,
            'email' => $email !== '' ? $email : null,
            'password' => $password,
        ]);
        $admin->role = 'pengelola';
        $admin->is_active = true;
        $admin->must_change_password = false;
        $admin->save();

        $this->info("Akun pengelola berhasil dibuat: {$admin->name} ({$admin->phone})");

        return self::SUCCESS;
    }
}
