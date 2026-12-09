<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_po', function (Blueprint $table) {
            $table->id('id_po');
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->string('nama', 100)->nullable();
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->unsignedInteger('kuota');
            $table->string('status', 30)->default('buka');
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('kode_pesanan', 30)->unique();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_po')->nullable()->constrained('periode_po', 'id_po')->restrictOnDelete();
            $table->date('tanggal');
            $table->date('tanggal_ambil');
            $table->decimal('total', 12, 2);
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->string('catatan', 255)->nullable();
            $table->boolean('stok_dikembalikan')->default(false);
            $table->timestamps();
            $table->index(['id_user', 'status']);
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail_pesanan');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->restrictOnDelete();
            $table->string('nama_produk', 100);
            $table->string('jenis_penjualan', 30);
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->string('metode_bayar', 50)->default('midtrans');
            $table->string('bukti_bayar', 255)->nullable();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('status_bayar', 30)->default('pending');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('midtrans_order_id', 64)->nullable()->unique();
            $table->string('snap_token', 255)->nullable();
            $table->string('midtrans_transaction_id', 64)->nullable();
            $table->string('payment_type', 40)->nullable();
            $table->string('fraud_status', 20)->nullable();
            $table->dateTime('kedaluwarsa_pada')->nullable();
            $table->json('payload_terakhir')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50);
            $table->string('keterangan', 255)->nullable();
            $table->dateTime('waktu');
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_pesanan')->nullable()->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->string('tipe', 40)->nullable();
            $table->string('judul', 120)->nullable();
            $table->text('pesan');
            $table->boolean('sudah_dibaca')->default(false);
            $table->dateTime('waktu_kirim');
            $table->index(['id_user', 'sudah_dibaca']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('periode_po');
    }
};

