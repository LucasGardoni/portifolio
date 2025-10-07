<?= $this->extend('layout/site') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh">
  <div class="card shadow-lg border-0" style="max-width:420px; width:100%">
    <div class="card-header bg-dark text-white text-center py-3">
      <h5 class="mb-0"><i class="bi bi-person-lock me-2"></i>Área Administrativa</h5>
    </div>

    <div class="card-body p-4">
      <?php if(session()->getFlashdata('erro')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= session('erro') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if(session()->getFlashdata('sucesso')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= session('sucesso') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Senha</label>
          <input type="password" name="senha" class="form-control" placeholder="********" required>
        </div>

        <button class="btn btn-primary w-100 mb-3">
          <i class="bi bi-box-arrow-in-right"></i> Entrar
        </button>
      </form>

      <div class="text-center mt-2">
        <small class="text-muted">
          Não tem conta?
          <a href="<?= site_url('registrar') ?>" class="text-decoration-none fw-semibold">Cadastre-se</a>
        </small>
      </div>
    </div>

    <div class="card-footer text-center text-muted small">
      © <?= date('Y') ?> - Sistema de Portfólio
    </div>
  </div>
</div>
<?= $this->endSection() ?>
