<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            // Membuat password 'admin123' yang terenkripsi aman sesuai standar bcrpyt
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role'     => 'admin',
        ];

        // Menyuntikkan data ke tabel users
        $this->db->table('users')->insert($data);
    }
}