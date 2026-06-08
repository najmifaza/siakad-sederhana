<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateMahasiswaTable extends Migration {
    public function up() {
        $this->forge->addField([
            'nim' => ['type' => 'VARCHAR', 'constraint' => '20'],
            'nama_mahasiswa' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'jurusan' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'angkatan' => ['type' => 'INT', 'constraint' => 4],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('nim', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('mahasiswa');
    }
    public function down() { $this->forge->dropTable('mahasiswa'); }
}