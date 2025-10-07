<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
   public function before(RequestInterface $request, $arguments = null)
    {
        $sess = session();

        if (! $sess->get('logado')) {
            return redirect()->to('/login')->with('erro', 'Faça login para continuar.');
        }

        if (($sess->get('usuario_status') ?? '') !== 'aprovado') {
            $sess->destroy();
            return redirect()->to('/login')->with('erro', 'Seu cadastro ainda não foi aprovado.');
        }
    }

   
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    
    }
}
