<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\UserModel;
use App\Models\DosenModel;
use App\Models\MataKuliahModel;
class Admin extends BaseController
{
    protected $mahasiswaModel;
    protected $userModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->userModel = new UserModel();
        $this->dosenModel = new DosenModel();
        $this->mataKuliahModel = new MataKuliahModel();
    }

    private function checkAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        return view('admin/dashboard');
    }

    // ================= CRUD MAHASISWA =================

    // 1. Menampilkan Halaman List Mahasiswa
    public function mahasiswa()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');

        $data['mahasiswa'] = $this->mahasiswaModel->getMahasiswaWithUser();
        return view('admin/mahasiswa/index', $data);
    }

    // 2. Memproses Simpan Data Mahasiswa Baru
    public function simpanMahasiswa()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');

        $nim = $this->request->getPost('nim');
        $nama = $this->request->getPost('nama_mahasiswa');
        $jurusan = $this->request->getPost('jurusan');
        $angkatan = $this->request->getPost('angkatan');

        // Akun login otomatis menggunakan NIM sebagai username & password
        $username = $nim;
        $password = password_hash($nim, PASSWORD_BCRYPT); 

        // Transaksi Database dimulai agar jika salah satu gagal, semua dibatalkan
        $db = \Config\Database::connect();
        $db->transStart();

        // Input ke tabel users terlebih dahulu
        $this->userModel->insert([
            'username' => $username,
            'password' => $password,
            'role'     => 'mahasiswa'
        ]);

        // Ambil ID user yang baru saja terbuat
        $userId = $this->userModel->insertID();

        // Input ke tabel mahasiswa
        $this->mahasiswaModel->insert([
            'nim'            => $nim,
            'nama_mahasiswa' => $nama,
            'jurusan'        => $jurusan,
            'angkatan'       => $angkatan,
            'user_id'        => $userId
        ]);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            session()->setFlashdata('error', 'Gagal menambahkan data mahasiswa.');
        } else {
            session()->setFlashdata('success', 'Data mahasiswa dan akun login berhasil dibuat!');
        }

        return redirect()->to('/admin/mahasiswa');
    }

    // 3. Menghapus Data Mahasiswa
    public function hapusMahasiswa($nim)
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');

        // Ambil data mahasiswa untuk tahu user_id-nya
        $mhs = $this->mahasiswaModel->find($nim);
        
        if ($mhs) {
            // Karena foreign key diset CASCADE pada relasi tabel, 
            // menghapus akun di tabel users akan otomatis menghapus data di tabel mahasiswa.
            $this->userModel->delete($mhs['user_id']);
            session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus.');
        }

        return redirect()->to('/admin/mahasiswa');
    }// ================= CRUD DOSEN =================

    public function dosen()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $data['dosen'] = $this->dosenModel->getDosenWithUser();
        return view('admin/dosen/index', $data);
    }

    public function simpanDosen()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');

        $nidn = $this->request->getPost('nidn');
        $nama = $this->request->getPost('nama_dosen');
        $email = $this->request->getPost('email');

        $db = \Config\Database::connect();
        $db->transStart();

        // Buat akun login pakai NIDN
        $this->userModel->insert([
            'username' => $nidn,
            'password' => password_hash($nidn, PASSWORD_BCRYPT),
            'role'     => 'dosen'
        ]);

        $userId = $this->userModel->insertID();

        // Simpan data dosen
        $this->dosenModel->insert([
            'nidn'       => $nidn,
            'nama_dosen' => $nama,
            'email'      => $email,
            'user_id'    => $userId
        ]);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            session()->setFlashdata('error', 'Gagal menambahkan data dosen.');
        } else {
            session()->setFlashdata('success', 'Data dosen dan akun login berhasil dibuat!');
        }

        return redirect()->to('/admin/dosen');
    }

    public function hapusDosen($nidn)
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $dsn = $this->dosenModel->find($nidn);
        if ($dsn) {
            $this->userModel->delete($dsn['user_id']);
            session()->setFlashdata('success', 'Data dosen berhasil dihapus.');
        }
        return redirect()->to('/admin/dosen');
    }
// ================= CRUD MATA KULIAH =================

    public function mataKuliah()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $data['mata_kuliah'] = $this->mataKuliahModel->findAll();
        return view('admin/mata_kuliah/index', $data);
    }

    public function simpanMataKuliah()
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');

        $this->mataKuliahModel->insert([
            'kode_mk'  => $this->request->getPost('kode_mk'),
            'nama_mk'  => $this->request->getPost('nama_mk'),
            'sks'      => $this->request->getPost('sks'),
            'semester' => $this->request->getPost('semester'),
        ]);

        session()->setFlashdata('success', 'Mata Kuliah berhasil ditambahkan!');
        return redirect()->to('/admin/mataKuliah');
    }

    public function hapusMataKuliah($kode_mk)
    {
        if (!$this->checkAuth()) return redirect()->to('/auth');
        $this->mataKuliahModel->delete($kode_mk);
        session()->setFlashdata('success', 'Mata Kuliah berhasil dihapus.');
        return redirect()->to('/admin/mataKuliah');
    }}