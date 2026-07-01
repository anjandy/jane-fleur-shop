<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tentukan nama tabelnya di database
    protected $table = 'products';

    // Kolom yang boleh diisi pas input data bunga
    protected $fillable = [
        'nama_produk', 
        'gambar', 
        'harga', 
        'stok', 
        'deskripsi'
    ];
}