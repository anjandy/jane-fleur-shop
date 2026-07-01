

<?php $__env->startSection('title', 'Kontak'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="section-title">Hubungi Kami</h1>
            <p class="text-muted">Kami siap membantu Anda untuk setiap momen spesial.</p>
        </div>

        <div class="row g-5">
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="mb-4">Informasi Kontak</h4>

                        <div class="mb-4">
                            <h6>
                                <i class="fa-solid fa-location-dot text-pink me-2"></i> Alamat
                            </h6>
                            <p class="text-muted">
                                BSD City, Tangerang Selatan,<br>
                                Banten.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6>
                                <i class="fa-solid fa-phone text-pink me-2"></i> Telepon
                            </h6>
                            <p class="text-muted">0812-3456-7890</p>
                        </div>

                        <div class="mb-4">
                            <h6>
                                <i class="fa-solid fa-envelope text-pink me-2"></i> Email
                            </h6>
                            <p class="text-muted">info@janefleur.com</p>
                        </div>

                        <div>
                            <h6>
                                <i class="fa-solid fa-clock text-pink me-2"></i> Jam Operasional
                            </h6>
                            <p class="text-muted mb-1">Senin - Jumat</p>
                            <p class="text-muted">08.00 - 20.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-4">Kirim Pesan</h4>

                        <form action="#" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" placeholder="Masukkan nama" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="Masukkan email" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Subjek</label>
                                    <input type="text" class="form-control" placeholder="Subjek pesan" required>
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label">Pesan</label>
                                    <textarea class="form-control" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-pink">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <iframe 
                    src="https://maps.google.com/maps?q=Tangerang%20Selatan&t=&z=12&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/kontak.blade.php ENDPATH**/ ?>