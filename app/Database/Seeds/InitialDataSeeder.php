<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\MahasiswaModel;
use App\Models\DosenModel;
use App\Models\MataKuliahModel;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        $mhsModel = new MahasiswaModel();
        $dsnModel = new DosenModel();
        $mkModel = new MataKuliahModel();

        // Mahasiswa
        if (!$userModel->where('username', 'H1D025059')->first()) {
            $userModel->insert([
                'username' => 'H1D025059',
                'password' => password_hash('H1D025059', PASSWORD_BCRYPT),
                'role' => 'mahasiswa'
            ]);
            $userIdMhs = $userModel->insertID();
            
            $mhsModel->insert([
                'nim' => 'H1D025059',
                'nama_mahasiswa' => 'Budi Santoso',
                'jurusan' => 'Informatika',
                'angkatan' => 2025,
                'user_id' => $userIdMhs
            ]);
        }

        // Dosen
        if (!$userModel->where('username', '12345678')->first()) {
            $userModel->insert([
                'username' => '12345678',
                'password' => password_hash('12345678', PASSWORD_BCRYPT),
                'role' => 'dosen'
            ]);
            $userIdDsn = $userModel->insertID();
            
            $dsnModel->insert([
                'nidn' => '12345678',
                'nama_dosen' => 'Dr. Andi',
                'email' => 'andi@kampus.ac.id',
                'user_id' => $userIdDsn
            ]);
        }

        // Mata Kuliah
        if (!$mkModel->find('IF101')) {
            $mkModel->insert([
                'kode_mk' => 'IF101',
                'nama_mk' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'semester' => 1
            ]);
        }
        if (!$mkModel->find('IF102')) {
            $mkModel->insert([
                'kode_mk' => 'IF102',
                'nama_mk' => 'Matematika Diskrit',
                'sks' => 3,
                'semester' => 1
            ]);
        }
        if (!$mkModel->find('IF103')) {
            $mkModel->insert([
                'kode_mk' => 'IF103',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester' => 2
            ]);
        }
    }
}
