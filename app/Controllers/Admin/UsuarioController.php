<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    public function index()
    {
        $usuarios = (new UsuarioModel())->orderBy('id','DESC')->findAll();
        return view('admin/usuarios/index', ['usuarios' => $usuarios]);
    }

    public function aprovar($id)
    {
        $model = new UsuarioModel();
        $u = $model->find($id);
        if (!$u) return redirect()->back()->with('erro','Usuário não encontrado.');

        $model->update($id, ['status' => 'aprovado']);
        return redirect()->back()->with('sucesso','Usuário aprovado.');
    }

    public function bloquear($id)
    {
        $model = new UsuarioModel();
        $u = $model->find($id);
        if (!$u) return redirect()->back()->with('erro','Usuário não encontrado.');

        if ($u['id'] == session('usuario_id')) {
            return redirect()->back()->with('erro','Você não pode bloquear a si mesmo.');
        }

        $model->update($id, ['status' => 'bloqueado']);
        return redirect()->back()->with('sucesso','Usuário bloqueado.');
    }

    public function promover($id)
    {
        $model = new UsuarioModel();
        $u = $model->find($id);
        if (!$u) return redirect()->back()->with('erro','Usuário não encontrado.');

        $model->update($id, ['perfil' => 'admin', 'status' => 'aprovado']);
        return redirect()->back()->with('sucesso','Usuário promovido a admin.');
    }

    public function despromover($id)
    {
        $model = new UsuarioModel();
        $u = $model->find($id);
        if (!$u) return redirect()->back()->with('erro','Usuário não encontrado.');

        $qtdAdmins = $model->where('perfil','admin')->countAllResults();
        if ($u['perfil'] === 'admin' && $qtdAdmins <= 1) {
            return redirect()->back()->with('erro','Não é possível remover o último administrador.');
        }

        if ($u['id'] == session('usuario_id') && $qtdAdmins <= 1) {
            return redirect()->back()->with('erro','Você é o único admin. Crie outro admin antes.');
        }

        $model->update($id, ['perfil' => 'usuario']);
        return redirect()->back()->with('sucesso','Usuário agora é padrão (usuario).');
    }

    public function excluir($id)
    {
        $model = new UsuarioModel();
        $u = $model->find($id);
        if (!$u) return redirect()->back()->with('erro','Usuário não encontrado.');

        if ($u['perfil']==='admin') {
            $qtdAdmins = $model->where('perfil','admin')->countAllResults();
            if ($qtdAdmins <= 1) {
                return redirect()->back()->with('erro','Não é possível excluir o último administrador.');
            }
        }

        $model->delete($id);
        return redirect()->back()->with('sucesso','Usuário excluído.');
    }
}
