<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryController;

    // --- LANDING PAGE ---
    Route::get('/', function () { 
    return view('welcome'); 
    })->name('welcome');

    // --- AUTHENTICATION ---
    Route::get('/daftar', function () { 
    return view('auth.register'); 
    })->name('register');
    Route::post('/register', [LaundryController::class, 'register'])->name('register.post');

    Route::get('/login', function () { 
    return view('auth.login'); 
    })->name('login');
    Route::post('/login', [LaundryController::class, 'login'])->name('login.post');
    Route::post('/logout', [LaundryController::class, 'logout'])->name('logout');

    // --- FITUR SETELAH LOGIN ---
    Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/laundry', [LaundryController::class, 'index'])->name('laundry.index');
    Route::get('/pegawai/dashboard', [LaundryController::class, 'pegawaiDashboard'])->name('pegawai.dashboard');
    Route::get('/owner/dashboard', [LaundryController::class, 'ownerDashboard'])->name('owner.dashboard');

    // Transaksi & Fitur Umum
    Route::post('/laundry/tambah', [LaundryController::class, 'store'])->name('laundry.tambah');
    Route::get('/laundry/update/{id}', [LaundryController::class, 'updateStatus'])->name('laundry.update');
    Route::delete('/laundry/hapus/{id}', [LaundryController::class, 'hapus'])->name('laundry.hapus');
    Route::get('/laundry/bayar/{id}', [LaundryController::class, 'bayar'])->name('laundry.bayar');
    Route::get('/laundry/status', [LaundryController::class, 'statusCucian'])->name('laundry.status');
    Route::get('/laundry/struk/{id}', [LaundryController::class, 'struk'])->name('laundry.struk');
    
    // Data Pegawai (Owner only - pakai middleware role)
    Route::get('/laundry/pegawai', [LaundryController::class, 'pegawai'])
        ->name('laundry.pegawai')
        ->middleware('role:owner');
    
    // Laporan & Export (Owner only)
    Route::get('/laundry/laporan', [LaundryController::class, 'laporan'])
        ->name('laundry.laporan')
        ->middleware('role:owner');
    Route::get('/export-excel', [LaundryController::class, 'exportExcel'])
        ->name('laundry.excel')
        ->middleware('role:owner');
    Route::get('/laundry/cetak', [LaundryController::class, 'cetak'])
        ->name('laundry.cetak')
        ->middleware('role:owner');
    
    // Hapus Pegawai (Owner only)
    Route::delete('/laundry/pegawai/{id}', [LaundryController::class, 'hapusPegawai'])
        ->name('laundry.hapus_pegawai')
        ->middleware('role:owner');

    // Gunakan metode PUT untuk update data
    Route::put('/laundry/update-data/{id}', [LaundryController::class, 'updateData'])->name('laundry.update_data');
});