<?php $__env->startSection('title', 'Pesanan Berhasil'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="margin-top: 60px; background-color: #fcf8f9; min-height: 80vh; d-flex align-items-center;">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <!-- Animasi / Icon Sukses -->
                <div class="mb-4 text-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 5rem; color: #4ecc84;"></i>
                </div>

                <!-- Judul Utama -->
                <h1 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; color: #2b2d42;">Pesanan Berhasil Dibuat!</h1>

                <p class="text-muted px-lg-4 mb-5" style="font-size: 15px; line-height: 1.6;">
                    Terima kasih telah memercayakan momen spesial Anda kepada <strong>Jané Fleur</strong>.<br>
                    Buket Anda telah tercatat di sistem dan segera beralih ke meja perangkai bunga kami.
                </p>

                <!-- Box Detail Transaksi (Sudah Diperbaiki) -->
                <div class="card border-0 shadow-sm p-4 text-start bg-white mx-auto mb-5" style="border-radius: 20px; max-width: 550px;">
                    <table class="table table-borderless m-0" style="font-size: 14px; color: #4a4a4a;">
                        <tr class="align-middle">
                            <td class="text-muted py-2">Nomor Pesanan</td>
                            <td class="text-end fw-bold text-dark py-2" style="letter-spacing: 0.5px;">
                                <?php echo e($nomorPesanan); ?>

                            </td>
                        </tr>
                        <tr class="align-middle">
                            <td class="text-muted py-2">Nama Pemesan</td>
                            <td class="text-end fw-bold text-dark py-2">
                                <?php echo e($namaPemesan ?? Auth::user()->name); ?>

                            </td>
                        </tr>
                        <tr class="align-middle">
                            <td class="text-muted py-2">Metode Pembayaran</td>
                            <td class="text-end fw-medium text-dark py-2">
                                <?php echo e($metodePembayaran ?? 'Transfer Bank'); ?>

                            </td>
                        </tr>
                        <tr class="align-middle">
                            <td class="text-muted py-2">Tanggal Transaksi</td>
                            <td class="text-end fw-medium text-dark py-2">
                                <?php echo e(date('d M Y, H:i')); ?> WIB
                            </td>
                        </tr>
                        
                        <!-- Pembatas Garis Putus-putus -->
                        <tr>
                            <td colspan="2"><hr style="border-style: dashed; border-color: #cccccc;" class="my-3"></td>
                        </tr>

                        <tr class="align-middle">
                            <td class="text-muted fw-bold py-2" style="font-size: 15px;">Total Pembayaran</td>
                            <td class="text-end fw-bold py-2" style="color: #e67e9f; font-size: 20px;">
                                Rp<?php echo e(number_format($totalPembayaran ?? 0, 0, ',', '.')); ?>

                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="<?php echo e(route('riwayat.pesanan')); ?>" class="btn btn-pink px-4 py-2.5 rounded-pill text-white fw-medium" style="font-size: 14px; background-color: #e67e9f; border-color: #e67e9f;">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Cek Riwayat Pesanan
                    </a>
                    <a href="<?php echo e(url('/produk')); ?>" class="btn btn-outline-dark px-4 py-2.5 rounded-pill fw-medium" style="font-size: 14px;">
                        Belanja Lagi 🌸
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/success.blade.php ENDPATH**/ ?>