<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 - Akses Ditolak | SIMPEG PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center p-5 bg-white rounded-4 shadow-sm" style="max-width: 480px;">
        <div class="text-danger mb-3"><i class="fa-solid fa-shield-halved fa-4x"></i></div>
        <h1 class="fw-bold text-dark">403</h1>
        <h5 class="fw-bold mb-2">Akses Ditolak (Forbidden)</h5>
        <p class="text-muted small mb-4">Maaf, peran akun Anda tidak memiliki izin otorisasi untuk mengakses halaman atau melakukan tindakan ini.</p>
        <a href="{{ url('/') }}" class="btn btn-primary px-4 rounded-3">Kembali ke Dashboard</a>
    </div>
</body>
</html>