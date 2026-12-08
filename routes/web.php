<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\ExportController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login
Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Link hasil yang bisa dibuka siapa saja (untuk dibagikan)
Route::get('/hasil/{token}', [CalculationController::class, 'share'])->name('share');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk yang sudah login (peran admin ATAU user)
Route::middleware(['auth', EnsureRole::class . ':admin,user'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::view('/loading', 'loading')->name('loading');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/kalkulator-hpp', [CalculationController::class, 'calculator'])->name('hpp');
    Route::view('/simulasi-laporan', 'simulasi')->name('simulasi');
    Route::view('/panduan', 'panduan')->name('panduan');

    // Riwayat perhitungan
    Route::get('/riwayat', [CalculationController::class, 'index'])->name('riwayat');
    Route::post('/riwayat', [CalculationController::class, 'store'])->name('riwayat.store');
    Route::delete('/riwayat/{id}', [CalculationController::class, 'destroy'])->name('riwayat.destroy');

    // Export (Maatwebsite Excel + DomPDF). Rute tetap harus di atas rute {id}.
    Route::get('/riwayat/export/excel', [ExportController::class, 'excel'])->name('riwayat.excel');
    Route::get('/riwayat/export/pdf', [ExportController::class, 'pdf'])->name('riwayat.pdf');
    Route::get('/riwayat/{id}/excel', [ExportController::class, 'excelOne'])->name('riwayat.excel.one');
    Route::get('/riwayat/{id}/pdf', [ExportController::class, 'pdfOne'])->name('riwayat.pdf.one');
});

// Khusus admin (middleware peran: hanya role "admin" yang lolos, lainnya 403)
Route::middleware(['auth', EnsureRole::class . ':admin'])->prefix('admin')->group(function () {
    Route::get('/pengguna', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/pengguna/{user}', [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/log', [AdminController::class, 'logs'])->name('admin.logs');

    // CRUD data master
    Route::resource('kategori', CategoryController::class)
        ->parameters(['kategori' => 'category'])->except('show')->names('admin.categories');
    Route::resource('saluran', ChannelController::class)
        ->parameters(['saluran' => 'channel'])->except('show')->names('admin.channels');
});
