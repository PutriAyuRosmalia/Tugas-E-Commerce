<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 150);
            $table->unsignedBigInteger('id_kategori_produk')->nullable();
            $table->integer('stok')->default(0);
            $table->integer('harga_produk')->default(0);
            $table->string('foto_produk', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_kategori_produk')
                  ->references('id')
                  ->on('kategori')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
