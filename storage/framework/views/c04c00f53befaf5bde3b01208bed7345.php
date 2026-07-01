<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title','Jané Fleur'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('images/logo.png')); ?>" type="image/png">
    
    <style>
        .user-name {
            font-weight: 500;
            color: #444;
        }
        .text-pink {
            color: #e67e9f !important;
        }
        /* Tombol Utama Pink */
        .btn-pink {
            background-color: #e67e9f !important;
            color: white !important;
            border: 2px solid #e67e9f !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-pink:hover {
            background-color: #d46a8b !important;
            border-color: #d46a8b !important;
        }
        /* Tombol Outline Pink */
        .btn-outline-pink {
            border: 2px solid #e67e9f !important;
            color: #e67e9f !important;
            background: transparent;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-outline-pink:hover {
            background-color: #e67e9f !important;
            color: white !important;
        }
        /* Menyamakan tinggi & padding tombol di navbar */
        .nav-btn {
            padding: 6px 20px !important;
            font-size: 14px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px; /* Mengunci tinggi tombol agar sama persis */
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand logo" href="<?php echo e(route('home')); ?>">🌸 Jané Fleur</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('produk') ? 'active' : ''); ?>" href="<?php echo e(route('produk')); ?>">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('tentang') ? 'active' : ''); ?>" href="<?php echo e(route('tentang')); ?>">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('kontak') ? 'active' : ''); ?>" href="<?php echo e(route('kontak')); ?>">Kontak</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2"> 
                <a href="#" class="text-dark me-2"><i class="fa-solid fa-magnifying-glass"></i></a>
                <a href="#" class="text-dark me-2"><i class="fa-regular fa-heart"></i></a>
                <a href="<?php echo e(route('cart')); ?>" class="text-dark me-2"><i class="fa-solid fa-cart-shopping"></i></a>
                
                <?php if(Auth::check()): ?>
                    <!-- IKON RIWAYAT PESANAN (Hanya Muncul Jika Sudah Login) -->
                    <a href="<?php echo e(route('riwayat.pesanan')); ?>" class="text-dark me-2" title="Riwayat Pesanan">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </a>

                    <span class="user-name small ms-2 me-1">
                        <i class="fa-regular fa-user text-pink me-1"></i> Halo, <?php echo e(explode(' ', Auth::user()->name)[0]); ?>!
                    </span>

                    <?php if(Auth::user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">Admin</a>
                    <?php endif; ?>

                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1" title="Keluar">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-pink rounded-pill nav-btn">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-pink rounded-pill nav-btn">Daftar</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</nav>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="footer mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <h4>🌸 Jané Fleur</h4>
                <p>Flowers for Every Precious Moment.</p>
            </div>

            <div class="col-lg-2">
                <h5>Menu</h5>
                <ul>
                    <li><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
                    <li><a href="<?php echo e(route('produk')); ?>">Produk</a></li>
                    <li><a href="<?php echo e(route('tentang')); ?>">Tentang</a></li>
                    <li><a href="<?php echo e(route('kontak')); ?>">Kontak</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h5>Kontak</h5>
                <p><i class="fa-solid fa-location-dot"></i> Tangerang Selatan</p>
                <p><i class="fa-solid fa-phone"></i> 0812-3456-7890</p>
                <p><i class="fa-solid fa-envelope"></i> info@janefleur.com</p>
            </div>

            <div class="col-lg-3">
                <h5>Media Sosial</h5>
                <div class="social">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">© 2026 Jané Fleur. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/layouts/app.blade.php ENDPATH**/ ?>