<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($titulo ?? 'Painel Administrativo') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Estilos adicionais -->
  <?= $this->renderSection('estilos') ?>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="<?= site_url('admin') ?>">Painel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div id="menu" class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/categorias') ?>">Categorias</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/projetos') ?>">Projetos</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/usuarios') ?>">Usuarios</a></li>
        </ul>
        <span class="navbar-text text-white me-3"><?= esc(session('usuario_nome')) ?></span>
        <a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm">Sair</a>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <?= view('layout/mensagens') ?>
    <?= $this->renderSection('conteudo') ?>
  </main>

  <footer class="bg-dark text-white text-center py-2 mt-4">
    <small>© <?= date('Y') ?> - Sistema de Portfólio</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
