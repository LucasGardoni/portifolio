<?= $this->extend('layout/site') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h3 m-0">Portfólio</h1>

  <form method="get" class="d-flex" role="search">
    <select name="categoria_id" class="form-select me-2" onchange="this.form.submit()">
      <option value="">Todas as categorias</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= $c['id'] ?>" <?= (int)($categoriaIdSelecionada ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
          <?= esc($c['nome']) ?>
        </option>
      <?php endforeach ?>
    </select>
    <?php if ($categoriaIdSelecionada): ?>
      <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary">Limpar</a>
    <?php endif ?>
  </form>
</div>

<?php if (empty($projetos)): ?>
  <div class="alert alert-info">Nenhum projeto encontrado.</div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($projetos as $p): ?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <?php if (!empty($p['imagem_capa'])): ?>
          <img class="card-img-top"
              src="<?= site_url('midia/projetos/'.$p['imagem_capa']) ?>"
              alt="<?= esc($p['titulo']) ?>">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= esc($p['titulo']) ?></h5>
          <?php if (!empty($p['tecnologias'])): ?>
            <p class="card-text text-muted small mb-2"><?= esc($p['tecnologias']) ?></p>
          <?php endif; ?>
          <a class="btn btn-sm btn-primary" href="<?= site_url('projeto/'.$p['slug']) ?>">
            Ver detalhes
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="mt-4">
  <?= $paginacao->links() ?>
</div>
<?= $this->endSection() ?>
