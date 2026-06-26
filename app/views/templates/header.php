<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?><?= APP_NAME ?></title>
    
    <!-- Meta for SEO -->
    <meta name="description" content="Sistem Absensi Karyawan Enterprise PT. Solusi Teknologi Nusantara - Dashboard Absensi Modern.">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=<?= time() ?>">
    
    <script>
        window.BASE_URL = '<?= BASEURL ?>';
        window.USER_ROLE = '<?= isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '' ?>';
    </script>
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<div id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper" class="no-print">
        <div class="sidebar-heading">
            <i data-lucide="clock" class="text-white"></i> Smart<span>Absensi</span>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-label">Navigasi Utama</div>
            
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <!-- ADMIN MENU -->
                <a href="<?= BASEURL ?>/admin/dashboard" class="<?= (isset($active_menu) && $active_menu == 'dashboard') ? 'active' : '' ?>">
                    <i data-lucide="layout-dashboard"></i>Dashboard
                </a>
                <a href="<?= BASEURL ?>/admin/employee" class="<?= (isset($active_menu) && $active_menu == 'employee') ? 'active' : '' ?>">
                    <i data-lucide="users"></i>Karyawan
                </a>
                <a href="<?= BASEURL ?>/admin/attendance" class="<?= (isset($active_menu) && $active_menu == 'attendance') ? 'active' : '' ?>">
                    <i data-lucide="calendar-check"></i>Absensi
                </a>
                <a href="<?= BASEURL ?>/admin/leave" class="<?= (isset($active_menu) && $active_menu == 'leave') ? 'active' : '' ?>">
                    <i data-lucide="clipboard-check"></i>Izin & Cuti
                    <?php 
                        $db = new Database();
                        $db->query("SELECT COUNT(*) as count FROM leave_requests WHERE status = 'Pending'");
                        $pendingCount = $db->single()['count'];
                        if ($pendingCount > 0):
                    ?>
                        <span class="badge bg-danger rounded-pill ms-auto text-white no-print" style="border: none !important; font-size: 0.72rem;"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= BASEURL ?>/admin/position" class="<?= (isset($active_menu) && $active_menu == 'position') ? 'active' : '' ?>">
                    <i data-lucide="briefcase"></i>Jabatan
                </a>
                <a href="<?= BASEURL ?>/admin/department" class="<?= (isset($active_menu) && $active_menu == 'department') ? 'active' : '' ?>">
                    <i data-lucide="building-2"></i>Departemen
                </a>
                <a href="<?= BASEURL ?>/admin/reports" class="<?= (isset($active_menu) && $active_menu == 'reports') ? 'active' : '' ?>">
                    <i data-lucide="file-bar-chart"></i>Laporan
                </a>
                <a href="<?= BASEURL ?>/admin/settings" class="<?= (isset($active_menu) && $active_menu == 'settings') ? 'active' : '' ?>">
                    <i data-lucide="settings"></i>Pengaturan
                </a>

            <?php else: ?>
                <!-- EMPLOYEE MENU -->
                <a href="<?= BASEURL ?>/employee/dashboard" class="<?= (isset($active_menu) && $active_menu == 'dashboard') ? 'active' : '' ?>">
                    <i data-lucide="layout-dashboard"></i>Dashboard
                </a>
                <a href="<?= BASEURL ?>/employee/absensi" class="<?= (isset($active_menu) && $active_menu == 'absensi') ? 'active' : '' ?>">
                    <i data-lucide="fingerprint"></i>Absensi
                </a>
                <a href="<?= BASEURL ?>/employee/leave" class="<?= (isset($active_menu) && $active_menu == 'leave') ? 'active' : '' ?>">
                    <i data-lucide="clipboard-list"></i>Izin & Cuti
                </a>
                <a href="<?= BASEURL ?>/employee/history" class="<?= (isset($active_menu) && $active_menu == 'history') ? 'active' : '' ?>">
                    <i data-lucide="calendar-check"></i>Riwayat Presensi
                </a>
                <a href="<?= BASEURL ?>/employee/profile" class="<?= (isset($active_menu) && $active_menu == 'profile') ? 'active' : '' ?>">
                    <i data-lucide="user"></i>Profil Saya
                </a>
            <?php endif; ?>
            
            <div class="menu-label">Keluar</div>
            <a href="<?= BASEURL ?>/auth/logout" class="text-white opacity-75">
                <i data-lucide="log-out" class="text-white"></i>Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-custom navbar-light no-print">
            <div class="container-fluid p-0">
                <button class="topbar-icon me-3" id="menu-toggle">
                    <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                </button>
                
                <!-- Search Bar -->
                <div class="search-bar d-none d-md-block">
                    <i data-lucide="search" style="width: 18px; height: 18px;"></i>
                    <input type="text" id="global-search" placeholder="Cari data di tabel saat ini...">
                </div>
                
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="d-none d-lg-inline text-secondary small fw-medium">
                        Halo, <strong class="text-dark"><?= htmlspecialchars($_SESSION['user_name']) ?></strong> 
                        <span class="badge bg-primary-subtle text-primary border-0 ms-1 px-2" style="font-size: 0.72rem;"><?= $_SESSION['user_role'] === 'admin' ? 'Admin' : 'Karyawan' ?></span>
                    </span>
                    
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php 
                            $photoPath = BASEURL . '/assets/img/default-avatar.svg';
                            if ($_SESSION['user_role'] === 'karyawan' && !empty($_SESSION['employee_photo'])) {
                                $photoPath = BASEURL . '/uploads/profile/' . $_SESSION['employee_photo'];
                            }
                            ?>
                            <img src="<?= $photoPath ?>" alt="Foto Profil" class="rounded-circle" width="38" height="38" style="object-fit: cover; border: 2px solid #ffffff; box-shadow: 0 4px 10px rgba(108,92,231,0.1);">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="border-radius: 12px;" aria-labelledby="profileDropdown">
                            <?php if ($_SESSION['user_role'] === 'karyawan'): ?>
                                <li><a class="dropdown-item py-2" style="border-radius: 8px;" href="<?= BASEURL ?>/employee/profile"><i data-lucide="user" class="me-2 d-inline-block" style="width: 16px; height: 16px;"></i> Profil Saya</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item py-2" style="border-radius: 8px;" href="<?= BASEURL ?>/admin/settings"><i data-lucide="settings" class="me-2 d-inline-block" style="width: 16px; height: 16px;"></i> Pengaturan</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" style="border-radius: 8px;" href="<?= BASEURL ?>/auth/logout"><i data-lucide="log-out" class="me-2 d-inline-block" style="width: 16px; height: 16px;"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content Wrapper -->
        <main class="main-content slide-up">
<?php endif; ?>
