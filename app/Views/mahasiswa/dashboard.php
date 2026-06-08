<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('mahasiswa') ?>">SIAKAD MAHASISWA</a>
            <div class="ms-auto">
                <span class="text-white me-3">Halo, <?= session()->get('username') ?>!</span>
                <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <h1 class="display-5 fw-bold text-primary">Selamat Datang di SIAKAD</h1>
            <p class="fs-4">Sistem Informasi Akademik Sederhana - Panel Mahasiswa.</p>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="card h-100 border-start border-primary border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Isi KRS</h5>
                        <p class="text-muted">Pilih mata kuliah yang akan diambil semester ini.</p>
                        <a href="<?= base_url('mahasiswa/krs') ?>" class="btn btn-outline-primary btn-sm">Buka Menu KRS</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Laporan KHS</h5>
                        <p class="text-muted">Lihat hasil studi dan nilai Anda di sini.</p>
                        <a href="<?= base_url('mahasiswa/khs') ?>" class="btn btn-outline-success btn-sm">Buka Menu KHS</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
