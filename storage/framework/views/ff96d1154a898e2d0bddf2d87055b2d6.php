

<?php $__env->startSection('title', 'Admin Dashboard - Jané Fleur'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Premium Balanced Typography & Layout */
    .font-playfair {
        font-family: 'Playfair Display', Georgia, serif;
    }
    .gradient-banner {
        background: linear-gradient(135deg, #ffe5ec 0%, #fbc4d2 100%);
        border-radius: 16px;
        border: none;
    }
    .stat-card {
        border: 1px solid rgba(0, 0, 0, 0.04);
        border-radius: 14px;
        transition: all 0.25s ease;
        background: #ffffff;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(210, 124, 145, 0.08) !important;
    }
    .text-pink-premium {
        color: #d27c91;
    }
    .bg-pink-light {
        background-color: #fff0f3;
    }
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    
    /* Perbaikan Ukuran & Ketebalan Tabel */
    .table-container {
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
    }
    .table-premium th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #666666;
        font-weight: 600;
        padding: 14px 16px;
        border-bottom: 1px solid #ededed;
    }
    .table-premium td {
        padding: 14px 16px;
        color: #444444;
        border-bottom: 1px solid #f8f8f8;
        font-size: 13.5px;
    }

    /* Badge Status Seimbang (Tanpa Emoji) */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .status-pending { border: 1px solid #ffecc7; color: #b76e00; background: #fffcf5; }
    .status-pending .status-dot { background: #b76e00; }
    
    .status-process { border: 1px solid #b8daff; color: #004085; background: #f8faff; }
    .status-process .status-dot { background: #004085; }
    
    .status-shipping { border: 1px solid #bee5eb; color: #0c5460; background: #f8fdfd; }
    .status-shipping .status-dot { background: #0c5460; }
    
    .status-completed { border: 1px solid #c3e6cb; color: #155724; background: #f8fff9; }
    .status-completed .status-dot { background: #155724; }
</style>

<div class="container-fluid p-0">
    
    <!-- Banner Utama -->
    <div class="card gradient-banner p-4 p-md-5 mb-4 shadow-sm position-relative overflow-hidden">
        <div class="position-relative" style="z-index: 2; max-width: 700px;">
            <span class="badge bg-white text-pink-premium px-3 py-1.5 rounded-pill fw-semibold mb-3 shadow-sm" style="font-size: 11.5px;">Ruang Kendali Utama</span>
            <h1 class="h2 fw-bold font-playfair text-dark mb-2">Bonjour, Admin Jané Fleur!</h1>
            <p class="text-dark opacity-75 mb-0" style="font-size: 14px; line-height: 1.5;">Pantau pertumbuhan bisnis, rangkai kebahagiaan pelanggan, dan kelola pesanan dalam satu tempat.</p>
        </div>
        <div class="d-none d-lg-block position-absolute" style="right: 6%; bottom: -8%; opacity: 0.15; font-size: 10rem; pointer-events: none;">
            🌸
        </div>
    </div>

    <!-- Baris Kartu Statistik (Proporsi Ukuran Seimbang) -->
    <div class="row g-3 mb-4">
        <!-- Pendapatan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Total Pendapatan</p>
                        <h4 class="mb-0 fw-bold font-playfair text-pink-premium" style="font-size: 20px;">Rp<?php echo e(number_format($totalPendapatan, 0, ',', '.')); ?></h4>
                    </div>
                    <div class="icon-shape bg-pink-light text-pink-premium flex-shrink-0">
                        <i class="fa-solid fa-wallet fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pesanan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Total Pesanan</p>
                        <h4 class="mb-0 fw-bold font-playfair text-dark" style="font-size: 20px;"><?php echo e($totalPesanan); ?> <span class="text-muted fw-normal" style="font-size: 12px; font-family: system-ui;">Katalog</span></h4>
                    </div>
                    <div class="icon-shape bg-success bg-opacity-10 text-success flex-shrink-0">
                        <i class="fa-solid fa-bag-shopping fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Koleksi Bunga -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Koleksi Bunga</p>
                        <h4 class="mb-0 fw-bold font-playfair text-dark" style="font-size: 20px;"><?php echo e($totalProduk); ?> <span class="text-muted fw-normal" style="font-size: 12px; font-family: system-ui;">Varian</span></h4>
                    </div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary flex-shrink-0">
                        <i class="fa-solid fa-seedling fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pelanggan Setia -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Pelanggan Setia</p>
                        <h4 class="mb-0 fw-bold font-playfair text-dark" style="font-size: 20px;"><?php echo e($totalPelanggan); ?> <span class="text-muted fw-normal" style="font-size: 12px; font-family: system-ui;">Jiwa</span></h4>
                    </div>
                    <div class="icon-shape bg-warning bg-opacity-10 text-warning flex-shrink-0">
                        <i class="fa-solid fa-heart fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="card border-0 shadow-sm p-4 bg-white table-container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4 px-1">
            <div>
                <h5 class="fw-bold font-playfair text-dark mb-1" style="font-size: 18px;">Pesanan Masuk Terbaru</h5>
                <p class="text-muted small mb-0">Segera cek konfirmasi pembayaran atau pengiriman buket bunga.</p>
            </div>
            <a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 12px;">
                Lihat Semua <i class="fa-solid fa-arrow-right ms-1 fa-xs"></i>
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-premium align-middle mb-0">
                <thead class="table-light" style="background-color: #faf7f8;">
                    <tr>
                        <th class="ps-3" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px; width: 140px;">No. Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th class="text-end pe-3" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px; width: 150px;">Status Progress</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pesananTerbaru ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 text-secondary" style="font-size: 13px; font-family: monospace;">#<?php echo e($order->nomor_pesanan); ?></td>
                        <td class="fw-medium text-dark"><?php echo e($order->nama_lengkap); ?></td>
                        <td>
                            <span class="text-muted" style="font-size: 13px;"><?php echo e($order->payment_method); ?></span>
                        </td>
                        <td class="fw-semibold text-pink-premium">Rp<?php echo e(number_format($order->total_pembayaran, 0, ',', '.')); ?></td>
                        <td class="text-end pe-3">
                            <?php if($order->status == 'Selesai'): ?>
                                <span class="badge-status status-completed">
                                    <span class="status-dot"></span>Selesai
                                </span>
                            <?php elseif($order->status == 'Dikirim'): ?>
                                <span class="badge-status status-shipping">
                                    <span class="status-dot"></span>Dikirim
                                </span>
                            <?php elseif($order->status == 'Diproses'): ?>
                                <span class="badge-status status-process">
                                    <span class="status-dot"></span>Diproses
                                </span>
                            <?php else: ?>
                                <span class="badge-status status-pending">
                                    <span class="status-dot"></span>Pending
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-muted text-center py-5" style="font-size: 13px;">
                            Belum ada pesanan masuk untuk hari ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>