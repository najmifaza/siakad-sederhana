<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SIAKAD ADMIN</a>
            <div class="ms-auto">
                <span class="text-white me-3">Halo, <?= session()->get('username') ?>!</span>
                <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
                    <div class="container-fluid py-2">
                        <h1 class="display-5 fw-bold text-primary">Selamat Datang di SIAKAD</h1>
                        <p class="col-md-8 fs-4">Sistem Informasi Akademik Sederhana berbasis CodeIgniter 4.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="card h-100 border-start border-primary border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Kelola Mahasiswa</h5>
                        <p class="card-text text-muted">Tambah, lihat, ubah, dan hapus data master mahasiswa.</p>
                        <a href="<?= base_url('admin/mahasiswa') ?>" class="btn btn-outline-primary btn-sm">Buka Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Kelola Dosen</h5>
                        <p class="card-text text-muted">Tambah, lihat, ubah, dan hapus data master dosen pengampu.</p>
                        <a href="<?= base_url('admin/dosen') ?>" class="btn btn-outline-success btn-sm">Buka Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Kelola Mata Kuliah</h5>
                        <p class="card-text text-muted">Manajemen data mata kuliah, jumlah SKS, dan semester.</p>
                        <a href="<?= base_url('admin/mataKuliah') ?>" class="btn btn-outline-warning btn-sm">Buka Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>