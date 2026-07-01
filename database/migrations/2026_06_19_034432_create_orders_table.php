<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nomor_pesanan')->unique(); // Untuk nomor #JF000001
            $table->string('nama_lengkap');
            $table->string('nomor_hp');
            $table->text('alamat');
            $table->string('kota');
            $table->string('kode_pos');
            $table->string('payment_method');
            $table->integer('total_pembayaran');
            $table->string('status')->default('Diproses'); // Status awal pesanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};