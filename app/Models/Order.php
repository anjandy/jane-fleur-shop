<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    // Kolom penampung data checkout dari form
    protected $fillable = [
        'user_id', 
        'nomor_pesanan', 
        'nama_lengkap', 
        'nomor_hp', 
        'alamat', 
        'kota', 
        'kode_pos', 
        'payment_method', 
        'total_pembayaran', 
        'status'
    ];
}