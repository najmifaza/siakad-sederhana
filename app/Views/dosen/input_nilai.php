<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai - SIAKAD</title>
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
        <div class="mb-4">
            <a href="<?= base_url('dosen/mataKuliah') ?>" class="btn btn-secondary btn-sm mb-2">&larr; Kembali</a>
            <h2 class="fw-bold">Input Nilai Mahasiswa</h2>
            <h5 class="text-muted"><?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?></h5>
        </div>
        
        <div class="card shadow-sm">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>NIM</th><th>Nama Mahasiswa</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($krs)): ?>
                        <tr><td colspan="5" class="text-center">Belum ada mahasiswa yang mengambil mata kuliah ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach($krs as $item): ?>
                    <tr>
                        <td><?= $item['nim'] ?></td>
                        <td><?= $item['nama_mahasiswa'] ?></td>
                        <td>
                            <?php if($item['nilai_angka']): ?>
                                <span class="badge bg-primary"><?= $item['nilai_angka'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Belum dinilai</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item['nilai_huruf']): ?>
                                <span class="badge bg-success"><?= $item['nilai_huruf'] ?></span>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalNilai<?= $item['id_krs'] ?>">
                                <?= $item['nilai_angka'] ? 'Edit Nilai' : 'Input Nilai' ?>
                            </button>
                            
                            <!-- Modal Input/Edit Nilai -->
                            <div class="modal fade" id="modalNilai<?= $item['id_krs'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('dosen/simpanNilai') ?>" method="POST" class="modal-content">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_krs" value="<?= $item['id_krs'] ?>">
                                        <input type="hidden" name="kode_mk" value="<?= $mk['kode_mk'] ?>">
                                        <input type="hidden" name="id_nilai" value="<?= $item['id_nilai'] ?? '' ?>">
                                        
                                        <div class="modal-header"><h5 class="modal-title">Input Nilai: <?= $item['nama_mahasiswa'] ?></h5></div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nilai Angka (0-100)</label>
                                                <input type="number" name="nilai_angka" class="form-control" required min="0" max="100" value="<?= $item['nilai_angka'] ?? '' ?>">
                                            </div>
                                            <small class="text-muted">Nilai Huruf akan dihitung otomatis (>=85: A, >=70: B, >=55: C, >=40: D, <40: E)</small>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
