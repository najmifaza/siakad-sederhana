<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\MahasiswaModel;
use App\Models\DosenModel;
use App\Models\MataKuliahModel;
use App\Models\KrsModel;
use App\Models\NilaiModel;

class MassDataSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        $mhsModel = new MahasiswaModel();
        $dsnModel = new DosenModel();
        $mkModel = new MataKuliahModel();
        $krsModel = new KrsModel();
        $nilaiModel = new NilaiModel();

        // Arrays of names for generation
        $firstNames = ['Budi', 'Andi', 'Siti', 'Dewi', 'Ahmad', 'Rina', 'Joko', 'Sri', 'Agus', 'Tari', 'Eko', 'Fitri', 'Hadi', 'Maya', 'Iwan', 'Nina', 'Rudi', 'Sari', 'Yudi', 'Dian'];
        $lastNames = ['Santoso', 'Wijaya', 'Kusuma', 'Putri', 'Pratama', 'Lestari', 'Setiawan', 'Wahyuni', 'Saputra', 'Indah', 'Nugroho', 'Rahayu', 'Susanto', 'Sari', 'Gunawan', 'Utami', 'Hidayat', 'Pertiwi', 'Wibowo', 'Ningsih'];
        $jurusans = ['Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Ilmu Komunikasi', 'Manajemen'];

        // Generate 30 Mahasiswa
        $mahasiswaList = [];
        for ($i = 1; $i <= 30; $i++) {
            $nim = 'H1D' . str_pad($i + 2000, 4, '0', STR_PAD_LEFT);
            $nama = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
            
            if (!$userModel->where('username', $nim)->first()) {
                $userModel->insert([
                    'username' => $nim,
                    'password' => password_hash($nim, PASSWORD_BCRYPT),
                    'role' => 'mahasiswa'
                ]);
                $userId = $userModel->insertID();
                
                $mhsModel->insert([
                    'nim' => $nim,
                    'nama_mahasiswa' => $nama,
                    'jurusan' => $jurusans[array_rand($jurusans)],
                    'angkatan' => rand(2023, 2025),
                    'user_id' => $userId
                ]);
            }
            $mahasiswaList[] = $nim;
        }

        // Generate 10 Dosen
        for ($i = 1; $i <= 10; $i++) {
            $nidn = '001122' . str_pad($i + 10, 2, '0', STR_PAD_LEFT);
            $nama = 'Dr. ' . $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
            
            if (!$userModel->where('username', $nidn)->first()) {
                $userModel->insert([
                    'username' => $nidn,
                    'password' => password_hash($nidn, PASSWORD_BCRYPT),
                    'role' => 'dosen'
                ]);
                $userId = $userModel->insertID();
                
                $dsnModel->insert([
                    'nidn' => $nidn,
                    'nama_dosen' => $nama,
                    'email' => strtolower(str_replace([' ', '.'], ['', ''], $nama)) . '@kampus.ac.id',
                    'user_id' => $userId
                ]);
            }
        }

        // Generate 15 Mata Kuliah
        $mkPrefixes = ['IF', 'SI', 'TE', 'IK', 'MJ'];
        $mkNames = ['Pemrograman Web', 'Sistem Operasi', 'Kecerdasan Buatan', 'Jaringan Komputer', 'Keamanan Siber', 'Analisis Data', 'Manajemen Proyek', 'Etika Profesi', 'Komputasi Cloud', 'Pemrograman Mobile', 'Pengembangan Game', 'Sistem Basis Data', 'Matematika Lanjut', 'Fisika Dasar', 'Bahasa Inggris'];
        
        $mkList = [];
        for ($i = 0; $i < 15; $i++) {
            $kode = $mkPrefixes[array_rand($mkPrefixes)] . rand(200, 400) . $i;
            
            // Check if already exists just to be safe
            if (!$mkModel->find($kode)) {
                $mkModel->insert([
                    'kode_mk' => $kode,
                    'nama_mk' => $mkNames[$i],
                    'sks' => rand(2, 4),
                    'semester' => rand(1, 8)
                ]);
            }
            $mkList[] = $kode;
        }

        // Randomly add KRS and Nilai
        if (!empty($mahasiswaList) && !empty($mkList)) {
            foreach ($mahasiswaList as $nim) {
                // Each student takes 3 to 6 courses
                $numCourses = rand(3, 6);
                $shuffledMk = $mkList;
                shuffle($shuffledMk);
                $takenCourses = array_slice($shuffledMk, 0, $numCourses);
                
                foreach ($takenCourses as $kode_mk) {
                    // Check if already exists
                    if (!$krsModel->where('nim', $nim)->where('kode_mk', $kode_mk)->first()) {
                        $krsModel->insert([
                            'nim' => $nim,
                            'kode_mk' => $kode_mk,
                            'tahun_akademik' => '2025/2026'
                        ]);
                        $id_krs = $krsModel->insertID();
                        
                        // 70% chance to have a grade
                        if (rand(1, 100) <= 70) {
                            $nilai_angka = rand(40, 100);
                            $nilai_huruf = 'E';
                            if ($nilai_angka >= 85) $nilai_huruf = 'A';
                            elseif ($nilai_angka >= 70) $nilai_huruf = 'B';
                            elseif ($nilai_angka >= 55) $nilai_huruf = 'C';
                            elseif ($nilai_angka >= 40) $nilai_huruf = 'D';

                            $nilaiModel->insert([
                                'id_krs' => $id_krs,
                                'nilai_angka' => $nilai_angka,
                                'nilai_huruf' => $nilai_huruf
                            ]);
                        }
                    }
                }
            }
        }
    }
}
