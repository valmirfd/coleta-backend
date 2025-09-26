<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCollectionRecords extends Migration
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
            'point_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'waste_type_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'quantity'       => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'collection_date'       => [
                'type'       => 'DATETIME',
                'null'       => true,
                'default'    => null,
            ],
            'notes'       => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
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
        
        $this->forge->addKey('point_id');
        $this->forge->addKey('waste_type_id');
        $this->forge->addKey('quantity');
        $this->forge->addKey('collection_date');

        $this->forge->addForeignKey('point_id', 'points', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('waste_type_id', 'waste_types', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('collection_records');
    }

    public function down()
    {
        $this->forge->dropTable('collection_records');
    }
}
