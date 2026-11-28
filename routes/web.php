<?php

use App\Http\Controllers\Web\AdminWebController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::view('/docs', 'docs')->name('docs');
Route::get('/demo', [AdminWebController::class, 'demo'])->name('demo');
Route::get('/demo/enter/{role}', [AdminWebController::class, 'demoEnter'])
    ->whereIn('role', ['pengelola', 'penghuni'])
    ->name('demo.enter');
Route::get('/login', [AdminWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminWebController::class, 'login'])->name('login.submit');

Route::prefix('admin')->group(function (): void {
    Route::get('/login', [AdminWebController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminWebController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminWebController::class, 'logout'])->name('admin.logout');
    Route::get('/', [AdminWebController::class, 'dashboard'])
        ->middleware(['auth', 'role:pengelola'])
        ->name('admin.dashboard');
});

Route::prefix('penghuni')->group(function (): void {
    Route::post('/logout', [AdminWebController::class, 'logout'])->name('penghuni.logout');
    Route::get('/', [AdminWebController::class, 'penghuniDashboard'])
        ->middleware(['auth', 'role:penghuni'])
        ->name('penghuni.dashboard');
});
