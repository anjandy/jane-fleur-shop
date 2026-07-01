<?php $__env->startSection('title', 'Produk - Jané Fleur'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="margin-top: 40px;">
    <div class="container">
        <!-- Header Halaman -->
        <div class="text-center mb-5">
            <h1 class="section-title" style="font-family: 'Playfair Display', serif;">Koleksi Bunga</h1>
            <p class="text-muted">Temukan rangkaian bunga terbaik untuk setiap momen spesial.</p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-3">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari produk..." oninput="filterProduk()">
            </div>
            <div class="col-lg-4">
                <select class="form-select" onchange="filterProduk()">
                    <option selected>Semua Kategori</option>
                    <option>Wisuda</option>
                    <option>Ulang Tahun</option>
                    <option>Wedding</option>
                    <option>Anniversary</option>
                </select>
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="row g-4" id="productGrid">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-3 col-md-6 product-item">
                <div class="product-card border-0 shadow-sm rounded-3 overflow-hidden bg-white h-100">
                    <img src="<?php echo e(asset('images/'.$product->gambar)); ?>" 
                         alt="<?php echo e($product->nama_produk); ?>" 
                         class="w-100" 
                         style="height: 250px; object-fit: cover;">

                    <div class="p-3 d-flex flex-column">
                        <div class="mb-2">
                            <?php if($product->stok <= 0): ?>
                                <span class="badge bg-secondary rounded-pill px-3 py-1.5" style="font-size: 11px; font-weight: 600;">Habis Terjual</span>
                            <?php elseif($product->stok <= 3): ?>
                                <span class="badge bg-danger rounded-pill px-3 py-1.5 text-white" style="font-size: 11px; font-weight: 600;">Sisa <?php echo e($product->stok); ?>!</span>
                            <?php else: ?>
                                <span class="badge rounded-pill px-3 py-1.5" style="background-color: #d27c91; color: white; font-size: 11px; font-weight: 600;">Ready Stock</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-semibold text-dark mb-1"><?php echo e($product->nama_produk); ?></h5>
                        
                        <div class="mb-2">
                            <small class="text-warning"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></small>
                            <small class="text-muted">(150)</small>
                        </div>

                        <h4 class="price text-pink fw-bold mb-3">Rp<?php echo e(number_format($product->harga, 0, ',', '.')); ?></h4>

                        <div class="d-grid gap-2 mt-auto">
                            <a href="<?php echo e(route('detail', $product->id)); ?>" class="btn btn-outline-dark btn-sm py-2 rounded-pill" style="font-size: 13px; font-weight: 500;">Detail Produk</a>
                            
                            <?php if($product->stok > 0): ?>
                                <?php if(auth()->guard()->check()): ?>
                                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" class="m-0 d-grid">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-pink btn-sm py-2 rounded-pill text-white" style="font-size: 13px; font-weight: 500;">
                                        <i class="fa-solid fa-cart-shopping me-1"></i> Tambah Keranjang
                                    </button>
                                </form>
                                <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-pink btn-sm py-2 rounded-pill text-white" style="font-size: 13px; font-weight: 500;">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Tambah Keranjang
                                </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm py-2 rounded-pill" disabled style="font-size: 13px;">Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-seedling text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-semibold">Belum ada produk tersedia</h4>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Toast Notification (Pink Tema) -->
<?php if(session('success')): ?>
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1100; margin-top: 70px;">
    <div id="cartToast" class="toast align-items-center border-0 shadow-sm" role="alert" aria-live="assertive" aria-atomic="true"
         style="background-color: #fff0f3; color: #d63384; border-radius: 12px; border-left: 4px solid #e67e9f !important;">
        <div class="d-flex py-1 align-items-center">
            <div class="toast-body fw-medium px-3">
                🌸 <strong>Sukses!</strong> <?php echo e(session('success')); ?>

            </div>
            <button type="button" class="btn-close me-3 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"
                    style="filter: invert(33%) sepia(80%) saturate(2334%) hue-rotate(313deg) brightness(91%) contrast(93%); font-size: 12px;"></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('cartToast');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
        }
    });
</script>
<?php endif; ?>

<!-- Script Live Search -->
<script>
function filterProduk() {
    var input = document.getElementById('searchInput').value.toLowerCase();
    var items = document.querySelectorAll('.product-item');
    items.forEach(function(item) {
        var name = item.querySelector('h5').textContent.toLowerCase();
        item.style.display = name.includes(input) ? '' : 'none';
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/produk.blade.php ENDPATH**/ ?>