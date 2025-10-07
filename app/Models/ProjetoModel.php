<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjetoModel extends Model
{
    protected $table            = 'projetos';
    protected $primaryKey       = 'id';

    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'categoria_id','titulo','slug','descricao','tecnologias',
        'link_externo','imagem_capa','status','publicado_em'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'criado_em';
    protected $updatedField     = 'atualizado_em';
    protected $deletedField     = 'excluido_em';

    protected $validationRules  = [
        'categoria_id' => 'required|is_natural_no_zero|is_not_unique[categorias.id]',
        'titulo'       => 'required|min_length[3]|max_length[150]',
        'slug'         => 'permit_empty|is_unique[projetos.slug,id,{id}]',
        'status'       => 'permit_empty|in_list[rascunho,publicado]',
        'link_externo' => 'permit_empty|valid_url',
    ];

    protected $beforeInsert = ['slugAuto'];
    protected $beforeUpdate = ['slugAuto'];

    protected function slugAuto(array $data)
    {
        if (empty($data['data']['slug']) && !empty($data['data']['titulo'])) {
            helper('text');
            $data['data']['slug'] = url_title($data['data']['titulo'], '-', true) . '-' . random_string('numeric', 3);
        }
        return $data;
    }

    public function publicadosComCategoria(?int $categoriaId = null)
    {
        $builder = $this->select('projetos.*, categorias.nome AS categoria_nome')
                        ->join('categorias', 'categorias.id = projetos.categoria_id', 'left')
                        ->where('projetos.status', 'publicado')
                        ->orderBy('projetos.publicado_em', 'DESC');

        if ($categoriaId) {
            $builder->where('projetos.categoria_id', $categoriaId);
        }
        return $builder;
    }


    public function totalProjetos(?string $status = null): int

    {
        $b = $this->builder();
        if ($status) {
            $b->where('status', $status);
        }
        return (int) $b->countAllResults();
    }

    public function totalCategorias(): int
    {
        return (int) $this->db->table('categorias')->countAllResults();
    }

    public function contarPorCategoria(?string $status = 'publicado'): array
    {
        $b = $this->db->table('projetos p')
            ->select('c.nome AS categoria, COUNT(p.id) AS total')
            ->join('categorias c', 'c.id = p.categoria_id', 'left')
            ->groupBy('c.nome')
            ->orderBy('total', 'DESC');

        if ($status) {
            $b->where('p.status', $status);
        }
        return $b->get()->getResultArray();
    }

  
    public function contarPublicadosPorMes(int $ano): array
    {    
        return array_values($map); 
    }

    public function ultimos(int $limite = 8): array
    {
        return $this->select('projetos.*, categorias.nome AS categoria_nome')
            ->join('categorias', 'categorias.id = projetos.categoria_id', 'left')
            ->orderBy('id','DESC')
            ->limit($limite)
            ->find();
    }
}
