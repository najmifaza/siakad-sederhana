<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KHS Mahasiswa - SIAKAD</title>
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
            <h2 class="fw-bold">Kartu Hasil Studi (KHS)</h2>
            <button class="btn btn-secondary" onclick="window.print()">Cetak Laporan</button>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Hasil Studi Akademik</h5></div>
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Nilai Angka</th><th>Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalSks = 0; 
                    $totalBobot = 0;
                    foreach($krs as $item): 
                        $totalSks += $item['sks']; 
                        
                        // Hitung bobot IPK
                        $bobot = 0;
                        if ($item['nilai_huruf'] == 'A') $bobot = 4;
                        elseif ($item['nilai_huruf'] == 'B') $bobot = 3;
                        elseif ($item['nilai_huruf'] == 'C') $bobot = 2;
                        elseif ($item['nilai_huruf'] == 'D') $bobot = 1;
                        
                        $totalBobot += ($bobot * $item['sks']);
                    ?>
                    <tr>
                        <td><?= $item['kode_mk'] ?></td>
                        <td><?= $item['nama_mk'] ?></td>
                        <td><?= $item['sks'] ?></td>
                        <td><?= $item['semester'] ?></td>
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
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="2" class="text-end fw-bold">Total SKS Diambil:</td>
                        <td colspan="4" class="fw-bold"><?= $totalSks ?> SKS</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-end fw-bold text-primary">Indeks Prestasi Kumulatif (IPK):</td>
                        <td colspan="4" class="fw-bold text-primary">
                            <?php 
                            if ($totalSks > 0) {
                                echo number_format($totalBobot / $totalSks, 2);
                            } else {
                                echo "0.00";
                            }
                            ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>
