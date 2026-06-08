<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS Mahasiswa - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('mahasiswa') ?>">SIAKAD MAHASISWA</a>
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm ms-auto">Logout</a>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Kartu Rencana Studi (KRS)</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Mata Kuliah</button>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Mata Kuliah Diambil</h5></div>
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $totalSks = 0; foreach($krs as $item): $totalSks += $item['sks']; ?>
                    <tr>
                        <td><?= $item['kode_mk'] ?></td>
                        <td><?= $item['nama_mk'] ?></td>
                        <td><?= $item['sks'] ?></td>
                        <td><?= $item['semester'] ?></td>
                        <td><a href="<?= base_url('mahasiswa/hapusKrs/' . $item['id_krs']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Batalkan Mata Kuliah ini?')">Hapus</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="2" class="text-end fw-bold">Total SKS:</td>
                        <td colspan="3" class="fw-bold"><?= $totalSks ?> SKS</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Modal Tambah KRS -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= base_url('mahasiswa/tambahKrs') ?>" method="POST" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Tambah Mata Kuliah ke KRS</h5></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Mata Kuliah</label>
                        <select name="kode_mk" class="form-select" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            <?php foreach($mata_kuliah as $mk): ?>
                                <option value="<?= $mk['kode_mk'] ?>"><?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?> (<?= $mk['sks'] ?> SKS)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
