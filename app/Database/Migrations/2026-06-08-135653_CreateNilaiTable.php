<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateNilaiTable extends Migration {
    public function up() {
        $this->forge->addField([
            'id_nilai' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_krs' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'nilai_angka' => ['type' => 'INT', 'constraint' => 3, 'null' => true],
            'nilai_huruf' => ['type' => 'VARCHAR', 'constraint' => '2', 'null' => true],
        ]);
        $this->forge->addKey('id_nilai', true);
        $this->forge->addForeignKey('id_krs', 'krs', 'id_krs', 'CASCADE', 'CASCADE');
        $this->forge->createTable('nilai');
    }
    public function down() { $this->forge->dropTable('nilai'); }
}