<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateMataKuliahTable extends Migration {
    public function up() {
        $this->forge->addField([
            'kode_mk' => ['type' => 'VARCHAR', 'constraint' => '20'],
            'nama_mk' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'sks' => ['type' => 'INT', 'constraint' => 2],
            'semester' => ['type' => 'INT', 'constraint' => 2],
        ]);
        $this->forge->addKey('kode_mk', true);
        $this->forge->createTable('mata_kuliah');
    }
    public function down() { $this->forge->dropTable('mata_kuliah'); }
}