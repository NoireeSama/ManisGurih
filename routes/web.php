<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Payment;
use Illuminate\Support\Facades\Route;

Route::get('/', [Customer\LandingController::class, 'index'])->name('landing');
Route::get('/toko', [Customer\TokoController::class, 'index'])->name('toko.index');
Route::get('/toko/{produk:slug}', [Customer\TokoController::class, 'show'])->name('toko.show');

Route::get('/keranjang', [Customer\KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang', [Customer\KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{produk:slug}', [Customer\KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{produk:slug}', [Customer\KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register')->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::post('/payment/midtrans/notification', Payment\MidtransNotificationController::class)
    ->middleware('throttle:midtrans')
    ->name('payment.notification');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/checkout', [Customer\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [Customer\CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pembayaran/{pesanan:kode_pesanan}', [Payment\PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pesanan:kode_pesanan}/token', [Payment\PembayaranController::class, 'token'])
        ->middleware('throttle:pembayaran')->name('pembayaran.token');
    Route::post('/pembayaran/{pesanan:kode_pesanan}/sinkron', [Payment\PembayaranController::class, 'sinkron'])
        ->middleware('throttle:pembayaran')->name('pembayaran.sinkron');

    Route::get('/pesanan', [Customer\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan:kode_pesanan}', [Customer\PesananController::class, 'show'])->name('pesanan.show');

    Route::get('/profil', [Customer\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [Customer\ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [Customer\ProfilController::class, 'password'])->name('profil.password');

    Route::get('/notifikasi', [Customer\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [Customer\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::post('/notifikasi/{notifikasi}/baca', [Customer\NotifikasiController::class, 'baca'])->name('notifikasi.baca');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', Admin\ProdukController::class)->except('show')->parameters(['produk' => 'produk']);

    Route::resource('po', Admin\PeriodePoController::class)->parameters(['po' => 'po'])->except('destroy');
    Route::post('po/{po}/tutup', [Admin\PeriodePoController::class, 'tutup'])->name('po.tutup');

    Route::get('pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{pesanan}/status', [Admin\PesananController::class, 'ubahStatus'])->name('pesanan.status');

    Route::resource('bahan', Admin\BahanBakuController::class)->parameters(['bahan' => 'bahan'])->except('show');
    Route::post('bahan/{bahan}/stok', [Admin\BahanBakuController::class, 'sesuaikanStok'])->name('bahan.stok');
    Route::get('bahan/{bahan}/riwayat', [Admin\BahanBakuController::class, 'riwayat'])->name('bahan.riwayat');

    Route::resource('supplier', Admin\SupplierController::class)->parameters(['supplier' => 'supplier'])->except('show');

    Route::resource('pembelian', Admin\PembelianController::class)->parameters(['pembelian' => 'pembelian'])->only(['index', 'create', 'store', 'show']);

    Route::resource('resep', Admin\ResepController::class)->parameters(['resep' => 'resep'])->except('show');

    Route::resource('produksi', Admin\ProduksiController::class)->parameters(['produksi' => 'produksi'])->only(['index', 'create', 'store', 'show']);
    Route::post('produksi/{produksi}/mulai', [Admin\ProduksiController::class, 'mulai'])->name('produksi.mulai');
    Route::post('produksi/{produksi}/selesai', [Admin\ProduksiController::class, 'selesai'])->name('produksi.selesai');

    Route::get('laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [Admin\LaporanController::class, 'export'])->name('laporan.export');

    Route::get('notifikasi', [Admin\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('notifikasi/baca-semua', [Admin\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::post('notifikasi/{notifikasi}/baca', [Admin\NotifikasiController::class, 'baca'])->name('notifikasi.baca');
});
