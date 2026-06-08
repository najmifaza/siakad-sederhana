<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\NilaiModel;
use App\Models\MataKuliahModel;

class Dosen extends BaseController
{
    protected $krsModel;
    protected $nilaiModel;
    protected $mkModel;

    public function __construct()
    {
        $this->krsModel = new KrsModel();
        $this->nilaiModel = new NilaiModel();
        $this->mkModel = new MataKuliahModel();
    }

    private function checkAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'dosen') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        return view('dosen/dashboard');
    }

    public function mataKuliah()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $data['mata_kuliah'] = $this->mkModel->findAll();
        return view('dosen/mata_kuliah', $data);
    }

    public function inputNilai($kode_mk)
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        
        $data['mk'] = $this->mkModel->find($kode_mk);
        $data['krs'] = $this->krsModel->getKrsByMataKuliah($kode_mk);
        
        return view('dosen/input_nilai', $data);
    }

    public function simpanNilai()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        
        $id_krs = $this->request->getPost('id_krs');
        $kode_mk = $this->request->getPost('kode_mk');
        $nilai_angka = $this->request->getPost('nilai_angka');
        
        // Konversi nilai angka ke huruf
        $nilai_huruf = 'E';
        if ($nilai_angka >= 85) $nilai_huruf = 'A';
        elseif ($nilai_angka >= 70) $nilai_huruf = 'B';
        elseif ($nilai_angka >= 55) $nilai_huruf = 'C';
        elseif ($nilai_angka >= 40) $nilai_huruf = 'D';

        $id_nilai = $this->request->getPost('id_nilai');
        
        if ($id_nilai) {
            $this->nilaiModel->update($id_nilai, [
                'nilai_angka' => $nilai_angka,
                'nilai_huruf' => $nilai_huruf
            ]);
        } else {
            $this->nilaiModel->insert([
                'id_krs' => $id_krs,
                'nilai_angka' => $nilai_angka,
                'nilai_huruf' => $nilai_huruf
            ]);
        }
        
        return redirect()->to('/dosen/inputNilai/' . $kode_mk);
    }
}
