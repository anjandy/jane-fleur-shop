# Jané Fleur - Setup Instructions

## Bug yang Sudah Diperbaiki

1. **ProductController** - Sekarang mengambil data dari database (bukan dummy data)
2. **produk.blade.php** - Menampilkan produk dari DB dengan kolom yang benar (`nama_produk`, `harga`, `gambar`, `stok`)
3. **detail.blade.php** - Menampilkan detail produk dari DB, tombol "Tambah Keranjang" sudah benar
4. **cart.blade.php** - Diperbaiki kolom: `$item->product->harga` (bukan `price`), `$item->product->nama_produk` (bukan `name`), `$item->product->gambar` (bukan `image`)
5. **checkout.blade.php** - Semua input field sudah punya atribut `name`, ringkasan pesanan diambil dari keranjang nyata
6. **CheckoutController** - Total pembayaran dihitung dari `harga × quantity` di tabel products (bukan kolom `total_harga` yang tidak ada)
7. **admin/orders.blade.php** - Kolom diperbaiki: `$o->nama_lengkap` (bukan `nama_pembeli`), `$o->nomor_hp` (bukan `hp_pembeli`), tambah kolom `nomor_pesanan`
8. **AdminController** - Sekarang mengirim `$pesananTerbaru` ke dashboard view (sebelumnya variable tidak dikirim)
9. **AuthController** - Google OAuth dihapus (package Socialite tidak di-install). Role register konsisten: `customer`
10. **DatabaseSeeder** - Sekarang menjalankan `ProductSeeder` juga
11. **ProductSeeder** - Disesuaikan dengan gambar yang ada di `public/images/`
12. **IsAdmin middleware** - Sudah bersih

## Cara Setup

```bash
# 1. Buat database MySQL
mysql -u root -e "CREATE DATABASE jane_fleur;"

# 2. Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# 3. Jalankan server
php artisan serve
```

## Akun Login

| Role  | Email             | Password  |
|-------|-------------------|-----------|
| Admin | admin@jane.com    | admin123  |
| User  | budi@gmail.com    | user123   |

## Struktur Fitur

- `/` - Halaman Beranda
- `/produk` - Katalog bunga (dari database)
- `/detail/{id}` - Detail produk
- `/cart` - Keranjang belanja (harus login)
- `/checkout` - Form checkout (harus login)
- `/login` - Halaman login
- `/register` - Halaman register
- `/admin/dashboard` - Dashboard admin (harus login sebagai admin)
- `/admin/products` - Kelola produk
- `/admin/orders` - Kelola pesanan
