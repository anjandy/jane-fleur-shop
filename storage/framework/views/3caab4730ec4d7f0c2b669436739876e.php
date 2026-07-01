

<?php $__env->startSection('title', 'Jane Fleur'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero py-5">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <span class="text-pink fw-semibold">🌸 Florist Online Premium</span>

                <h1 class="mt-3">
                    Flowers For Every
                    <span class="text-pink">Precious Moment</span>
                </h1>

                <p class="mt-4 mb-4">
                    Jané Fleur menyediakan berbagai rangkaian bunga segar untuk wisuda, ulang tahun, anniversary, wedding, hingga berbagai momen spesial lainnya.
                </p>

                <a href="<?php echo e(route('produk')); ?>" class="btn btn-pink me-2">
                    Belanja Sekarang
                </a>

                <a href="<?php echo e(route('tentang')); ?>" class="btn btn-outline-dark">
                    Pelajari Lebih Lanjut
                </a>

            </div>

            <div class="col-lg-6 text-center">
                <img src="<?php echo e(asset('images/hero.jpeg')); ?>" class="hero-img" alt="Hero">
            </div>

        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <h2 class="section-title text-center mb-5">
            Kategori
        </h2>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <h5>Wisuda</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <i class="fa-solid fa-cake-candles"></i>
                    <h5>Ulang Tahun</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <i class="fa-solid fa-heart"></i>
                    <h5>Anniversary</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <i class="fa-solid fa-ring"></i>
                    <h5>Wedding</h5>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="py-5 bg-white">

    <div class="container">

        <h2 class="section-title text-center mb-5">
            Produk Terlaris
        </h2>

        <div class="row g-4">

            <?php
            // Memasukkan ID asli database pada kolom pertama masing-masing produk
            $produk = [
                [2, 'Rose Bouquet', 'rose.jpg', '250.000'],
                [3, 'Pink Tulip', 'tulip.jpg', '300.000'],
                [4, 'White Lily', 'lily.jpg', '275.000'],
                [5, 'Sunflower', 'sunflower.jpg', '225.000']
            ];
            ?>

            <?php $__currentLoopData = $produk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="col-lg-3 col-md-6">

                <div class="product-card">

                    <img src="<?php echo e(asset('images/'.$item[2])); ?>" alt="<?php echo e($item[1]); ?>">

                    <div class="p-3">

                        <h5><?php echo e($item[1]); ?></h5>

                        <small>
                            ⭐⭐⭐⭐⭐ (120)
                        </small>

                        <p class="price mt-2">
                            Rp<?php echo e($item[3]); ?>

                        </p>

                        <a href="<?php echo e(route('detail', $item[0])); ?>" class="btn btn-pink w-100">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

</section>

<section class="promo">
    <div class="container">
        <div class="promo-box">
            <div>
                <h2>Diskon 20%</h2>
                <p class="mb-0">
                    Untuk pembelian pertama seluruh bouquet bunga.
                </p>
            </div>
            <a href="<?php echo e(route('produk')); ?>" class="btn btn-pink">Belanja Sekarang</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <h2 class="section-title text-center mb-5">
            Kenapa Memilih Kami?
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="fa-solid fa-seedling"></i>
                    <h5>Bunga Segar</h5>
                    <p>
                        Seluruh bunga dipetik langsung dari supplier terpercaya.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="fa-solid fa-truck-fast"></i>
                    <h5>Pengiriman Cepat</h5>
                    <p>
                        Pengiriman tepat waktu untuk setiap momen spesial Anda.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card">
                    <i class="fa-solid fa-gift"></i>
                    <h5>Packaging Premium</h5>
                    <p>
                        Dikemas cantik sehingga siap dijadikan hadiah.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<section class="py-5 bg-white">

    <div class="container">

        <h2 class="section-title text-center mb-5">
            Testimoni Pelanggan
        </h2>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="testimonial-card">
                    ⭐⭐⭐⭐⭐
                    <p class="mt-3">
                        Bunganya sangat segar dan pengirimannya cepat.
                    </p>
                    <strong>Rahil</strong>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="testimonial-card">
                    ⭐⭐⭐⭐⭐
                    <p class="mt-3">
                        Packaging cantik, cocok dijadikan hadiah wisuda.
                    </p>
                    <strong>Nadya</strong>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="testimonial-card">
                    ⭐⭐⭐⭐⭐
                    <p class="mt-3">
                        Pelayanan ramah dan kualitas bunga sangat bagus.
                    </p>
                    <strong>Kenzo</strong>
                </div>
            </div>

        </div>

    </div>

</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/home.blade.php ENDPATH**/ ?>