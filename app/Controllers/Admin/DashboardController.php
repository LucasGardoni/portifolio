<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjetoModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $projetos = new ProjetoModel();

    
        $ano = (int) ($this->request->getGet('ano') ?: date('Y'));

        // Cards
        $dados['totalProjetos']        = $projetos->totalProjetos();
        $dados['totalPublicados']      = $projetos->totalProjetos('publicado');
        $dados['totalRascunhos']       = $projetos->totalProjetos('rascunho');
        $dados['totalCategorias']      = $projetos->totalCategorias();

        // pizza
        $rowsCat = $projetos->contarPorCategoria('publicado');
        $dados['catLabels'] = array_map(fn($r) => $r['categoria'] ?? 'Sem categoria', $rowsCat);
        $dados['catData']   = array_map(fn($r) => (int)$r['total'], $rowsCat);

        $dados['anoSelecionado'] = $ano;
        $dados['mesLabels'] = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
        $dados['mesData']   = $projetos->contarPublicadosPorMes($ano);

        // últimos
        $dados['ultimos'] = $projetos->ultimos(8);

        return view('admin/dashboard/index', $dados);
    }
}
