<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalManagerController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
});

Route::middleware(['auth', 'role:sector_head'])->group(function () {
    Route::get('/dashboard/sector', [DashboardController::class, 'sector'])->name('dashboard.sector');
});

Route::middleware(['auth', 'role:branch_manager'])->group(function () {
    Route::get('/dashboard/manager', [DashboardController::class, 'manager'])->name('dashboard.manager');
});

// Semua role yang login: lihat tamu, agenda, & dokumen
Route::middleware(['auth'])->group(function () {
    Route::get('tamu', [TamuController::class, 'index'])->name('tamu.index');
    Route::get('tamu/{tamu}', [TamuController::class, 'show'])->name('tamu.show')->whereNumber('tamu');
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('agenda/{agenda}', [AgendaController::class, 'show'])->name('agenda.show')->whereNumber('agenda');
    
    // Dokumen & Arsip
    Route::get('dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::post('dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::delete('dokumen/{dokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');

    // Profil User
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Sector Head & Admin: input tamu
Route::middleware(['auth', 'role:admin,sector_head'])->group(function () {
    Route::get('tamu/create', [TamuController::class, 'create'])->name('tamu.create');
    Route::post('tamu', [TamuController::class, 'store'])->name('tamu.store');
    Route::get('tamu/{tamu}/edit', [TamuController::class, 'edit'])->name('tamu.edit');
    Route::put('tamu/{tamu}', [TamuController::class, 'update'])->name('tamu.update');
    Route::patch('tamu/{tamu}/status', [TamuController::class, 'updateStatus'])->name('tamu.status');
    Route::delete('tamu/{tamu}', [TamuController::class, 'destroy'])->name('tamu.destroy');
});

// Admin only: buat & kelola agenda, kelola user
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
    Route::post('agenda', [AgendaController::class, 'store'])->name('agenda.store');
    Route::get('agenda/{agenda}/edit', [AgendaController::class, 'edit'])->name('agenda.edit');
    Route::put('agenda/{agenda}', [AgendaController::class, 'update'])->name('agenda.update');
    Route::delete('agenda/{agenda}', [AgendaController::class, 'destroy'])->name('agenda.destroy');
    Route::resource('user', UserController::class);

    // Kelola Jadwal BM oleh Admin
    Route::resource('jadwal', JadwalManagerController::class)->except(['show', 'create', 'edit']);
    Route::post('jadwal/{jadwal}/remind', [JadwalManagerController::class, 'sendReminder'])->name('jadwal.remind');
});

// Branch Manager only: approve/tolak agenda
Route::middleware(['auth', 'role:branch_manager'])->group(function () {
    Route::patch('agenda/{agenda}/approve', [AgendaController::class, 'approve'])->name('agenda.approve');
    Route::patch('agenda/{agenda}/reject', [AgendaController::class, 'reject'])->name('agenda.reject');

    // Branch Manager melihat jadwalnya sendiri
    Route::get('jadwal-saya', [JadwalManagerController::class, 'index'])->name('jadwal.manager');
});