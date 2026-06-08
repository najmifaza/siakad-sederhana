<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateKrsTable extends Migration {
    public function up() {
        $this->forge->addField([
            'id_krs' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim' => ['type' => 'VARCHAR', 'constraint' => '20', 'null' => true],
            'kode_mk' => ['type' => 'VARCHAR', 'constraint' => '20', 'null' => true],
            'tahun_akademik' => ['type' => 'VARCHAR', 'constraint' => '9'],
        ]);
        $this->forge->addKey('id_krs', true);
        $this->forge->addForeignKey('nim', 'mahasiswa', 'nim', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kode_mk', 'mata_kuliah', 'kode_mk', 'CASCADE', 'CASCADE');
        $this->forge->createTable('krs');
    }
    public function down() { $this->forge->dropTable('krs'); }
}