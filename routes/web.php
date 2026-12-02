<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\LaporanController;
use App\Models\Obat;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendOtp'])->name('password.email');
    Route::get('/verifikasi-otp', [AuthController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/verifikasi-otp', [AuthController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/', function () {
        $warningDays = (int) (Setting::query()->value('hari_peringatan_kedaluwarsa') ?: 30);

        $totalJenisObat = Obat::count();
        $totalStok = Obat::sum('stok');
        $obatMenipis = Obat::whereColumn('stok', '<=', 'stok_minimum')->count();
        $obatHampirKedaluwarsa = Obat::whereNotNull('tanggal_kedaluwarsa')
            ->whereDate('tanggal_kedaluwarsa', '<=', now()->addDays($warningDays))
            ->count();

        $peringatanObat = Obat::where(function ($query) use ($warningDays) {
            $query->whereColumn('stok', '<=', 'stok_minimum')
                ->orWhere(function ($query) use ($warningDays) {
                    $query->whereNotNull('tanggal_kedaluwarsa')
                        ->whereDate('tanggal_kedaluwarsa', '<=', now()->addDays($warningDays));
                });
        })->orderByRaw('tanggal_kedaluwarsa IS NULL, tanggal_kedaluwarsa ASC')->limit(20)->get();


        return view('dashboard', compact(
            'totalJenisObat',
            'totalStok',
            'obatMenipis',
            'obatHampirKedaluwarsa',
            'peringatanObat',
            'warningDays'
        ));
    })->name('dashboard');

    Route::get('/obats', [ObatController::class, 'index'])->name('obats.index');

    Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])->name('stock-movements.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/obats/create', [ObatController::class, 'create'])->name('obats.create');
    Route::post('/obats', [ObatController::class, 'store'])->name('obats.store');
    Route::get('/obats/{obat}/edit', [ObatController::class, 'edit'])->name('obats.edit');
    Route::put('/obats/{obat}', [ObatController::class, 'update'])->name('obats.update');
    Route::delete('/obats/{obat}', [ObatController::class, 'destroy'])->name('obats.destroy');

    Route::resource('petugas', PetugasController::class)->except(['show']);
});

Route::get('/obats/{obat}', [ObatController::class, 'show'])
    ->middleware(['auth', 'role:admin,petugas'])
    ->name('obats.show');

// Route Pengaturan
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfile'])->name('pengaturan.profile');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
    Route::put('/pengaturan/sistem', [PengaturanController::class, 'updateSystem'])
        ->middleware('role:admin')
        ->name('pengaturan.system');
});

// Route Laporan
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});
