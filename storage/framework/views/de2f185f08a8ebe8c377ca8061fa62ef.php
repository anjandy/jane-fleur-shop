<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Jané Fleur Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="<?php echo e(asset('images/logo.png')); ?>" type="image/png">
    <style>
        :root {
            --primary-rose: #d27c91;
            --dark-rose: #b86378;
            --soft-pink: #fff0f3;
            --bg-gray: #f8f9fa;
            --text-dark: #2d2d2d;
            --text-muted: #7a7a7a;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-gray);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- Sidebar Style --- */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffffff;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        }

        .sidebar-menu {
            padding: 20px 14px;
            list-style: none;
            margin: 0;
        }

        .sidebar-item {
            margin-bottom: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.25s ease;
        }

        .sidebar-link i {
            font-size: 16px;
            width: 24px;
            transition: transform 0.2s ease;
        }

        .sidebar-link:hover {
            color: var(--primary-rose);
            background-color: var(--soft-pink);
        }

        .sidebar-link:hover i {
            transform: translateX(3px);
        }

        .sidebar-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, var(--primary-rose) 0%, var(--dark-rose) 100%);
            box-shadow: 0 4px 12px rgba(210, 124, 145, 0.25);
            font-weight: 600;
        }

        /* --- Topbar Style --- */
        .admin-topbar {
            margin-left: var(--sidebar-width);
            height: 75px;
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            z-index: 1020;
        }

        /* --- Content Wrapper --- */
        .admin-main-wrapper {
            margin-left: var(--sidebar-width);
            padding: 100px 30px 40px 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .badge-pro {
            background-color: var(--soft-pink);
            color: var(--primary-rose);
            font-size: 10px;
            letter-spacing: 0.5px;
            padding: 4px 10px;
            border: 1px solid rgba(210, 124, 145, 0.15);
        }

        .avatar-box {
            width: 38px;
            height: 38px;
            background-color: var(--soft-pink);
            color: var(--primary-rose);
            border-radius: 10px;
            font-size: 16px;
        }

        .btn-logout {
            font-size: 13px;
            color: var(--text-muted);
            border: 1px solid #e2e2e2;
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            color: var(--dark-rose);
            border-color: #fbc4d2;
            background-color: var(--soft-pink);
        }

        /* --- Responsive Breakpoints --- */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-topbar, .admin-main-wrapper {
                margin-left: 0;
            }
            .admin-main-wrapper {
                padding: 100px 20px 30px 20px;
            }
        }
    </style>
</head>
<body>

    <aside class="admin-sidebar" id="sidebarMenu">
        <!-- BRAND LOGO DENGAN STYLE BARU -->
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-decoration-none d-flex align-items-center gap-2">
                <span class="fs-5" style="color: var(--primary-rose);"><i class="fa-solid fa-seedling"></i></span>
                <div>
                    <span style="font-family: 'Playfair Display', serif; font-size: 24px; color: var(--text-dark); font-weight: 700; letter-spacing: 0.5px; line-height: 1.1; display: block;">
                        Jané <span style="color: var(--primary-rose);">Fleur</span>
                    </span>
                    <span class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 1.5px; font-weight: 700; display: block; margin-top: 2px; opacity: 0.8;">
                        Management Panel
                    </span>
                </div>
            </a>
            <button class="btn d-lg-none text-muted p-0 border-0 shadow-none" onclick="toggleSidebar()">
                <i class="fa-solid fa-xmark fs-4"></i>
            </button>
        </div>
        
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(Request::routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="fa-solid fa-chart-pie me-3"></i> Dashboard
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(Request::routeIs('admin.products') ? 'active' : ''); ?>" href="<?php echo e(route('admin.products')); ?>">
                    <i class="fa-solid fa-seedling me-3"></i> Kelola Produk
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(Request::routeIs('admin.orders') ? 'active' : ''); ?>" href="<?php echo e(route('admin.orders')); ?>">
                    <i class="fa-solid fa-bag-shopping me-3"></i> Daftar Orderan
                </a>
            </li>
        </ul>
    </aside>

    <nav class="navbar navbar-expand-lg fixed-top px-4 admin-topbar">
        <div class="container-fluid p-0 d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none rounded-3 me-2 border shadow-sm" type="button" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <span class="badge badge-pro rounded-pill fw-bold d-none d-sm-inline-block">PRO PANEL</span>
            </div>

            <div class="d-flex align-items-center gap-4">
                
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-box d-flex align-items-center justify-content-center shadow-sm">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <div class="d-none d-sm-block">
                        <strong class="d-block text-dark" style="font-size: 13.5px; line-height: 1.3; letter-spacing: 0.3px;"><?php echo e(auth()->user()->name ?? 'Administrator'); ?></strong>
                        <span class="text-muted d-block mt-0.5" style="font-size: 11px; opacity: 0.8;">Owner Mode</span>
                    </div>
                </div>

                <div class="vr bg-secondary opacity-25 d-none d-sm-block" style="height: 30px;"></div>

                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-logout d-flex align-items-center gap-2 fw-medium shadow-sm px-3">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <main class="admin-main-wrapper">
        <div class="container-fluid p-0">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebarMenu').classList.toggle('show');
        }
    </script>
</body>
</html><?php /**PATH C:\laravel10\project_mandiri_fixed\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>