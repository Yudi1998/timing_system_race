<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RaceResults extends Migration
{
    public function up() {
    $this->forge->addField([
        'id'                      => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'participane_name'        => ['type' => 'VARCHAR', 'constraint' => 100],
        'start_time'              => ['type' => 'DATETIME'],
        'end_time'                => ['type' => 'DATETIME', 'null' => true],
        'duration'                => ['type' => 'FLOAT', 'null' => true],
        'status'                  => ['type' => 'ENUM', 'constraint' => ['pending', 'running', 'finished'], 'default' => 'pending', 'null' => false],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('race_results');
}

    public function down()
    {
        //
    }
}
