<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PERBAIKAN: Mengubah Route::create menjadi Schema::create
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (siapa yang punya keranjang)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Menghubungkan ke tabel products/produk (bunga apa yang dimasukkan)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            // Jumlah bunga yang dibeli
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};