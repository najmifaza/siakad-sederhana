<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dosen - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dosen') ?>">SIAKAD DOSEN</a>
            <div class="ms-auto">
                <span class="text-white me-3">Halo, <?= session()->get('username') ?>!</span>
                <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <h1 class="display-5 fw-bold text-primary">Selamat Datang Dosen</h1>
            <p class="fs-4">Sistem Informasi Akademik Sederhana - Panel Pengajar.</p>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="card h-100 border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Input Nilai</h5>
                        <p class="text-muted">Pilih mata kuliah dan masukkan nilai untuk mahasiswa Anda.</p>
                        <a href="<?= base_url('dosen/mataKuliah') ?>" class="btn btn-outline-warning btn-sm">Buka Menu Input Nilai</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
