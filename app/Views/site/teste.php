<?php

echo $this->extend('templates/layout');
echo $this->section('main');

$report->log($url);

$report->title($title, $url);

$report->listParams([
    'Empresa' => $empresa,
    'Emissão' => dtosDtoc($params['dataInicial']) . " à " . dtosDtoc($params['dataFinal'])
]);

$report->exportBar();

/**
 * 1) PRÉ-CÁLCULO dos totais (antes do THEAD para evitar "variáveis não existem")
 */
$subtotal = [
    "subtotalValor" => 0,
    "subtotalSaldo" => 0
];

$total = [
    "totalValor" => 0,
    "totalSaldo" => 0
];

foreach ($data as $value) {
    // Totais "brutos" conforme usado nas linhas (ajuste se quiser considerar acresc/decréscimo no TOTAL)
    $total["totalValor"] += (float) $value->E2_VALOR;
    $total["totalSaldo"] += (float) $value->E2_SALDO;
}

/**
 * 2) THEAD – Linha 1: barra de totais no topo (IDs onde o JS vai escrever)
 */
$report->thead([
    ['', "colspan='10'"],
    ['TOTAL:', "style='max-width:70px;'"],
    ["<span id='topValor'>".formataValor($total['totalValor'])."</span>", "class='text-end' style='width:50px;'"],
    ["<span id='topSaldo'>".formataValor($total['totalSaldo'])."</span>", "class='text-end' style='width:50px;'"],
    ['Usuário Inclusão', "style='width:10px; hyphens:auto;'"],
    ['Código de Barras', "style='max-width:400px; hyphens:auto;'"],
    ['', "style='max-width:10px;'"],
]);

/**
 * 3) THEAD – Linha 2: títulos (marcar colunas somáveis com data-sum)
 */
$report->thead([
    ['Forma Pagamento', "style='width: 70px; hyphens: auto;'"],
    ['Fornecedor', "style='width: 70px; hyphens: auto;'"],
    ['CNPJ<wbr>/CPF', "style='width: 10px;'"],
    ['Bco', "style='max-width: 50px;'"],
    ['AG', "style='max-width: 70px;'"],
    ['N° Con&shy;ta', "style='width: 10px; hyphens: manual;'"],
    ['Cha&shy;ve Pix', "style='width: 10px; hyphens: manual;'"],
    ['Pref.', "style='max-width: 50px;'"],
    ['N° Título', "style='width: 80px; hyphens: auto;''"],
    ['Emissão', "style='max-width: 70px;'"],
    ['venc.', "style='max-width: 70px;'"],
    // somatório
    ['Valor', "data-sum='valor' class='text-end' style='width: 50px;'"],
    ['Saldo', "data-sum='saldo' class='text-end' style='width: 50px;'"],
    ['Usuário Inclusão', "style='width: 10px; hyphens: auto;'"],
    ['Código de Barras', "style='max-width: 400px; hyphens: auto;'"],
    ['', "style='max-width: 10px;'"],
]);

/**
 * 4) THEAD – Linha 3: filtros
 */
$report->thead([
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 70px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 70px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 10px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 50px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 70px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 10px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 10px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 50px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 80px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 70px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 70px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 50px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 50px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; width: 10px;'"],
    ["<input type='text' class='form-control' style='font-size: 0.9em;'>", "class='input-filter' style='padding: 0.5rem !Important; max-width: 400px;'"],
    ''
]);

$vencimentoAnterior = 0;
$formaPagamento = "";

foreach ($data as $key => $value) {
    $flag = $value->E2_VENCREA == @$data[$key + 1]->E2_VENCREA;
    $flagFormaPagamento = $value->X5_DESCRI == @$data[$key + 1]->X5_DESCRI;

    if (trim($value->CHAVENFE) !== '') {
        $NFE = [
            "<a target='_blank' href='" . base_url("anexo/danfe/$value->CHAVENFE") . "/NFECOL'>$value->E2_NUM</a><br>",
            "style='word-break: break-word;'"
        ];
    } else {
        $NFE = [
            $value->E2_NUM,
            "style='word-break: break-word;'"
        ];
    }

    if ($value->E2_ACRESC > 0) { // verifica se existe acréscimo
        $saldo = 
            '<span class="me-1 text-success" style="font-size: 2em; line-height: 0.5em;"
                data-bs-toggle="tooltip" data-bs-title="Acréscimo de R$ ' . 
                formataValor($value->E2_ACRESC) . '">' .
                '+' .
            '</span>' .
            '<span class="align-top">' . 
                formataValor($value->E2_SALDO + $value->E2_ACRESC) .
            '</span>';
    } else if ($value->E2_DECRESC > 0) { // verifica se existe decréscimo
        $saldo = 
            '<span class="me-1 text-danger" style="font-size: 2.5em; line-height: 0.5em;"
                data-bs-toggle="tooltip" data-bs-title="Decréscimo de R$ ' . 
                formataValor($value->E2_DECRESC) . '">' .
                '-' .
            '</span>' .
            '<span class="align-top">' . 
                formataValor($value->E2_SALDO - $value->E2_DECRESC) .
            '</span>';
    } else {
        $saldo = formataValor($value->E2_SALDO);
    }

    if ($value->E2_STATLIB == "01") {
        $classValor = "class='text-end text-danger'";
    } else {
        $classValor = "class='text-end'";
    }

    $titleBtnCodBarras = trim($value->E2_LINDIG) == '' ? 'Incluir código de barras' : 'Alterar código de barras';

    $btnCodBarras = "<button type='button' class='btn btn-sm btn-light' title='$titleBtnCodBarras'
        onclick='exibirModalCodBarras(String($value->R_E_C_N_O_), $value->E2_VALOR)'>
        <i class='fa-solid fa-barcode'></i>
    </button>";

    $titleBtnFPagamento = trim($value->X5_DESCRI) == '' ? 'Incluir forma de pagamento' : 'Alterar forma de pagamento';

    $btnFormaPagamento = 
        "<button type='button' class='btn btn-sm btn-light  text-end' title='$titleBtnFPagamento'
            onclick='exibirModalFormaPagamento(String($value->R_E_C_N_O_), " . '"' .  
            $value->E2_FORNECE . '"' . ", " . '"' . $value->E2_LOJA . '"' . ")'>
            <i class='fa-solid fa-money-check-dollar'></i>
        </button>";

    $opcoes = "<div class='col'>$btnCodBarras $btnFormaPagamento</div>";

    $report->tbody([
        !empty($value->X5_DESCRI) ? [$value->X5_DESCRI, "style='hyphens: auto;' class='fw-bold'"] : [
            "Forma de pagamento não definida", 
            "style='hyphens: auto;' class='fw-bold text-danger'"
        ],
        [$value->E2_FORNECE . " " . $value->E2_LOJA . " - " . $value->A2_NOME, "style='hyphens: auto;'"],
        [$value->A2_TITCGC, "style='word-break: break-word;'"],
        [$value->A2_BANCO, "style='word-break: break-word;'"],
        [$value->A2_AGENCIA . (trim($value->A2_DVAGE) == "" ? "" : "-" . trim($value->A2_DVAGE)), "style='word-break: break-word;'"],
        [$value->A2_NUMCON . (trim($value->A2_DVCTA) == "" ? "" : "-" . trim($value->A2_DVCTA)), "style='word-break: break-word;'"],
        [$value->CHAVEPIX, "style='word-break: break-word;'"],
        [$value->E2_PREFIXO, "class='text-center word-break: break-word;'"],
        $NFE,
        [dtosDtoc($value->E2_EMISSAO), "style='hyphens: auto;'"],
        [dtosDtoc($value->E2_VENCREA), "style='hyphens: auto;'"],
        [formataValor($value->E2_VALOR), $classValor],
        [$saldo, $classValor],
        str_replace('.', '.<wbr>', $value->E2_USUINC),
        [trim($value->E2_LINDIG), "style='max-width: 370px'"],
        $opcoes
    ]);

    $vencimentoAnterior = $value->E2_VENCREA;
    $formaPagamento = $value->X5_DESCRI;
}

/**
 * 5) Rodapé com fallback de servidor + destinos para o JS
 */
$report->tfoot([
    '',
    '',
    '',
    '',
    '',
    '',
    '',
    '',
    '', 
    '', 
    ['Total', "class='text-end'"],
    ["<span id='bottomValor'>".formataValor($total['totalValor'])."</span>", "class='text-end'"],
    ["<span id='bottomSaldo'>".formataValor($total['totalSaldo'])."</span>", "class='text-end'"],
    '',
    '',
    ''
]);


$url = 'relatorios/titulosformapagamento';
$action = 'update';
$hidden = [ 
    '_method' => httpMethod($action),
    'R_E_C_N_O_' => '',
    'empresa' => $codEmpresa,
    'url' => $_SERVER['REQUEST_URI']
];

?>

<div class="modal fade" id="modalCodBarras" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Insira o código de barras</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?= formOpen("$url/$action", $hidden, ['id' => 'formCodBarras', 'autocomplete' => 'off']) ?>

                    <div class='col-12 pb-2'>
                        <label for='E2_LINDIG' class='form-label'>Código de barras</label>
                        <input class='form-control' type="text" name="E2_LINDIG" id="E2_LINDIG" maxlength="48" oninput="validarBoleto()" required>
                        <p class="text-danger text-center py-2" id="msgErroCodBarras"></p>
                        
                        <div class="d-none text-danger" id="containerAcrescimo">
                            <p class="my-0" id="msgAcrescimoCodBarras"></p>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="E2_ACRESC" id="desabilitaE2_ACRESC" value disabled>
                                <label class="form-check-label" for="desabilitaE2_ACRESC">
                                    Não
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="E2_ACRESC" id="habilitaE2_ACRESC" disabled>
                                <label class="form-check-label" for="desabilitaE2_ACRESC">
                                    Sim
                                </label>
                            </div>
                        </div>
                        <div class="d-none text-danger" id="containerDescrescimo">
                            <p class="my-0" id="msgDecrescimoCodBarras"></p>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="E2_DECRESC" id="desabilitaE2_DECRESC" value disabled>
                                <label class="form-check-label" for="desabilitaE2_DECRESC">
                                    Não
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="E2_DECRESC" id="habilitaE2_DECRESC" disabled>
                                <label class="form-check-label" for="habilitaE2_DECRESC">
                                    Sim
                                </label>
                            </div>
                        </div>
                    </div>

                <?= formClose() ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <?= form_submit('', 'Gravar', 'class="btn btn-primary" form="formCodBarras" id="btnSubmitLinDigitavel" disabled')?>
            </div>
        </div>
    </div>
</div>

<?php

$hidden['E2_FORNECE'] = '';
$hidden['E2_LOJA'] = '';

?>

<div class="modal fade" id="modalFormaPagamento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Insira a forma de pagamento</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?= formOpen("$url/$action", $hidden, ['id' => 'formFormaPagamento', 'onsubmit' => 'return validarFPagamento()']) ?>

                    <div class='col-12'>
                        <label for='E2_FORMPAG' class='form-label'>Forma de pagamento</label>
                        <select id='E2_FORMPAG' name='E2_FORMPAG' required class='form-select'>
                            <option class="primeira-f-pagamento"></option>
                            <?php foreach ($formasPagamento as $forma) : ?>
                                <option value='<?= $forma['X5_CHAVE']?>'>
                                    <?= $forma['X5_CHAVE'] . ' - ' . $forma['X5_DESCRI'] ?>
                                </option>
                            <?php endforeach ?>
                        </select>

                        <p id="erroFPagamento" class="text-danger"></p>

                        <input class="form-check-input" type="checkbox" name="updateFPagamentoPadrao" id="updateFPagamentoPadrao">
                        <label class="form-check-label" for="updateFPagamentoPadrao">
                            Atualizar forma de pagamento padrão do fornecedor?
                        </label>
                    </div>

                <?= formClose() ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <?= form_submit('', 'Gravar', "class='btn btn-primary' form='formFormaPagamento'")?>
            </div>
        </div>
    </div>
</div>

<?php

$report->create('table-sm small');

echo $this->endSection('main');

echo $this->section('scripts');

/**
 * Configuração DataTables (gerada pelo helper $report->dataTables)
 */
$report->dataTables([
    'searching' => true,
    'ordering' =>  true,
    'paging' => false,
    'order' => [],
]);

?>

<!-- Helper global dos somatórios -->
<script src="<?= base_url('assets/scripts/datatables-helper.js') ?><?= urlVersionJS() ?>"></script>

<!-- Seus scripts -->
<script src='<?= base_url('assets/scripts/filtroPorColunaDatatables.js' . urlVersionJS()) ?>'></script>
<script src='<?= base_url('assets/scripts/titulosFormaPagamento.js' . urlVersionJS()) ?>'></script>

<script>
  // Parser p/ BRL
  function parseBRLFromCell(cell) {
    var text = (cell && (cell.textContent || cell.innerText) || '').trim();
    text = text.replace(/[^\d.,-]/g, '').replace(/\./g, '').replace(/,/g, '.');
    if (!text || text === '-') return 0;
    var n = parseFloat(text);
    return isNaN(n) ? 0 : n;
  }

  function sumColumnByIndex(dt, colIdx) {
    var sum = 0;
    dt.column(colIdx, { search: 'applied' }).nodes().each(function(td) {
      sum += parseBRLFromCell(td);
    });
    return sum;
  }


  $(function () {
    var t = $('#tabela-relatorio').DataTable();

    var COL_VALOR = 11;
    var COL_SALDO = 12;

    function recalcAndWrite() {
      var totalValor = sumColumnByIndex(t, COL_VALOR);
      var totalSaldo = sumColumnByIndex(t, COL_SALDO);

      var brlValor = totalValor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
      var brlSaldo = totalSaldo.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

      var topValor = document.getElementById('topValor');
      if (topValor) topValor.textContent = brlValor;

      var topSaldo = document.getElementById('topSaldo');
      if (topSaldo) topSaldo.textContent = brlSaldo;

      var celulaRodapeValor = t.column(COL_VALOR).footer();
      if (celulaRodapeValor) celulaRodapeValor.innerHTML = brlValor;

      var celulaRodapeSaldo = t.column(COL_SALDO).footer();
      if (celulaRodapeSaldo) celulaRodapeSaldo.innerHTML = brlSaldo;
    }

    // Atualiza sempre que a tabela redesenha/filtra/ordena etc.
    t.on('init.dt draw.dt search.dt order.dt page.dt column-visibility.dt', recalcAndWrite);

    // Primeira atualização
    recalcAndWrite();
  });
</script>


<?php

echo $this->endSection();