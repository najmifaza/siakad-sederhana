<?php
namespace App\Models;
use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'id_krs';
    protected $allowedFields = ['nim', 'kode_mk', 'tahun_akademik'];

    public function getKrsMahasiswa($nim)
    {
        return $this->select('krs.*, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester, nilai.nilai_angka, nilai.nilai_huruf')
                    ->join('mata_kuliah', 'mata_kuliah.kode_mk = krs.kode_mk')
                    ->join('nilai', 'nilai.id_krs = krs.id_krs', 'left')
                    ->where('krs.nim', $nim)
                    ->findAll();
    }
    
    public function getKrsByMataKuliah($kode_mk)
    {
        return $this->select('krs.*, mahasiswa.nama_mahasiswa, nilai.nilai_angka, nilai.nilai_huruf, nilai.id_nilai')
                    ->join('mahasiswa', 'mahasiswa.nim = krs.nim')
                    ->join('nilai', 'nilai.id_krs = krs.id_krs', 'left')
                    ->where('krs.kode_mk', $kode_mk)
                    ->findAll();
    }
}
