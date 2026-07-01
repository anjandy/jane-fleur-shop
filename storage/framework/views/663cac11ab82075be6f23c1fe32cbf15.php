

<?php $__env->startSection('title', 'Detail Pesanan #' . $order->id); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="margin-top: 60px; background-color: #fcf8f9; min-height: 80vh;">
    <div class="container" style="max-width: 800px;">
        
        <div class="mb-4">
            <a href="<?php echo e(route('riwayat.pesanan')); ?>" class="text-decoration-none text-muted small fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
            
            <div class="p-4 text-white d-flex justify-content-between align-items-center" style="background-color: #e67e9f;">
                <div>
                    <h4 class="mb-1 fw-bold" style="font-family: 'Playfair Display', serif;">Jané Fleur</h4>
                    <p class="mb-0 opacity-75 small">Bukti Transaksi Resmi</p>
                </div>
                <div class="text-end">
                    <h5 class="mb-0 fw-bold">#JF-<?php echo e($order->id); ?></h5>
                    <small class="opacity-75"><?php echo e(date('d M Y, H:i', strtotime($order->created_at))); ?> WIB</small>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Status Pemesanan</small>
                        <h5 class="fw-semibold mt-1">
                            <?php if($order->status == 'Pending' || $order->status == 'Belum Bayar'): ?>
                                <span class="text-warning">⏳ Menunggu Pembayaran</span>
                            <?php elseif($order->status == 'Diproses'): ?>
                                <span class="text-info">🌸 Sedang Dirangkai</span>
                            <?php elseif($order->status == 'Dikirim'): ?>
                                <span class="text-primary">🚚 Dalam Perjalanan</span>
                            <?php elseif($order->status == 'Selesai'): ?>
                                <span class="text-success">✅ Selesai</span>
                            <?php else: ?>
                                <span class="text-danger">❌ Dibatalkan</span>
                            <?php endif; ?>
                        </h5>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Pelanggan</small>
                        <p class="fw-semibold mb-0 mt-1 text-dark"><?php echo e(Auth::user()->name); ?></p>
                        <small class="text-muted"><?php echo e(Auth::user()->email); ?></small>
                    </div>
                </div>

                <hr class="opacity-25">

                <div class="mb-4">
                    <small class="text-muted d-block text-uppercase fw-bold mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Alamat Pengiriman</small>
                    <div class="p-3 bg-light rounded-3 text-dark small">
                        <i class="fa-solid fa-location-dot text-pink me-2" style="color: #e67e9f;"></i>
                        <?php echo e($order->alamat ?? 'Ambil Langsung di Toko (Offline)'); ?>

                    </div>
                </div>

                <hr class="opacity-25">

                <div class="mt-4 p-4 rounded-3" style="background-color: #fff0f3;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Harga Bunga</span>
                        <span class="fw-medium text-dark">Rp<?php echo e(number_format($order->total_pembayaran - 20000, 0, ',', '.')); ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Ongkos Kirim (Flat)</span>
                        <span class="fw-medium text-dark">Rp20.000</span>
                    </div>
                    
                    <hr class="opacity-25 my-3">
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Total Pembayaran</span>
                        <h3 class="text-pink fw-bold mb-0" style="color: #e67e9f;">Rp<?php echo e(number_format($order->total_pembayaran, 0, ',', '.')); ?></h3>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light border-0 text-center text-muted small py-3">
                Terima kasih telah mempercayakan momen spesial Anda bersama Jané Fleur 🌸
            </div>
        </div>

    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/detail_pesanan.blade.php ENDPATH**/ ?>