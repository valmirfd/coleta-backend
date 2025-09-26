<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoutes extends Migration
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
            'company_id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,                
            ],
            'name'       => [
                'type'       => 'VARCHAR',
                'constraint' => '128',
            ],         
            'description'       => [
                'type'       => 'TEXT',
                'constraint' => '2000',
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
        $this->forge->addKey('company_id');
        $this->forge->addKey('name');
       
        $this->forge->addForeignKey('company_id', 'companies', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('routes');
    }

    public function down()
    {
        $this->forge->dropTable('routes');
    }
}
