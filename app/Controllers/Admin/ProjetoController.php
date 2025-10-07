<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjetoModel;
use App\Models\CategoriaModel;
use Config\Services;

class ProjetoController extends BaseController
{
    public function index()
    {
        $projetoModel = new ProjetoModel();
        $dados['projetos'] = $projetoModel
            ->select('projetos.*, categorias.nome AS categoria_nome')
            ->join('categorias', 'categorias.id = projetos.categoria_id', 'left')
            ->orderBy('projetos.id', 'DESC')
            ->findAll();

        return view('admin/projetos/index', $dados);
    }

    public function novo()
    {
        $dados['categorias'] = (new CategoriaModel())->orderBy('nome')->findAll();
        return view('admin/projetos/form', $dados);
    }


    public function salvar()
    {
        $model = new ProjetoModel();
        $dados = $this->request->getPost();
        $arquivo = $this->request->getFile('imagem_capa');

        if ($arquivo && $arquivo->isValid() && !$arquivo->hasMoved()) {
            $novoNome = $arquivo->getRandomName();
            $arquivo->move(WRITEPATH . 'uploads/projetos', $novoNome);
            $dados['imagem_capa'] = $novoNome;

            Services::image()->withFile(WRITEPATH . 'uploads/projetos/' . $novoNome)
                ->resize(1200, 1200, true, 'auto')->save();
        }

        if (!$model->insert($dados)) {
            return redirect()->back()->with('erros', $model->errors())->withInput();
        }

        return redirect()->to('/admin/projetos')->with('sucesso', 'Projeto criado!');
    }

    public function editar($id)
    {
        $model = new ProjetoModel();
        $dados['projeto'] = $model->find($id);
        $dados['categorias'] = (new CategoriaModel())->orderBy('nome')->findAll();

        return view('admin/projetos/form', $dados);
    }

    public function atualizar($id)
    {
        $model = new ProjetoModel();
        $dados = $this->request->getPost();
        $arquivo = $this->request->getFile('imagem_capa');

        if ($arquivo && $arquivo->isValid() && !$arquivo->hasMoved()) {
            $novoNome = $arquivo->getRandomName();
            $arquivo->move(WRITEPATH . 'uploads/projetos', $novoNome);
            $dados['imagem_capa'] = $novoNome;
        }

        if (!$model->update($id, $dados)) {
            return redirect()->back()->with('erros', $model->errors())->withInput();
        }

        return redirect()->to('/admin/projetos')->with('sucesso', 'Projeto atualizado!');
    }

    public function excluir($id)
    {
        (new ProjetoModel())->delete($id);
        return redirect()->back()->with('sucesso', 'Projeto excluído!');
    }
}