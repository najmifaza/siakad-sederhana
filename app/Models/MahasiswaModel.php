<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'nim';
    protected $allowedFields    = ['nim', 'nama_mahasiswa', 'jurusan', 'angkatan', 'user_id'];

    // Fungsi untuk mengambil data mahasiswa digabung (JOIN) dengan username-nya
    public function getMahasiswaWithUser()
    {
        return $this->select('mahasiswa.*, users.username')
                    ->join('users', 'users.id = mahasiswa.user_id')
                    ->findAll();
    }
}