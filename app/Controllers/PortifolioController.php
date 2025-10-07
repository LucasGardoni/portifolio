<?php

namespace App\Controllers;

use App\Models\ProjetoModel;
use App\Models\CategoriaModel;

class PortifolioController extends BaseController
{
    public function index()
    
    {
        $projetoModel   = new \App\Models\ProjetoModel();
        $categoriaModel = new \App\Models\CategoriaModel();

        $catParam    = $this->request->getGet('categoria_id');
        $categoriaId = ($catParam !== null && $catParam !== '') ? (int) $catParam : null;

        $query               = $projetoModel->publicadosComCategoria($categoriaId);
        $dados['projetos']   = $query->paginate(9);
        $dados['paginacao']  = $projetoModel->pager;
        $dados['categorias'] = $categoriaModel->orderBy('nome')->findAll();
        $dados['categoriaIdSelecionada'] = $categoriaId;

        return view('site/portifolio', $dados);
    }


    public function detalhes(string $slug)
    {
        $projeto = (new ProjetoModel())
            ->select('projetos.*, categorias.nome AS categoria_nome')
            ->join('categorias', 'categorias.id = projetos.categoria_id', 'left')
            ->where('projetos.slug', $slug)
            ->first();

        if (!$projeto) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Projeto não encontrado");
        }

        return view('site/detalhes', ['projeto' => $projeto]);
    }
}
