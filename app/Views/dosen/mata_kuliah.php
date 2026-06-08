<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Mata Kuliah - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dosen') ?>">SIAKAD DOSEN</a>
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm ms-auto">Logout</a>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Pilih Mata Kuliah untuk Dinilai</h2>
        </div>
        <div class="card shadow-sm">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($mata_kuliah as $mk): ?>
                    <tr>
                        <td><?= $mk['kode_mk'] ?></td>
                        <td><?= $mk['nama_mk'] ?></td>
                        <td><?= $mk['sks'] ?> SKS</td>
                        <td>Semester <?= $mk['semester'] ?></td>
                        <td><a href="<?= base_url('dosen/inputNilai/' . $mk['kode_mk']) ?>" class="btn btn-primary btn-sm">Lihat Mahasiswa & Input Nilai</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
