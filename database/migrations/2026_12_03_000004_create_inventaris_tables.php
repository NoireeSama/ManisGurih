<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('harga_bahan', function (Blueprint $table) {
            $table->id('id_harga');
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->cascadeOnDelete();
            $table->foreignId('id_supplier')->constrained('supplier', 'id_supplier')->cascadeOnDelete();
            $table->decimal('harga_satuan', 12, 2);
            $table->string('status_harga', 20)->default('aktif');
            $table->date('tanggal_berlaku');
            $table->date('tanggal_berakhir')->nullable();
            $table->timestamps();
        });

        Schema::create('stok_bahan', function (Blueprint $table) {
            $table->id('id_stok_bahan');
            $table->foreignId('id_bahan')->unique()->constrained('bahan_baku', 'id_bahan')->cascadeOnDelete();
            $table->decimal('stok_tersedia', 10, 2)->default(0);
            $table->decimal('stok_minimum', 10, 2)->default(0);
            $table->date('tanggal_update');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('pembelian_bahan', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_supplier')->constrained('supplier', 'id_supplier')->restrictOnDelete();
            $table->date('tanggal');
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });

        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id('id_detail_pembelian');
            $table->foreignId('id_pembelian')->constrained('pembelian_bahan', 'id_pembelian')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah', 10, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id('id_riwayat_stok');
            $table->foreignId('id_bahan')->nullable()->constrained('bahan_baku', 'id_bahan')->cascadeOnDelete();
            $table->foreignId('id_produk')->nullable()->constrained('produk', 'id_produk')->cascadeOnDelete();
            $table->string('jenis_perubahan', 30);
            $table->decimal('jumlah', 10, 2);
            $table->string('keterangan', 255)->nullable();
            $table->dateTime('waktu');
            $table->index('waktu');
        });

        Schema::create('produksi', function (Blueprint $table) {
            $table->id('id_produksi');
            $table->foreignId('id_po')->nullable()->constrained('periode_po', 'id_po')->nullOnDelete();
            $table->date('tanggal_produksi');
            $table->string('status_produksi', 30)->default('rencana');
            $table->boolean('bahan_terpotong')->default(false);
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('penggunaan_bahan', function (Blueprint $table) {
            $table->id('id_penggunaan');
            $table->foreignId('id_produksi')->constrained('produksi', 'id_produksi')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah_dipakai', 10, 2);
            $table->dateTime('waktu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_bahan');
        Schema::dropIfExists('produksi');
        Schema::dropIfExists('riwayat_stok');
        Schema::dropIfExists('detail_pembelian');
        Schema::dropIfExists('pembelian_bahan');
        Schema::dropIfExists('stok_bahan');
        Schema::dropIfExists('harga_bahan');
        Schema::dropIfExists('supplier');
    }
};

