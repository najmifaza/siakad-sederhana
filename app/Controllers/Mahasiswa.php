<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MataKuliahModel;

class Mahasiswa extends BaseController
{
    protected $krsModel;
    protected $mkModel;

    public function __construct()
    {
        $this->krsModel = new KrsModel();
        $this->mkModel = new MataKuliahModel();
    }

    private function checkAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'mahasiswa') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        return view('mahasiswa/dashboard');
    }

    public function krs()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $nim = session()->get('username'); // User ID for mahasiswa is NIM
        
        $data['mata_kuliah'] = $this->mkModel->findAll();
        $data['krs'] = $this->krsModel->getKrsMahasiswa($nim);
        
        return view('mahasiswa/krs', $data);
    }

    public function tambahKrs()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        
        $nim = session()->get('username');
        $kode_mk = $this->request->getPost('kode_mk');
        $tahun_akademik = '2025/2026';
        
        // Cek jika sudah ada di KRS
        $exists = $this->krsModel->where('nim', $nim)->where('kode_mk', $kode_mk)->first();
        if (!$exists) {
            $this->krsModel->insert([
                'nim' => $nim,
                'kode_mk' => $kode_mk,
                'tahun_akademik' => $tahun_akademik
            ]);
        }
        
        return redirect()->to('/mahasiswa/krs');
    }

    public function hapusKrs($id_krs)
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        
        $krs = $this->krsModel->find($id_krs);
        if ($krs && $krs['nim'] == session()->get('username')) {
            $this->krsModel->delete($id_krs);
        }
        
        return redirect()->to('/mahasiswa/krs');
    }

    public function khs()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $nim = session()->get('username');
        
        $data['krs'] = $this->krsModel->getKrsMahasiswa($nim);
        
        return view('mahasiswa/khs', $data);
    }
}
