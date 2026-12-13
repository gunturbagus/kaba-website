<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RiwayatController;
use App\Http\Middleware\PastikanPelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Dipanggil Vercel Cron setiap hari (pengganti `php artisan schedule:run`)
Route::get('/cron/pesanan-langganan', function (Request $request) {
    $rahasia = config('kaba.cron_secret');
    abort_unless($rahasia && hash_equals($rahasia, (string) $request->bearerToken()), 401);
    abort_unless(Artisan::call('kaba:pesanan-langganan') === 0, 500);

    return response()->json(['ok' => true]);
});

// Halaman publik
Route::get('/', [HalamanController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/jadwal', [HalamanController::class, 'jadwal'])->name('jadwal');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{product}', [MenuController::class, 'show'])->name('menu.show');
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan.index');

// Autentikasi pelanggan (admin login lewat /admin)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});
Route::post('/keluar', [AuthController::class, 'keluar'])->middleware('auth')->name('logout');

// Khusus pelanggan yang sudah login
Route::middleware(['auth', PastikanPelanggan::class])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{kunci}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{kunci}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('checkout');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{order}', [RiwayatController::class, 'show'])->name('riwayat.show');

    Route::post('/langganan', [LanggananController::class, 'store'])->name('langganan.store');
    Route::patch('/langganan/{subscription}', [LanggananController::class, 'status'])->name('langganan.status');

    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});
