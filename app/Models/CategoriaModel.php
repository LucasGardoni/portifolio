<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table            = 'categorias';
    protected $primaryKey       = 'id';

    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['nome', 'slug'];

    protected $useTimestamps    = true;
    protected $createdField     = 'criado_em';
    protected $updatedField     = 'atualizado_em';
    protected $deletedField     = 'excluido_em';

    protected $validationRules  = [
        'nome' => 'required|min_length[2]|max_length[100]'
    ];

    protected $beforeInsert = ['makeSlug'];
    protected $beforeUpdate = ['makeSlug'];

    protected function makeSlug(array $data)
    {
        if (!empty($data['data']['nome']) && empty($data['data']['slug'])) {
            $data['data']['slug'] = url_title($data['data']['nome'], '-', true);
        }
        return $data;
    }
}
