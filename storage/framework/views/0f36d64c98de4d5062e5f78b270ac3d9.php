

<?php $__env->startSection('title', 'Riwayat Pesanan'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="margin-top: 60px; background-color: #fcf8f9; min-height: 80vh;">
    <div class="container">
        <div class="d-flex align-items-center mb-4 gap-2">
            <i class="fa-solid fa-clock-rotate-left text-pink fs-3"></i>
            <h2 class="fw-bold m-0" style="font-family: 'Playfair Display', serif;">Riwayat Pesanan Anda</h2>
        </div>

        <?php if($orders->isEmpty()): ?>
            <div class="card border-0 shadow-sm p-5 text-center bg-white rounded-3">
                <div class="py-5">
                    <div class="mb-4 text-muted" style="opacity: 0.3;">
                        <i class="fa-solid fa-receipt" style="font-size: 5rem;"></i>
                    </div>
                    <h4 class="fw-semibold text-dark">Belum Ada Transaksi</h4>
                    <p class="text-muted mb-4">Anda belum pernah melakukan pemesanan bunga di Jané Fleur.</p>
                    <a href="<?php echo e(url('/produk')); ?>" class="btn btn-pink px-4 py-2 rounded-pill text-white fw-medium" style="font-size: 14px;">
                        Mulai Jelajahi Bunga
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                    
                    <div class="card-header bg-light border-0 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 py-3 px-4">
                        <div class="d-flex flex-wrap align-items-center gap-4">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Waktu Pemesanan</small>
                                <span class="fw-medium text-dark" style="font-size: 13px;">
                                    <?php echo e(date('d M Y, H:i', strtotime($order->created_at))); ?> WIB
                                </span>
                            </div>
                            <div class="vr d-none d-sm-block text-muted opacity-25"></div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Nomor Invoice</small>
                                <span class="fw-bold text-dark" style="font-size: 13px;">#JF-<?php echo e($order->id); ?></span>
                            </div>
                        </div>
                        
                        <div>
                            <?php if($order->status == 'Pending' || $order->status == 'Belum Bayar'): ?>
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1.5" style="font-size: 11px; font-weight: 600;">
                                    Menunggu Pembayaran
                                </span>
                            <?php elseif($order->status == 'Diproses'): ?>
                                <span class="badge bg-info text-dark rounded-pill px-3 py-1.5" style="font-size: 11px; font-weight: 600;">
                                    Sedang Dirangkai
                                </span>
                            <?php elseif($order->status == 'Dikirim'): ?>
                                <span class="badge bg-primary rounded-pill px-3 py-1.5 text-white" style="font-size: 11px; font-weight: 600;">
                                    Dalam Perjalanan
                                </span>
                            <?php elseif($order->status == 'Selesai'): ?>
                                <span class="badge bg-success rounded-pill px-3 py-1.5 text-white" style="font-size: 11px; font-weight: 600;">
                                    Pesanan Selesai
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill px-3 py-1.5 text-white" style="font-size: 11px; font-weight: 600;">
                                    Dibatalkan
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="text-muted small d-block mb-1">Total Pembayaran</span>
                                <h3 class="text-pink fw-bold mb-2">Rp<?php echo e(number_format($order->total_pembayaran, 0, ',', '.')); ?></h3>
                                
                                <div class="d-flex align-items-center gap-2 mt-3 text-muted small">
                                    <i class="fa-solid fa-location-dot text-secondary"></i>
                                    <span><strong>Alamat Tujuan:</strong> <?php echo e($order->alamat ?? 'Ambil Langsung di Toko (Offline)'); ?></span>
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="<?php echo e(route('detail.pesanan', $order->id)); ?>" class="btn btn-outline-dark btn-sm px-4 py-2.5 rounded-pill w-100 w-md-auto fw-medium" style="font-size: 12px; letter-spacing: 0.2px;">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/riwayat.blade.php ENDPATH**/ ?>