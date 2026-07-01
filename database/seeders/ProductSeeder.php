<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Peony Bouquet',
                'gambar'      => 'peony.jpg',
                'harga'       => 400000,
                'stok'        => 15,
                'deskripsi'   => 'Bouquet peony premium yang memukau, melambangkan kemewahan dan keromantisan. Cocok untuk wedding, anniversary, maupun hadiah spesial.',
            ],
            [
                'nama_produk' => 'Rose Bouquet',
                'gambar'      => 'rose.jpg',
                'harga'       => 250000,
                'stok'        => 20,
                'deskripsi'   => 'Bouquet mawar segar pilihan yang elegan dan penuh makna. Sempurna untuk ungkapan cinta dan kasih sayang.',
            ],
            [
                'nama_produk' => 'Pink Tulip',
                'gambar'      => 'tulip.jpg',
                'harga'       => 300000,
                'stok'        => 18,
                'deskripsi'   => 'Rangkaian tulip merah muda yang lembut dan menawan. Hadiah terbaik untuk ulang tahun dan wisuda.',
            ],
            [
                'nama_produk' => 'White Lily',
                'gambar'      => 'lily.jpg',
                'harga'       => 275000,
                'stok'        => 12,
                'deskripsi'   => 'Bunga lily putih premium yang melambangkan kesucian dan kemewahan. Cocok untuk berbagai momen istimewa.',
            ],
            [
                'nama_produk' => 'Sunflower Bouquet',
                'gambar'      => 'sunflower.jpg',
                'harga'       => 225000,
                'stok'        => 25,
                'deskripsi'   => 'Bunga matahari cerah yang membawa semangat dan kebahagiaan. Hadiah menyenangkan untuk teman dan keluarga.',
            ],
            [
                'nama_produk' => 'Blue Hydrangea',
                'gambar'      => 'blue hydrangea.jpg',
                'harga'       => 350000,
                'stok'        => 10,
                'deskripsi'   => 'Bunga hydrangea biru yang langka dan memesona. Pilihan unik untuk hadiah yang tak terlupakan.',
            ],
            [
                'nama_produk' => 'Red Rose Premium',
                'gambar'      => 'red rose.jpg',
                'harga'       => 320000,
                'stok'        => 20,
                'deskripsi'   => 'Mawar merah premium grade A yang melambangkan cinta sejati. Buket romantis untuk pasangan tersayang.',
            ],
            [
                'nama_produk' => 'Lavender Dream',
                'gambar'      => 'lavender.jpg',
                'harga'       => 280000,
                'stok'        => 14,
                'deskripsi'   => 'Rangkaian lavender harum nan indah, memberikan ketenangan dan aroma yang memikat. Cocok sebagai dekorasi ruangan.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
