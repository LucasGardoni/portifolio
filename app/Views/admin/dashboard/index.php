<?= $this->extend('layout/admin') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Dashboard</h1>
  <form method="get" class="d-flex align-items-center gap-2">
    <label class="form-label m-0">Ano</label>
    <select name="ano" class="form-select form-select-sm" onchange="this.form.submit()">
      <?php
        $anoAtual = (int)date('Y');
        for ($a = $anoAtual; $a >= $anoAtual-4; $a--):
      ?>
        <option value="<?= $a ?>" <?= $a===$anoSelecionado ? 'selected' : '' ?>><?= $a ?></option>
      <?php endfor; ?>
    </select>
  </form>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Projetos</div>
        <div class="display-6 fw-bold"><?= $totalProjetos ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Publicados</div>
        <div class="display-6 fw-bold text-success"><?= $totalPublicados ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Rascunhos</div>
        <div class="display-6 fw-bold text-secondary"><?= $totalRascunhos ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Categorias</div>
        <div class="display-6 fw-bold"><?= $totalCategorias ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white">
        <strong>Projetos por Categoria (publicados)</strong>
      </div>
      <div class="card-body">
        <canvas id="grafCat" height="220"></canvas>
        <?php if (empty($catLabels)): ?>
          <div class="text-muted small mt-2">Sem dados.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white">
        <strong>Projetos Publicados por Mês (<?= esc($anoSelecionado) ?>)</strong>
      </div>
      <div class="card-body">
        <canvas id="grafMes" height="220"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm border-0 mt-3">
  <div class="card-header bg-white"><strong>Últimos projetos</strong></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Título</th>
          <th>Categoria</th>
          <th>Status</th>
          <th>Publicado em</th>
          <th style="width: 120px;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ultimos as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= esc($u['titulo']) ?></td>
            <td><?= esc($u['categoria_nome'] ?? '—') ?></td>
            <td>
              <span class="badge bg-<?= $u['status']==='publicado'?'success':'secondary' ?>">
                <?= esc($u['status']) ?>
              </span>
            </td>
            <td><?= $u['publicado_em'] ? date('d/m/Y H:i', strtotime($u['publicado_em'])) : '—' ?></td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/projetos/editar/'.$u['id']) ?>">
                Editar
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($ultimos)): ?>
          <tr><td colspan="6" class="text-center text-muted">Sem registros.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Dados vindos do controller
  const catLabels = <?= json_encode($catLabels ?? []) ?>;
  const catData   = <?= json_encode($catData ?? []) ?>;
  const mesLabels = <?= json_encode($mesLabels ?? []) ?>;
  const mesData   = <?= json_encode($mesData ?? []) ?>;

  // Pizza: por categoria
  const ctxCat = document.getElementById('grafCat').getContext('2d');
  new Chart(ctxCat, {
    type: 'pie',
    data: {
      labels: catLabels,
      datasets: [{
        data: catData
      }]
    },
    options: {
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // Colunas: por mês
  const ctxMes = document.getElementById('grafMes').getContext('2d');
  new Chart(ctxMes, {
    type: 'bar',
    data: {
      labels: mesLabels,
      datasets: [{
        label: 'Publicados',
        data: mesData
      }]
    },
    options: {
      scales: { y: { beginAtZero: true, precision: 0 } },
      plugins: { legend: { display: false } }
    }
  });
</script>
<?= $this->endSection() ?>
