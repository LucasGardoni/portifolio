<?= $this->extend('layout/site') ?>

<?= $this->section('estilos') ?>
<style>
  .hero-projeto {
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    min-height: 280px;
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
  }
  .hero-projeto .overlay {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,.2), rgba(0,0,0,.55));
  }
  .hero-projeto .content {
    position: relative; z-index: 2;
    color: #fff;
    padding: 2.5rem 2rem;
  }
  .badge-soft {
    background-color: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.25);
    color: #fff;
  }
  .chip {
    display: inline-block; padding: .35rem .6rem;
    border-radius: 999px; background: #f1f3f5; color: #495057;
    font-size: .85rem; margin: .25rem .4rem .25rem 0;
  }
  .prose p { margin-bottom: 1rem; }
  .prose img { max-width: 100%; border-radius: .5rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Início</a></li>
    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Portfólio</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= esc($projeto['titulo']) ?></li>
  </ol>
</nav>

<!-- HERO -->
<section class="hero-projeto mb-4 shadow-sm">
  <?php if (!empty($projeto['imagem_capa'])): ?>
    <img
      src="<?= site_url('midia/projetos/'.$projeto['imagem_capa']) ?>"
      alt="<?= esc($projeto['titulo']) ?>"
      class="position-absolute w-100 h-100"
      style="object-fit: cover; object-position: center;"
    >
  <?php endif; ?>
  <div class="overlay"></div>
  <div class="content">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
      <span class="badge badge-soft"><i class="bi bi-folder2-open me-1"></i><?= esc($projeto['categoria_nome'] ?? 'Sem categoria') ?></span>
      <?php if (!empty($projeto['publicado_em'])): ?>
        <span class="badge badge-soft"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y H:i', strtotime($projeto['publicado_em'])) ?></span>
      <?php endif; ?>
      <?php if (!empty($projeto['status'])): ?>
        <span class="badge badge-soft"><i class="bi bi-broadcast-pin me-1"></i><?= esc(ucfirst($projeto['status'])) ?></span>
      <?php endif; ?>
    </div>

    <h1 class="h2 mb-2"><?= esc($projeto['titulo']) ?></h1>

    <div class="d-flex flex-wrap gap-2">
      <a href="<?= site_url('/') ?>" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
      <?php if (!empty($projeto['link_externo'])): ?>
        <a href="<?= esc($projeto['link_externo']) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
          <i class="bi bi-box-arrow-up-right"></i> Ver projeto
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <?php if (!empty($projeto['tecnologias'])): ?>
          <div class="mb-3">
            <?php foreach (explode(',', $projeto['tecnologias']) as $tec): ?>
              <?php $tec = trim($tec); if ($tec === '') continue; ?>
              <span class="chip"><i class="bi bi-cpu me-1"></i><?= esc($tec) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="prose">
          <?= $projeto['descricao'] /* renderiza HTML do CKEditor */ ?>
        </div>
      </div>
    </div>
  </div>

  <!-- LATERAL -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">Informações</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2">
            <i class="bi bi-folder2-open me-2 text-secondary"></i>
            <strong>Categoria:</strong> <?= esc($projeto['categoria_nome'] ?? '—') ?>
          </li>
          <li class="mb-2">
            <i class="bi bi-broadcast-pin me-2 text-secondary"></i>
            <strong>Status:</strong> <?= esc(ucfirst($projeto['status'] ?? '—')) ?>
          </li>
          <li class="mb-2">
            <i class="bi bi-calendar3 me-2 text-secondary"></i>
            <strong>Publicado:</strong> <?= !empty($projeto['publicado_em']) ? date('d/m/Y H:i', strtotime($projeto['publicado_em'])) : '—' ?>
          </li>
          <?php if (!empty($projeto['link_externo'])): ?>
          <li class="mt-2">
            <a class="btn btn-outline-primary btn-sm w-100" target="_blank" rel="noopener" href="<?= esc($projeto['link_externo']) ?>">
              <i class="bi bi-box-arrow-up-right"></i> Acessar projeto
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <?php if (!empty($projeto['imagem_capa'])): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">Capa</h6>
        <img src="<?= site_url('midia/projetos/'.$projeto['imagem_capa']) ?>"
             alt="<?= esc($projeto['titulo']) ?>"
             class="img-fluid rounded">
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
