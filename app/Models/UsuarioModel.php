<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nome','email','senha','perfil','status','criado_em','atualizado_em','ultimo_login'];

    protected $useTimestamps = true;
    protected $createdField  = 'criado_em';
    protected $updatedField  = 'atualizado_em';

    protected $validationRules = [
        'nome'  => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|is_unique[usuarios.email,id,{id}]',
        'senha' => 'permit_empty|min_length[6]',
        'perfil'=> 'in_list[admin,usuario]',
        'status'=> 'in_list[pendente,aprovado,bloqueado]',
    ];
}
