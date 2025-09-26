<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePoints extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'route_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'address'       => [
                'type'       => 'VARCHAR',
                'constraint' => '128',
            ],
            'schedule_time'       => [
                'type'       => 'DATETIME',
                'null'       => true,
                'default'    => null,
                'comment'    => 'Data e hora programados para a coleta',
            ],
            'status'       => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'collected', 'cancelled'],
            ],
            'created_at'       => [
                'type'       => 'DATETIME',
                'null'       => true,
                'default'    => null,
            ],
            'updated_at'       => [
                'type'       => 'DATETIME',
                'null'       => true,
                'default'    => null,
            ],
        ]);


        $this->forge->addKey('id', true); // primary key
        $this->forge->addKey('route_id');
        $this->forge->addKey('address');
        $this->forge->addKey('schedule_time');
        $this->forge->addKey('status');

        $this->forge->addForeignKey('route_id', 'routes', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('points');
    }

    public function down()
    {
        $this->forge->dropTable('points');
    }
}
