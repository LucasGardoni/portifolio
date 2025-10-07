<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class CategoriaController extends BaseController
{
    public function index()
    {
        $dados['categorias'] = (new CategoriaModel())->orderBy('id', 'DESC')->findAll();
        return view('admin/categorias/index', $dados);
    }

    public function nova()
    {
        return view('admin/categorias/form');
    }

    public function salvar()
    {
        $model = new CategoriaModel();
        $dados = $this->request->getPost();

        if (!$model->insert($dados)) {
            return redirect()->back()->with('erros', $model->errors())->withInput();
        }

        return redirect()->to('/admin/categorias')->with('sucesso', 'Categoria criada com sucesso!');
    }

    public function editar($id)
    {
        $categoria = (new CategoriaModel())->find($id);
        return view('admin/categorias/form', ['categoria' => $categoria]);
    }

    public function atualizar($id)
    {
        $model = new CategoriaModel();
        $dados = $this->request->getPost();

        if (!$model->update($id, $dados)) {
            return redirect()->back()->with('erros', $model->errors())->withInput();
        }

        return redirect()->to('/admin/categorias')->with('sucesso', 'Categoria atualizada!');
    }

    public function excluir($id)
    {
        (new CategoriaModel())->delete($id);
        return redirect()->back()->with('sucesso', 'Categoria excluída!');
    }
}
