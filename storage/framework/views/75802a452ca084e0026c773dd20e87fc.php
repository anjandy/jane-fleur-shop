

<?php $__env->startSection('title', 'Kelola Produk - Jané Fleur'); ?>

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
    .bg-pink-light {
        background-color: #fff0f3;
    }
    
    /* Container Box & Form Premium Seimbang */
    .table-container {
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        background: #ffffff;
    }
    .form-premium .form-control {
        border-radius: 8px;
        padding: 8px 12px;
        border: 1px solid #e1e1e1;
        font-size: 13.5px;
        color: #333333;
        transition: border-color 0.15s ease;
    }
    .form-premium .form-control:focus {
        border-color: #d27c91;
        box-shadow: none;
    }
    
    /* Tabel Premium Seimbang */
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
    .table-premium tbody tr:hover {
        background-color: #faf7f8;
    }

    /* Tombol Aksi Minimalis & Seimbang */
    .btn-minimal-dark {
        background-color: #111111;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 12.5px;
        font-weight: 500;
        transition: background-color 0.15s ease;
    }
    .btn-minimal-dark:hover {
        background-color: #333333;
        color: #ffffff;
    }
    .btn-action-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e1e1e1;
        background-color: #ffffff;
        color: #555555;
        transition: all 0.15s ease;
        font-size: 12px;
    }
    .btn-action-icon:hover {
        border-color: #111111;
        color: #111111;
    }
    .btn-action-delete:hover {
        border-color: #dc3545;
        color: #dc3545;
        background-color: #fff5f5;
    }
</style>

<div class="container-fluid p-0">
    
    <!-- Top Header (Clean Tanpa Banner) -->
    <div class="mb-4">
        <h3 class="page-title font-playfair mb-1">Kelola Katalog Bunga</h3>
        <p class="text-muted small mb-0">Tambah, ubah, atau hapus koleksi varian bunga Jané Fleur.</p>
    </div>

    <!-- Alert Sukses Seimbang -->
    <?php if(session('success')): ?>
        <div class="alert alert-dark border-0 rounded-3 mb-4 p-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #111111;">
            <span class="text-white small fw-medium"><i class="fa-solid fa-check-double me-2 text-success"></i> <?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close btn-close-white small shadow-none" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- KOLOM KIRI: Form Tambah Produk -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm p-4 table-container">
                <h5 class="fw-bold font-playfair text-dark mb-3" style="font-size: 16px;">Tambah Bunga Baru</h5>
                
                <form action="<?php echo e(route('admin.products.store')); ?>" method="POST" enctype="multipart/form-data" class="form-premium">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Rangkaian Bunga</label>
                        <input type="text" name="nama_produk" class="form-control" required placeholder="Contoh: Blue Hydrangea Elegant">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Harga (Rupiah)</label>
                        <input type="number" name="harga" class="form-control" required placeholder="Contoh: 350000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required placeholder="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Unggah Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png" required>
                        <div class="form-text text-muted" style="font-size: 11px;">Format gambar yang didukung: JPG atau PNG</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Deskripsi Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan detail bunga..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-minimal-dark w-100 mt-2 py-2">
                        Simpan ke Katalog
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM KANAN: Tabel Daftar Produk -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm p-4 table-container">
                <h5 class="fw-bold font-playfair text-dark mb-3" style="font-size: 16px;">Katalog Produk Saat Ini</h5>
                
                <div class="table-responsive">
                    <table class="table table-premium align-middle mb-0">
                        <thead class="table-light" style="background-color: #faf7f8;">
                            <tr>
                                <th class="ps-3" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px; width: 80px;">Gambar</th>
                                <th>Nama Bunga</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-center" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px; width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3">
                                    <img src="<?php echo e(asset('images/'.$p->gambar)); ?>" alt="" style="width: 44px; height: 44px; object-fit: cover; border: 1px solid rgba(0,0,0,0.05);" class="rounded-3">
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block"><?php echo e($p->nama_produk); ?></span>
                                </td>
                                <td class="text-pink-premium fw-semibold">Rp<?php echo e(number_format($p->harga, 0, ',', '.')); ?></td>
                                <td>
                                    <span class="badge bg-pink-light text-pink-premium px-2.5 py-1.5 rounded-3 fw-medium" style="font-size: 12px; border: 1px solid rgba(210, 124, 145, 0.15);"><?php echo e($p->stok); ?> pcs</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-action-icon" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($p->id); ?>" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <form action="<?php echo e(route('admin.products.delete', $p->id)); ?>" method="POST" onsubmit="return confirm('Hapus bunga ini dari katalog?')" class="m-0">
                                            <?php echo csrf_field(); ?> 
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-action-icon btn-action-delete" title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- MODAL FORM EDIT -->
                            <div class="modal fade" id="editModal<?php echo e($p->id); ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 form-premium shadow" style="border-radius: 16px;">
                                        <div class="modal-header border-bottom-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold text-dark font-playfair" style="font-size: 18px;">Ubah Data Katalog</h5>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
                                        </div>
                                        <form action="<?php echo e(route('admin.products.update', $p->id)); ?>" method="POST" enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <div class="modal-body px-4 py-2">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold text-secondary">Nama Rangkaian Bunga</label>
                                                    <input type="text" name="nama_produk" class="form-control" required value="<?php echo e($p->nama_produk); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold text-secondary">Harga (Rupiah)</label>
                                                    <input type="number" name="harga" class="form-control" required value="<?php echo e($p->harga); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold text-secondary">Stok Saat Ini</label>
                                                    <input type="number" name="stok" class="form-control" required value="<?php echo e($p->stok); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold text-secondary">Ganti Gambar Produk (Opsional)</label>
                                                    <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png">
                                                    <div class="form-text text-muted" style="font-size: 11px;">Biarkan kosong jika tidak ingin mengubah gambar lama.</div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold text-secondary">Deskripsi Produk</label>
                                                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo e($p->deskripsi); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                                                <button type="button" class="btn btn-sm btn-light px-3 py-2 fw-medium text-secondary" style="border-radius: 6px; font-size: 12px;" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-sm btn-minimal-dark px-4 py-2">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted" style="font-size: 13px;">
                                    Katalog masih kosong. Yuk tambah produk pertama!
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/admin/products.blade.php ENDPATH**/ ?>