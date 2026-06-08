<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateDosenTable extends Migration {
    public function up() {
        $this->forge->addField([
            'nidn' => ['type' => 'VARCHAR', 'constraint' => '20'],
            'nama_dosen' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'email' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('nidn', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('dosen');
    }
    public function down() { $this->forge->dropTable('dosen'); }
}