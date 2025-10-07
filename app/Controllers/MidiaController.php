<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;

class MidiaController extends Controller
{
    public function projeto(string $arquivo)
    {
        $arquivo = basename($arquivo);
        $caminho = WRITEPATH . 'uploads/projetos/' . $arquivo;

        if (!is_file($caminho)) {
            throw PageNotFoundException::forPageNotFound('Imagem não encontrada');
        }

        $mime = mime_content_type($caminho) ?: 'application/octet-stream';
        return $this->response->setHeader('Content-Type', $mime)
                              ->setBody(file_get_contents($caminho));
    }
}
