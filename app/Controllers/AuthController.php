<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function autenticar()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $user = (new UsuarioModel())->where('email', $email)->first();

        if (! $user || ! password_verify($senha, $user['senha'])) {
            return redirect()->back()->with('erro', 'Credenciais inválidas.');
        }

        if ($user['status'] !== 'aprovado') {
            return redirect()->back()->with('erro', 'Seu cadastro ainda não foi aprovado.');
        }

        // atualiza último login
        (new UsuarioModel())->update($user['id'], ['ultimo_login' => date('Y-m-d H:i:s')]);

        session()->set([
            'logado'          => true,
            'usuario_id'      => $user['id'],
            'usuario_nome'    => $user['nome'],
            'usuario_email'   => $user['email'],
            'usuario_perfil'  => $user['perfil'],
            'usuario_status'  => $user['status'],
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function registrar()
    {
        return view('auth/registrar');
    }

    public function salvarRegistro()
    {
        $dados = $this->request->getPost();

        $rules = [
            'nome'  => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[usuarios.email]',
            'senha' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('erro', implode(' ', $this->validator->getErrors()))->withInput();
        }

        $model = new UsuarioModel();

        // se for o PRIMEIRO usuário: vira admin aprovado automaticamente
        $jaTemUsuarios = $model->countAllResults() > 0;

        $perfil = $jaTemUsuarios ? 'usuario' : 'admin';
        $status = $jaTemUsuarios ? 'pendente' : 'aprovado';

        $ok = $model->insert([
            'nome'   => $dados['nome'],
            'email'  => $dados['email'],
            'senha'  => password_hash($dados['senha'], PASSWORD_DEFAULT),
            'perfil' => $perfil,
            'status' => $status,
        ]);

        if (! $ok) {
            return redirect()->back()->with('erro', 'Não foi possível concluir o cadastro.')->withInput();
        }

        if ($jaTemUsuarios) {
            return redirect()->to('/login')->with('sucesso', 'Cadastro realizado! Aguarde aprovação do administrador.');
        }

        return redirect()->to('/login')->with('sucesso', 'Administrador criado! Faça login.');
    }
}
