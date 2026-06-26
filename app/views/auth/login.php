<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=<?= time() ?>">
</head>
<body class="auth-wrapper">

<div class="auth-card">
    <h2 class="auth-title">Log in</h2>
    <p class="auth-subtitle">Masuk ke akun Anda</p>



    <form action="<?= BASEURL ?>/auth/login" method="POST">
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
        
        <div class="auth-input-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="auth-input" placeholder="nama@perusahaan.com" required autofocus>
        </div>
        
        <div class="auth-input-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="auth-input" placeholder="••••••••" required>
        </div>

        <button type="submit" class="auth-btn">
            Log in
        </button>
    </form>
    
    <div class="auth-footer-text">
        Lupa kata sandi? <a href="#">Hubungi HRD</a>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

<!-- Session Flash Alert Handler -->
<?php 
$flash = Session::getFlash();
if ($flash):
?>
<script>
    Swal.fire({
        icon: '<?= $flash['type'] ?>', // success, error, warning, info
        title: '<?= htmlspecialchars($flash['title'], ENT_QUOTES, 'UTF-8') ?>',
        text: '<?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>',
        confirmButtonColor: '#6C5CE7',
        customClass: {
            popup: 'rounded-4'
        }
    });
</script>
<?php endif; ?>

</body>
</html>
