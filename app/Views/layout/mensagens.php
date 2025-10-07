<?php if(session()->getFlashdata('sucesso')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= session('sucesso') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if(session()->getFlashdata('erro')): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <?= session('erro') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
