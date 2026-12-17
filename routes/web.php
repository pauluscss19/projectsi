<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Tamu (Belum Login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->name('login.submit');

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.submit');

});

/*
|--------------------------------------------------------------------------
| Rute Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    PreventBackHistory::class
])->group(function () {

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

    // Dashboard
    Route::get('/', [
        PegawaiController::class,
        'dashboard'
    ])->name('dashboard');

    // Direktori Pegawai
    Route::get('/pegawai', [
        PegawaiController::class,
        'index'
    ])->name('pegawai.index');

    // Profil Akun
    Route::get('/profil', [
        AuthController::class,
        'profile'
    ])->name('profile');

    // Ubah Password
    Route::put('/profil/password', [
        AuthController::class,
        'updatePassword'
    ])->name('profile.password');

    /*
    |--------------------------------------------------------------------------
    | Rute Khusus Administrator
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // Tambah Pegawai
        Route::get('/pegawai/create', [
            PegawaiController::class,
            'create'
        ])->name('pegawai.create');

        // Simpan Pegawai
        Route::post('/pegawai', [
            PegawaiController::class,
            'store'
        ])->name('pegawai.store');

        // Edit Pegawai
        Route::get('/pegawai/{id}/edit', [
            PegawaiController::class,
            'edit'
        ])->name('pegawai.edit');

        // Update Pegawai
        Route::put('/pegawai/{id}', [
            PegawaiController::class,
            'update'
        ])->name('pegawai.update');

        // Hapus Pegawai
        Route::delete('/pegawai/{id}', [
            PegawaiController::class,
            'destroy'
        ])->name('pegawai.destroy');

        // Daftar Pengguna
        Route::get('/pengguna', [
            UserManagementController::class,
            'index'
        ])->name('users.index');

        // Ubah Role
        Route::patch('/pengguna/{id}/role', [
            UserManagementController::class,
            'updateRole'
        ])->name('users.role');

        // Hapus Pengguna
        Route::delete('/pengguna/{id}', [
            UserManagementController::class,
            'destroy'
        ])->name('users.destroy');

    });

    // Detail Pegawai
    Route::get('/pegawai/{id}', [
        PegawaiController::class,
        'show'
    ])->name('pegawai.show');

});
