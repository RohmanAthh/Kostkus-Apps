<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_inventories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('item_name', 100);
            $table->string('brand_or_code', 80)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('condition', ['baik', 'perlu_servis', 'rusak'])->default('baik');
            $table->date('last_checked_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inventory_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('room_inventory_id')->constrained('room_inventories')->restrictOnDelete();
            $table->foreignId('complaint_id')->nullable()->constrained('complaints')->restrictOnDelete();
            $table->enum('action', ['ditambahkan', 'diperbaiki', 'diganti', 'dihapus']);
            $table->text('description');
            $table->unsignedBigInteger('cost')->default(0);
            $table->foreignId('performed_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('packages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('courier_name', 60);
            $table->string('tracking_number', 80)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['menunggu_diambil', 'sudah_diambil'])->default('menunggu_diambil');
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('received_at');
            $table->dateTime('picked_up_at')->nullable();
            $table->string('picked_up_by_name', 100)->nullable();
            $table->foreignId('handed_over_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'received_at']);
        });

        Schema::create('cctv_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->date('incident_date');
            $table->time('time_range_start');
            $table->time('time_range_end');
            $table->string('camera_area', 100);
            $table->text('reason');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'selesai'])->default('diajukan');
            $table->text('footage_url')->nullable();
            $table->dateTime('footage_expires_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('expenses', function (Blueprint $table): void {
            $table->id();
            $table->enum('category', ['perbaikan', 'listrik', 'air', 'gaji', 'lainnya']);
            $table->unsignedBigInteger('amount');
            $table->date('spent_at');
            $table->string('description', 255);
            $table->string('receipt_path', 255)->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['spent_at', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('cctv_requests');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('inventory_logs');
        Schema::dropIfExists('room_inventories');
    }
};
