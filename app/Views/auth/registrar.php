<?= $this->extend('layout/site') ?>

<?= $this->section('conteudo') ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Criar conta</h5>
      </div>
      <div class="card-body">

        <?php if(session()->getFlashdata('erro')): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <?= session('erro') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('registrar') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" value="<?= old('nome') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Cadastrar</button>
        </form>

        <p class="text-muted small mt-3 mb-0">
        <br>
          Cadastros dependem de liberação do administrador.
        </p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>