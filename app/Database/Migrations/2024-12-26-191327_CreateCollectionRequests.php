<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCollectionRequests extends Migration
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
            'user_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'waste_type_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'company_id'         => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'null'           => true,
                'default'        => null,
                'comment'        => 'Será definido pelo superadmin',
            ],
            'quantity'       => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'preferred_date'       => [
                'type'       => 'DATE',
                'null'       => true,
                'default'    => null,
            ],
            'status'       => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'collected', 'cancelled'],
            ],
            'address'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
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

        $this->forge->addKey('user_id');
        $this->forge->addKey('waste_type_id');
        $this->forge->addKey('company_id');
        $this->forge->addKey('quantity');
        $this->forge->addKey('preferred_date');


        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('waste_type_id', 'waste_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('company_id', 'companies', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('collection_requests');
    }

    public function down()
    {
        $this->forge->dropTable('collection_requests');
    }
}
