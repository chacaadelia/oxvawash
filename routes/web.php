<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\PemasukanPelangganController;

Route::get('/', function () {
    return view('welcome');
});

// Semua yang sudah login
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFILE (SEMUA USER)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD (SEMUA ROLE)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:customer|admin|super_admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // CUSTOMER
        Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN & SUPER ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin|super_admin')->group(function () {

        Route::get('/customer/cetak-pdf', [CustomerController::class, 'cetakPdf'])->name('customer.cetak-pdf');
        Route::resource('customer', CustomerController::class);

        Route::resource('service', ServiceController::class);

        Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
        Route::put('/transaksi/{id}/selesai', [TransaksiController::class, 'updateStatusSelesai'])->name('transaksi.selesai');

        Route::get('pemasukan', [PemasukanPelangganController::class, 'index'])->name('pemasukan.index');
        Route::get('pemasukan-export-pdf', [PemasukanPelangganController::class, 'exportPdf'])->name('pemasukan.exportPdf');

        // selain create & store (khusus admin)
        Route::resource('transaksi', TransaksiController::class)->except(['create', 'store']);
    });


    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super_admin')->prefix('superadmin')->group(function () {

        Route::get('/users', [UserRoleController::class, 'index'])->name('superadmin.users');
        Route::patch('/users/{user}/promote', [UserRoleController::class, 'promote'])->name('superadmin.promote');
        Route::patch('/users/{user}/demote', [UserRoleController::class, 'demote'])->name('superadmin.demote');
        Route::patch('/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('superadmin.updateRole');
    });

});

require __DIR__.'/auth.php';