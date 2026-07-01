<?php $__env->startSection('title', 'Keranjang'); ?>

<?php $__env->startSection('content'); ?>

<section class="py-5" style="margin-top: 40px;">
    <div class="container">

        <h2 class="section-title text-center mb-5" style="font-family: 'Playfair Display', serif;">
            Keranjang Belanja
        </h2>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($cartItems->isEmpty()): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-basket-shopping text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-semibold">Keranjang belanjamu masih kosong</h4>
                <p class="text-muted">Yuk, cari rangkaian bunga segar favoritmu terlebih dahulu.</p>
                <a href="<?php echo e(route('produk')); ?>" class="btn btn-pink rounded-pill px-4 mt-2">Jelajahi Produk</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body table-responsive p-4">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted">
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $totalProduk   = 0;
                                        $grandSubtotal = 0;
                                    ?>

                                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $harga        = (int) $item->product->harga;
                                            $subtotalItem = $harga * $item->quantity;
                                            $totalProduk   += $item->quantity;
                                            $grandSubtotal += $subtotalItem;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo e(asset('images/' . $item->product->gambar)); ?>"
                                                         width="80" height="80" style="object-fit: cover;"
                                                         class="rounded me-3"
                                                         alt="<?php echo e($item->product->nama_produk); ?>">
                                                    <div>
                                                        <h6 class="mb-1 fw-semibold"><?php echo e($item->product->nama_produk); ?></h6>
                                                        <small class="text-muted">Bouquet Premium</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp<?php echo e(number_format($harga, 0, ',', '.')); ?></td>
                                            <td style="width:110px;">
                                                <input type="number" class="form-control text-center rounded-3"
                                                       value="<?php echo e($item->quantity); ?>" min="1" readonly disabled>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-dark">
                                                    Rp<?php echo e(number_format($subtotalItem, 0, ',', '.')); ?>

                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST" class="d-inline m-0">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit"
                                                            class="btn btn-sm text-danger border-0 bg-transparent p-2"
                                                            onclick="return confirm('Hapus <?php echo e($item->product->nama_produk); ?> dari keranjang?')">
                                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="<?php echo e(route('produk')); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fa-solid fa-arrow-left me-1"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>

                <!-- Ringkasan Belanja -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-3 p-4">
                        <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Ringkasan Belanja</h5>

                        <div class="d-flex justify-content-between mb-2 text-muted">
                            <span>Total Produk</span>
                            <span><?php echo e($totalProduk); ?> item</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Ongkos Kirim</span>
                            <span>Rp20.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-4">
                            <h5 class="mb-0">Total</h5>
                            <h5 class="text-pink mb-0">Rp<?php echo e(number_format($grandSubtotal + 20000, 0, ',', '.')); ?></h5>
                        </div>

                        <a href="<?php echo e(route('checkout')); ?>" class="btn btn-pink w-100 rounded-pill text-white py-2 fw-semibold">
                            <i class="fa-solid fa-lock me-1"></i> Lanjut Checkout
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/cart.blade.php ENDPATH**/ ?>