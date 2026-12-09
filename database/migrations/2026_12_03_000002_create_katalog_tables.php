<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 80);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('nama_bahan', 100);
            $table->string('satuan_default', 20);
            $table->timestamps();
        });

        Schema::create('resep', function (Blueprint $table) {
            $table->id('id_resep');
            $table->string('nama_resep', 100);
            $table->unsignedInteger('hasil_per_resep');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('detail_resep', function (Blueprint $table) {
            $table->id('id_detail_resep');
            $table->foreignId('id_resep')->constrained('resep', 'id_resep')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah', 10, 2);
            $table->timestamps();
            $table->unique(['id_resep', 'id_bahan']);
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_resep')->nullable()->constrained('resep', 'id_resep')->nullOnDelete();
            $table->foreignId('id_kategori')->nullable()->constrained('kategori', 'id_kategori')->nullOnDelete();
            $table->string('nama_produk', 100);
            $table->string('slug', 120)->unique();
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->string('jenis_penjualan', 30)->default('ready');
            $table->unsignedInteger('stok_ready')->default(0);
            $table->unsignedInteger('stok_minimum')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->index(['aktif', 'jenis_penjualan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
        Schema::dropIfExists('detail_resep');
        Schema::dropIfExists('resep');
        Schema::dropIfExists('bahan_baku');
        Schema::dropIfExists('kategori');
    }
};

