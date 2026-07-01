

<?php $__env->startSection('title','Tentang Kami'); ?>

<?php $__env->startSection('content'); ?>

<section class="py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <img src="<?php echo e(asset('images/logo.png')); ?>"
                     class="img-fluid rounded shadow"
                     alt="Tentang Kami">

            </div>

            <div class="col-lg-6">

                <span class="text-pink fw-semibold">
                    Tentang Jané Fleur
                </span>

                <h2 class="section-title mt-3">

                    Flowers For Every Precious Moment

                </h2>

                <p class="text-muted">

                    Jané Fleur merupakan florist online yang menyediakan
                    berbagai rangkaian bunga segar dengan desain elegan
                    untuk berbagai momen spesial seperti wisuda,
                    ulang tahun, anniversary, wedding, hingga ucapan
                    belasungkawa.

                </p>

                <p class="text-muted">

                    Kami percaya bahwa setiap bunga memiliki makna.
                    Oleh karena itu setiap bouquet dirangkai dengan
                    penuh ketelitian menggunakan bunga berkualitas
                    terbaik agar memberikan kesan yang indah bagi
                    setiap pelanggan.

                </p>

                <a href="<?php echo e(route('produk')); ?>"
                   class="btn btn-pink mt-3">

                    Lihat Produk

                </a>

            </div>

        </div>

    </div>

</section>

<section class="py-5 bg-white">

    <div class="container">

        <h2 class="section-title text-center mb-5">

            Visi & Misi

        </h2>

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="feature-card">

                    <i class="fa-solid fa-eye"></i>

                    <h4>Visi</h4>

                    <p>

                        Menjadi florist online terpercaya di Indonesia
                        dengan pelayanan terbaik dan kualitas bunga
                        premium.

                    </p>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="feature-card">

                    <i class="fa-solid fa-bullseye"></i>

                    <h4>Misi</h4>

                    <p>

                        Memberikan produk berkualitas,
                        pengiriman tepat waktu,
                        pelayanan ramah,
                        serta pengalaman berbelanja
                        yang mudah dan nyaman.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <h2 class="section-title text-center mb-5">

            Kenapa Memilih Kami?

        </h2>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <i class="fa-solid fa-seedling"></i>

                    <h5>Bunga Segar</h5>

                    <p>
                        Selalu menggunakan bunga berkualitas terbaik.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <i class="fa-solid fa-truck-fast"></i>

                    <h5>Pengiriman Cepat</h5>

                    <p>
                        Tepat waktu dan aman sampai tujuan.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <i class="fa-solid fa-gift"></i>

                    <h5>Packaging Premium</h5>

                    <p>
                        Dikemas cantik dan eksklusif.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <i class="fa-solid fa-headset"></i>

                    <h5>Customer Service</h5>

                    <p>
                        Siap membantu setiap hari.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/tentang.blade.php ENDPATH**/ ?>