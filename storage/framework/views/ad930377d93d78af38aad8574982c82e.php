<?php $__env->startSection('title', 'Kelola Pesanan - Jané Fleur'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Premium Balanced Typography & Layout */
    .font-playfair {
        font-family: 'Playfair Display', Georgia, serif;
    }
    .page-title {
        font-weight: 700;
        color: #111111;
        font-size: 24px;
    }
    .text-pink-premium {
        color: #d27c91;
    }
    
    /* Container Tabel Premium Seimbang */
    .table-container {
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        background: #ffffff;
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
        padding: 16px 16px;
        color: #444444;
        border-bottom: 1px solid #f8f8f8;
        font-size: 13.5px;
    }

    /* Badge Status Seimbang & Konsisten */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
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

    /* Elemen Pilihan Dropdown & Tombol Simpan */
    .select-minimal {
        border: 1px solid #e1e1e1;
        background-color: #ffffff;
        font-size: 13px;
        color: #333333;
        border-radius: 6px;
        padding: 4px 10px;
        height: 32px;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .select-minimal:focus {
        border-color: #d27c91;
    }
    .btn-minimal {
        background-color: #111111;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 0 12px;
        height: 32px;
        font-size: 12px;
        font-weight: 500;
        transition: background-color 0.15s ease;
    }
    .btn-minimal:hover {
        background-color: #333333;
    }
</style>

<div class="container-fluid p-0">
    
    <!-- Top Header (Clean Tanpa Banner) -->
    <div class="mb-4">
        <h3 class="page-title font-playfair mb-1">Daftar Kelola Pesanan</h3>
        <p class="text-muted small mb-0">Perbarui status perangkaian, pengiriman, dan pelacakan pesanan ritel.</p>
    </div>

    <!-- Notifikasi Sukses Seimbang -->
    <?php if(session('success')): ?>
        <div class="alert alert-dark border-0 rounded-3 mb-4 p-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #111111;">
            <span class="text-white small fw-medium"><i class="fa-solid fa-check-double me-2 text-success"></i> <?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close btn-close-white small shadow-none" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Utama -->
    <div class="card border-0 shadow-sm table-container">
        <div class="table-responsive">
            <table class="table table-premium align-middle mb-0">
                <thead class="table-light" style="background-color: #faf7f8;">
                    <tr>
                        <th class="ps-3" style="border-top-left-radius: 14px; border-bottom-left-radius: 14px; width: 130px;">No. Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode & Alamat</th>
                        <th>Total Bayar</th>
                        <th class="text-end pe-3" style="border-top-right-radius: 14px; border-bottom-right-radius: 14px; min-width: 320px;">Status & Aksi Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <!-- No Pesanan -->
                        <td class="ps-3 text-secondary" style="font-size: 13px; font-family: monospace;">
                            #<?php echo e($order->nomor_pesanan); ?>

                        </td>
                        
                        <!-- Nama Pelanggan -->
                        <td>
                            <div class="fw-medium text-dark"><?php echo e($order->nama_lengkap); ?></div>
                            <div class="text-muted" style="font-size: 11.5px;"><?php echo e($order->nomor_hp); ?></div>
                        </td>
                        
                        <!-- Metode & Alamat -->
                        <td>
                            <div class="text-dark" style="font-size: 12.5px;"><?php echo e($order->payment_method); ?></div>
                            <div class="text-muted text-truncate" style="max-width: 180px; font-size: 12px;" title="<?php echo e($order->alamat); ?>">
                                <?php echo e($order->alamat ?? 'Ambil di Toko'); ?>

                            </div>
                        </td>
                        
                        <!-- Total Bayar -->
                        <td class="fw-semibold text-pink-premium">
                            Rp<?php echo e(number_format($order->total_pembayaran, 0, ',', '.')); ?>

                        </td>
                        
                        <!-- Status & Dropdown Gabung (Anti-Tabrakan) -->
                        <td class="text-end pe-3">
                            <div class="d-inline-flex align-items-center justify-content-end gap-3">
                                
                                <!-- Info Status Aktif Saat Ini -->
                                <div>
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
                                </div>

                                <!-- Form Update Status -->
                                <form action="<?php echo e(route('admin.orders.update', $order->id)); ?>" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                                    <?php echo csrf_field(); ?>
                                    <select name="status" class="form-select form-select-sm select-minimal" style="width: 115px;" required>
                                        <option value="Pending" <?php echo e($order->status == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                                        <option value="Diproses" <?php echo e($order->status == 'Diproses' ? 'selected' : ''); ?>>Diproses</option>
                                        <option value="Dikirim" <?php echo e($order->status == 'Dikirim' ? 'selected' : ''); ?>>Dikirim</option>
                                        <option value="Selesai" <?php echo e($order->status == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-minimal">
                                        Simpan
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-muted text-center py-5" style="font-size: 13px;">
                            Belum ada data pesanan di dalam database.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/admin/orders.blade.php ENDPATH**/ ?>