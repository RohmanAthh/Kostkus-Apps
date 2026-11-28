<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resident_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->text('ktp_number')->nullable();
            $table->string('ktp_image_path', 255)->nullable();
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->dateTime('data_consent_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->string('room_number', 20)->unique();
            $table->unsignedTinyInteger('floor');
            $table->string('type', 50);
            $table->unsignedBigInteger('monthly_price');
            $table->text('facilities')->nullable();
            $table->enum('status', ['tersedia', 'terisi', 'perbaikan'])->default('tersedia');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'floor']);
        });

        Schema::create('leases', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('monthly_price');
            $table->unsignedTinyInteger('billing_day');
            $table->unsignedBigInteger('deposit_amount')->default(150000);
            $table->dateTime('deposit_paid_at')->nullable();
            $table->unsignedBigInteger('deposit_returned_amount')->nullable();
            $table->text('deposit_deduction_notes')->nullable();
            $table->enum('status', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('active_room_id')->storedAs("IF(status = 'aktif', room_id, NULL)")->nullable();
            $table->unsignedBigInteger('active_user_id')->storedAs("IF(status = 'aktif', user_id, NULL)")->nullable();
            $table->timestamps();

            $table->unique('active_room_id', 'uq_lease_active_room');
            $table->unique('active_user_id', 'uq_lease_active_user');
            $table->index(['room_id', 'start_date']);
            $table->index(['user_id', 'start_date']);
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lease_id')->constrained('leases')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('invoice_number', 40)->nullable()->unique();
            $table->unsignedTinyInteger('billing_month');
            $table->unsignedSmallInteger('billing_year');
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('late_fee')->default(0);
            $table->date('due_date');
            $table->enum('payment_method', ['transfer', 'tunai'])->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->enum('status', ['belum_dibayar', 'menunggu_verifikasi', 'lunas', 'ditolak'])->default('belum_dibayar');
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['lease_id', 'billing_month', 'billing_year'], 'uq_payment_lease_period');
            $table->index(['status', 'due_date']);
            $table->index(['billing_year', 'billing_month', 'status']);
            $table->index(['user_id', 'billing_year', 'billing_month']);
        });

        Schema::create('payment_proofs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->string('image_path', 255);
            $table->string('note', 255)->nullable();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->string('rejection_reason', 255)->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['payment_id', 'created_at']);
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->enum('category', ['air', 'listrik', 'ac', 'furnitur', 'kebersihan', 'lainnya']);
            $table->string('title', 120);
            $table->text('description');
            // shortcut: 1 foto per laporan kendala, buat tabel attachments polymorphic jika butuh multi-foto
            $table->string('photo_path', 255)->nullable();
            $table->enum('status', ['dilaporkan', 'dijadwalkan', 'dikerjakan', 'selesai', 'dibatalkan'])->default('dilaporkan');
            $table->dateTime('scheduled_at')->nullable();
            $table->text('technician_notes')->nullable();
            $table->string('resolution_photo_path', 255)->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['room_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('action', 60);
            $table->string('subject_type', 60);
            $table->unsignedBigInteger('subject_id');
            $table->json('properties')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('leases');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('resident_profiles');
    }
};
