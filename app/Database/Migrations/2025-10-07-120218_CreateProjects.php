<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjetos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'categoria_id'  => ['type'=>'INT','unsigned'=>true],
            'titulo'        => ['type'=>'VARCHAR','constraint'=>150],
            'slug'          => ['type'=>'VARCHAR','constraint'=>170,'unique'=>true],
            'descricao'     => ['type'=>'TEXT','null'=>true],
            'tecnologias'   => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'link_externo'  => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'imagem_capa'   => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'status'        => [
                'type'=>'ENUM',
                'constraint'=>['rascunho','publicado'],
                'default'=>'rascunho'
            ],
            'publicado_em'  => ['type'=>'DATETIME','null'=>true],
            'criado_em'     => ['type'=>'DATETIME','null'=>true],
            'atualizado_em' => ['type'=>'DATETIME','null'=>true],
            'excluido_em'   => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('categoria_id', 'categorias', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('projetos', true, ['ENGINE'=>'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('projetos', true);
    }
}
