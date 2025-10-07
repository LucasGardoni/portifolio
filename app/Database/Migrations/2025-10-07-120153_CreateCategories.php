<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategorias extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id'           => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'nome'         => ['type'=>'VARCHAR','constraint'=>100],
            'slug'         => ['type'=>'VARCHAR','constraint'=>120,'unique'=>true], // <- mantém
            'criado_em'    => ['type'=>'DATETIME','null'=>true],
            'atualizado_em'=> ['type'=>'DATETIME','null'=>true],
            'excluido_em'  => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('categorias', true, ['ENGINE'=>'InnoDB']);

    }

    public function down()
    {
        $this->forge->dropTable('categorias', true);
    }
}
