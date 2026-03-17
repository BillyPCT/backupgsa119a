<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Produk Masuk (Stok Masuk)
        Schema::create('produk_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('restrict');
            $table->integer('jumlah');
            $table->decimal('harga_beli', 15, 2);
            $table->decimal('total_harga', 15, 2)->storedAs('jumlah * harga_beli');
            $table->string('supplier')->nullable();
            $table->date('tanggal_masuk');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });

        // Tabel Produk Keluar (Stok Keluar)
        Schema::create('produk_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('restrict');
            $table->integer('jumlah');
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('total_harga', 15, 2)->storedAs('jumlah * harga_jual');
            $table->enum('tipe_keluar', ['penjualan', 'retur', 'rusak', 'lainnya'])->default('penjualan');
            $table->date('tanggal_keluar');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_keluar');
        Schema::dropIfExists('produk_masuk');
    }
};