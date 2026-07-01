<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Jané Fleur</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .bg-pink-theme { background-color: #e67e9f; }
        .bg-pink-hover:hover { background-color: #d46a8b; }
        .text-pink-theme { color: #e67e9f; }
        .border-pink-theme:focus { border-color: #e67e9f; --tw-ring-color: rgba(230, 126, 159, 0.25); }
    </style>
</head>
<body class="bg-gradient-to-br from-[#fcf6f8] via-white to-[#fcf6f8] flex items-center justify-center min-h-screen py-10">

    <div class="bg-white p-8 rounded-2xl shadow-xl shadow-rose-100/40 w-full max-w-md border border-rose-50">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-serif font-bold text-pink-theme tracking-wide">Jané Fleur</h2>
            <div class="w-12 h-0.5 bg-amber-300 mx-auto mt-2"></div>
            <p class="text-gray-500 text-sm mt-3">Buat akun pembeli baru Anda</p>
        </div>

        <form action="<?php echo e(route('register.process')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="bg-rose-50 text-rose-600 p-3 rounded-xl text-sm border border-rose-100">
                    <ul class="list-disc list-inside font-medium">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full focus:ring-4 border-pink-theme focus:outline-none bg-white text-gray-800 text-sm"
                    placeholder="Masukkan nama lengkap">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full focus:ring-4 border-pink-theme focus:outline-none bg-white text-gray-800 text-sm"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full focus:ring-4 border-pink-theme focus:outline-none bg-white text-gray-800 text-sm"
                    placeholder="0812xxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full focus:ring-4 border-pink-theme focus:outline-none bg-white text-gray-800 text-sm"
                    placeholder="••••••••">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full focus:ring-4 border-pink-theme focus:outline-none bg-white text-gray-800 text-sm"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-pink-theme bg-pink-hover text-white font-medium py-2.5 rounded-full transition duration-200 shadow-md shadow-rose-100 mt-2 cursor-pointer text-sm">
                Daftar Akun
            </button>
        </form>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-100"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-3 bg-white text-gray-400">Atau</span>
            </div>
        </div>

        <a href="<?php echo e(route('google.login')); ?>" 
            class="w-full flex items-center justify-center gap-2 border border-gray-200 hover:bg-gray-50 text-gray-600 font-medium py-2.5 rounded-full transition duration-200 mb-6 bg-white text-sm">
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M12 5.04c1.64 0 3.12.56 4.28 1.67l3.2-3.2C17.52 1.58 14.96 1 12 1 7.35 1 3.41 3.67 1.48 7.57l3.77 2.92c.88-2.64 3.38-4.45 6.75-4.45z"/>
                <path fill="#4285F4" d="M23.49 12.27c0-.81-.07-1.59-.2-2.36H12v4.51h6.46c-.28 1.48-1.12 2.74-2.38 3.58l3.7 2.87c2.16-1.99 3.41-4.92 3.41-8.6z"/>
                <path fill="#FBBC05" d="M5.25 14.75c-.23-.69-.36-1.42-.36-2.18s.13-1.49.36-2.18L1.48 7.47C.54 9.38 0 11.58 0 13.9s.54 4.52 1.48 6.43l3.77-2.92z"/>
                <path fill="#34A853" d="M12 23c3.24 0 5.97-1.08 7.96-2.92l-3.7-2.87c-1.03.69-2.35 1.11-4.26 1.11-3.37 0-5.87-1.81-6.75-4.45L1.48 16.8c1.93 3.9 5.87 6.57 10.52 6.57z"/>
            </svg>
            Daftar dengan Google
        </a>

        <p class="text-center text-sm text-gray-500">
            Sudah punya akun? 
            <a href="<?php echo e(route('login')); ?>" class="text-pink-theme hover:underline font-semibold">Masuk di sini</a>
        </p>
    </div>

</body>
</html><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/register.blade.php ENDPATH**/ ?>