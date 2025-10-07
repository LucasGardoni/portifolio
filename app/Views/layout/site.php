<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($titulo ?? 'Portfólio') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <?= $this->renderSection('estilos') ?>
</head>
<body>

<<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">Meu Portfólio</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuSite">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuSite">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Início</a></li>
      </ul>

      <div class="d-flex gap-2">
        <?php if (session('logado') && session('usuario_status') === 'aprovado'): ?>
          <!-- Usuário logado -->
          <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin') ?>">
            <i class="bi bi-speedometer2"></i> Admin
          </a>
          <a class="btn btn-danger btn-sm" href="<?= site_url('logout') ?>">
            <i class="bi bi-box-arrow-right"></i> Sair
          </a>
        <?php else: ?>
          <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('registrar') ?>">
            <i class="bi bi-person-plus"></i> Registrar
          </a>
          <a class="btn btn-primary btn-sm" href="<?= site_url('login') ?>">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>


<main class="container py-4">
  <?= view('layout/mensagens') ?>
  <?= $this->renderSection('conteudo') ?>
</main>

<footer class="py-4 bg-light border-top mt-5">
  <div class="container text-center text-muted">
    <small>© <?= date('Y') ?> • Portfólio público</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
