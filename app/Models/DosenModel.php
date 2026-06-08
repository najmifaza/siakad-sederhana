<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table            = 'dosen';
    protected $primaryKey       = 'nidn';
    protected $allowedFields    = ['nidn', 'nama_dosen', 'email', 'user_id'];

    public function getDosenWithUser()
    {
        return $this->select('dosen.*, users.username')
                    ->join('users', 'users.id = dosen.user_id')
                    ->findAll();
    }
}