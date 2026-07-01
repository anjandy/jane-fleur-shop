@extends('layouts.app')

@section('title', $product->nama_produk . ' - Jané Fleur')

@section('content')

<section class="py-5" style="margin-top: 40px;">
    <div class="container">

        <div class="row g-5">

            <!-- Gambar Produk -->
            <div class="col-lg-6">
                <img src="{{ asset('images/' . $product->gambar) }}"
                     alt="{{ $product->nama_produk }}"
                     class="img-fluid rounded shadow mb-3 w-100"
                     style="height: 450px; object-fit: cover;">
            </div>

            <!-- Info Produk -->
            <div class="col-lg-6">
                <span class="badge {{ $product->stok > 0 ? 'bg-success' : 'bg-danger' }} mb-3">
                    {{ $product->stok > 0 ? 'Ready Stock (' . $product->stok . ' tersisa)' : 'Stok Habis' }}
                </span>

                <h2 style="font-family: 'Playfair Display', serif;">{{ $product->nama_produk }}</h2>

                <div class="mb-3">
                    <small class="text-warning">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </small>
                    <span class="text-muted">(150 Ulasan)</span>
                </div>

                <h2 class="price mb-4 text-pink fw-bold">
                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                </h2>

                <p class="text-muted">
                    {{ $product->deskripsi ?? 'Buket bunga premium yang dirangkai menggunakan bunga segar pilihan. Cocok sebagai hadiah wisuda, ulang tahun, anniversary, wedding, maupun berbagai momen spesial lainnya.' }}
                </p>

                <hr>

                <h5>Detail Produk</h5>

                <table class="table table-borderless">
                    <tr>
                        <td width="170">Kategori</td>
                        <td>: Bouquet Premium</td>
                    </tr>
                    <tr>
                        <td>Stok Tersedia</td>
                        <td>: {{ $product->stok }} pcs</td>
                    </tr>
                </table>

                @if($product->stok > 0)
                <div class="d-grid gap-3 mt-3">
                    @auth
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-pink w-100 rounded-pill py-2 text-white fw-semibold">
                            <i class="fa-solid fa-cart-shopping me-2"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-pink w-100 rounded-pill py-2 text-white fw-semibold">
                        <i class="fa-solid fa-cart-shopping me-2"></i> Login untuk Belanja
                    </a>
                    @endauth
                </div>
                @else
                <button class="btn btn-secondary w-100 rounded-pill py-2 fw-semibold" disabled>
                    Stok Habis
                </button>
                @endif
            </div>

        </div>
    </div>
</section>

<!-- Produk Lainnya dari Database -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center mb-5">Produk Lainnya</h2>

        @php
            $lainnya = \App\Models\Product::where('id', '!=', $product->id)->inRandomOrder()->limit(4)->get();
        @endphp

        <div class="row g-4">
            @foreach($lainnya as $item)
            <div class="col-lg-3 col-md-6">
                <div class="product-card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                    <img src="{{ asset('images/' . $item->gambar) }}"
                         alt="{{ $item->nama_produk }}"
                         class="w-100"
                         style="height: 220px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-semibold text-dark mb-1">{{ $item->nama_produk }}</h6>
                        <small class="text-warning">⭐⭐⭐⭐⭐ (120)</small>
                        <p class="price mt-2 mb-2 text-pink fw-bold">Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                        <a href="{{ route('detail', $item->id) }}" class="btn btn-pink w-100 rounded-pill text-white" style="font-size: 13px;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pop-up Toast Sukses Keranjang (Sama Persis dengan Halaman Produk) -->
@if(session('success'))
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1100; margin-top: 70px;">
    <div id="cartToast" class="toast align-items-center border-0 shadow-sm" role="alert" aria-live="assertive" aria-atomic="true"
         style="background-color: #fff0f3; color: #d63384; border-radius: 12px; border-left: 4px solid #e67e9f !important;">
        <div class="d-flex py-1 align-items-center">
            <div class="toast-body fw-medium px-3">
                🌸 <strong>Sukses!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close me-3 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"
                    style="filter: invert(33%) sepia(80%) saturate(2334%) hue-rotate(313deg) brightness(91%) contrast(93%); font-size: 12px;"></button>
        </div>
    </div>
</div>

<!-- Script Pemicu Toast -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('cartToast');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
        }
    });
</script>
@endif

@endsection