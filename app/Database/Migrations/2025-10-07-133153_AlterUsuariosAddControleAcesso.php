<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsuariosAddControleAcesso extends Migration
{
    public function up()
    {
        $this->forge->addColumn('usuarios', [
            'perfil' => [
                'type'       => 'ENUM',
                'constraint' => ['admin','usuario'],
                'default'    => 'usuario',
                'after'      => 'senha',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pendente','aprovado','bloqueado'],
                'default'    => 'pendente',
                'after'      => 'perfil',
            ],
            'ultimo_login' => [
                'type' => 'DATETIME',
                'null' => true,
                'after'=> 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('usuarios', ['perfil','status','ultimo_login']);
    }
}
