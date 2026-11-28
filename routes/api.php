<?php

use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CctvRequestController;
use App\Http\Controllers\Api\V1\ComplaintController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\FinanceReportController;
use App\Http\Controllers\Api\V1\LeaseController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\ResidentController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\RoomInventoryController;
use App\Http\Controllers\Api\V1\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('api.v1.login');

    Route::middleware(['auth:sanctum', 'active', 'password.changed', 'throttle:api'])->group(function (): void {
        // Autentikasi & Profil
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.v1.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('api.v1.me');
        Route::patch('/me/password', [AuthController::class, 'updatePassword'])->name('api.v1.me.password');
        Route::patch('/me/fcm-token', [AuthController::class, 'updateFcmToken'])->name('api.v1.me.fcm');

        // Dashboard & Pengaturan
        Route::get('/dashboard', DashboardController::class)->name('api.v1.dashboard');
        Route::get('/settings', [SettingController::class, 'show'])->name('api.v1.settings.show');

        // Pengumuman kost
        Route::get('/announcements', [AnnouncementController::class, 'index']);
        Route::post('/announcements', [AnnouncementController::class, 'store'])->middleware('role:pengelola');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->middleware('role:pengelola');

        // Notifikasi
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead']);
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead']);

        // Keuangan & Pembayaran (akses bersama sesuai kepemilikan)
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::get('/payments/summary', [PaymentController::class, 'summary'])->middleware('role:pengelola');
        Route::post('/payments/generate', [PaymentController::class, 'generate'])->middleware('role:pengelola');
        Route::get('/payments/{payment}', [PaymentController::class, 'show']);
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt']);
        Route::post('/payments/{payment}/proofs', [PaymentController::class, 'uploadProof'])->middleware('role:penghuni');
        Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify'])->middleware('role:pengelola');
        Route::post('/payments/{payment}/cash', [PaymentController::class, 'recordCash'])->middleware('role:pengelola');
        Route::patch('/payments/{payment}/waive-late-fee', [PaymentController::class, 'waiveLateFee'])->middleware('role:pengelola');

        // Pelaporan Kendala
        Route::get('/complaints', [ComplaintController::class, 'index']);
        Route::post('/complaints', [ComplaintController::class, 'store'])->middleware('role:penghuni');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show']);
        Route::patch('/complaints/{complaint}/cancel', [ComplaintController::class, 'cancel'])->middleware('role:penghuni');
        Route::patch('/complaints/{complaint}/schedule', [ComplaintController::class, 'schedule'])->middleware('role:pengelola');
        Route::patch('/complaints/{complaint}/start', [ComplaintController::class, 'start'])->middleware('role:pengelola');
        Route::post('/complaints/{complaint}/resolve', [ComplaintController::class, 'resolve'])->middleware('role:pengelola');

        // Paket (Fase 2)
        Route::get('/packages', [PackageController::class, 'index']);
        Route::post('/packages', [PackageController::class, 'store'])->middleware('role:pengelola');
        Route::get('/packages/{package}', [PackageController::class, 'show']);
        Route::patch('/packages/{package}/pickup', [PackageController::class, 'pickup'])->middleware('role:pengelola');

        // Inventaris Kamar (Fase 2 - GET boleh diakses penghuni kamarnya sendiri)
        Route::get('/rooms/{room}/inventories', [RoomInventoryController::class, 'index']);

        // Permintaan CCTV (Fase 2)
        Route::get('/cctv-requests', [CctvRequestController::class, 'index']);
        Route::post('/cctv-requests', [CctvRequestController::class, 'store'])->middleware('role:penghuni');
        Route::get('/cctv-requests/{cctvRequest}', [CctvRequestController::class, 'show']);
        Route::patch('/cctv-requests/{cctvRequest}/process', [CctvRequestController::class, 'process'])->middleware('role:pengelola');

        // Khusus Pengelola / Admin
        Route::middleware('role:pengelola')->group(function (): void {
            Route::patch('/settings', [SettingController::class, 'update']);

            // Kamar
            Route::get('/rooms', [RoomController::class, 'index']);
            Route::post('/rooms', [RoomController::class, 'store']);
            Route::get('/rooms/{room}', [RoomController::class, 'show']);
            Route::patch('/rooms/{room}', [RoomController::class, 'update']);
            Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);
            Route::get('/rooms/{room}/leases', [RoomController::class, 'leases']);
            Route::get('/rooms/{room}/complaints', [RoomController::class, 'complaints']);

            // Inventaris CRUD
            Route::post('/rooms/{room}/inventories', [RoomInventoryController::class, 'store']);
            Route::patch('/inventories/{inventory}', [RoomInventoryController::class, 'update']);
            Route::delete('/inventories/{inventory}', [RoomInventoryController::class, 'destroy']);
            Route::get('/inventories/{inventory}/logs', [RoomInventoryController::class, 'logs']);
            Route::post('/inventories/{inventory}/logs', [RoomInventoryController::class, 'storeLog']);

            // Penghuni & Kontrak Sewa
            Route::get('/residents', [ResidentController::class, 'index']);
            Route::post('/residents', [ResidentController::class, 'store']);
            Route::get('/residents/{resident}', [ResidentController::class, 'show']);
            Route::patch('/residents/{resident}', [ResidentController::class, 'update']);
            Route::post('/residents/{resident}/ktp', [ResidentController::class, 'uploadKtp']);
            Route::get('/residents/{resident}/ktp', [ResidentController::class, 'showKtp']);
            Route::post('/residents/{resident}/reset-password', [ResidentController::class, 'resetPassword']);
            Route::get('/residents/{resident}/leases', [ResidentController::class, 'leases']);

            Route::post('/leases', [LeaseController::class, 'store']);
            Route::get('/leases/{lease}', [LeaseController::class, 'show']);
            Route::post('/leases/{lease}/move', [LeaseController::class, 'move']);
            Route::post('/leases/{lease}/checkout', [LeaseController::class, 'checkout']);

            // Pengeluaran & Laporan Keuangan (Fase 2)
            Route::get('/expenses', [FinanceReportController::class, 'expenses']);
            Route::post('/expenses', [FinanceReportController::class, 'storeExpense']);
            Route::get('/reports/financial', [FinanceReportController::class, 'report']);
            Route::get('/reports/financial/export', [FinanceReportController::class, 'export']);
        });
    });
});
