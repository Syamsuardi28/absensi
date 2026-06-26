<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f1f5f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        .error-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            padding: 50px 40px;
            max-width: 500px;
            text-align: center;
        }
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0;
            line-height: 1;
        }
    </style>
</head>
<body>

<div class="error-card">
    <div class="error-code">404</div>
    <h3 class="fw-bold mt-3 text-dark">Halaman Tidak Ditemukan</h3>
    <p class="text-secondary mb-4">Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan ke alamat lain.</p>
    
    <a href="<?= BASEURL ?>" class="btn btn-primary px-4 py-2 fw-semibold" style="background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%); border: none; border-radius: 10px;">
        <i class="bi bi-house-door-fill me-1"></i> Kembali ke Dashboard
    </a>
</div>

</body>
</html>
