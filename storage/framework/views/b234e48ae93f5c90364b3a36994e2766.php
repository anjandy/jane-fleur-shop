<?php $__env->startSection('title', 'Checkout'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="margin-top: 40px;">
    <div class="container">
        <h2 class="section-title text-center mb-5" style="font-family: 'Playfair Display', serif;">Checkout</h2>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('success')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="row">

                <!-- Kolom Kiri: Data Penerima & Metode Pembayaran -->
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h4 class="mb-4">Data Penerima</h4>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                           value="<?php echo e(old('nama_lengkap', auth()->user()->name)); ?>"
                                           placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor Handphone</label>
                                    <input type="text" name="nomor_hp" class="form-control"
                                           value="<?php echo e(old('nomor_hp', auth()->user()->phone)); ?>"
                                           placeholder="08xxxxxxxxxx" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="4"
                                              placeholder="Masukkan alamat lengkap" required><?php echo e(old('alamat')); ?></textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kota</label>
                                    <input type="text" name="kota" class="form-control"
                                           value="<?php echo e(old('kota')); ?>"
                                           placeholder="Masukkan kota" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos" class="form-control"
                                           value="<?php echo e(old('kode_pos')); ?>"
                                           placeholder="Masukkan kode pos" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h4 class="mb-4">Metode Pembayaran</h4>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="payBank" value="Transfer Bank" checked required>
                                <label class="form-check-label" for="payBank">Transfer Bank</label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="payQris" value="QRIS">
                                <label class="form-check-label" for="payQris">QRIS</label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="payDana" value="DANA">
                                <label class="form-check-label" for="payDana">DANA</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="payCod" value="COD">
                                <label class="form-check-label" for="payCod">COD (Cash On Delivery)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan Pesanan dari Keranjang -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="mb-4">Ringkasan Pesanan</h4>

                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo e($item->product->nama_produk); ?> <small class="text-muted">x<?php echo e($item->quantity); ?></small></span>
                                <strong>Rp<?php echo e(number_format($item->product->harga * $item->quantity, 0, ',', '.')); ?></strong>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <div class="d-flex justify-content-between mb-3 text-muted">
                                <span>Ongkir</span>
                                <strong>Rp20.000</strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-4">
                                <h5>Total</h5>
                                <h5 class="text-pink">Rp<?php echo e(number_format($grandTotal + 20000, 0, ',', '.')); ?></h5>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-pink text-white rounded-pill py-2 fw-semibold">
                                    <i class="fa-solid fa-check me-1"></i> Buat Pesanan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/checkout.blade.php ENDPATH**/ ?>