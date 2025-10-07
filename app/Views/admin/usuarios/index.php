<?= $this->extend('layout/admin') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4">Usuários</h2>
  <a href="<?= site_url('registrar') ?>" class="btn btn-outline-primary" target="_blank">
    <i class="bi bi-person-plus"></i> Novo cadastro (público)
  </a>
</div>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>E-mail</th>
      <th>Perfil</th>
      <th>Status</th>
      <th>Último login</th>
      <th style="width:260px">Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= esc($u['nome']) ?></td>
        <td><?= esc($u['email']) ?></td>
        <td>
          <span class="badge bg-<?= $u['perfil']==='admin'?'dark':'secondary' ?>">
            <?= esc($u['perfil']) ?>
          </span>
        </td>
        <td>
          <?php
            $map = ['aprovado'=>'success','pendente'=>'warning','bloqueado'=>'danger'];
            $cls = $map[$u['status']] ?? 'secondary';
          ?>
          <span class="badge bg-<?= $cls ?>"><?= esc($u['status']) ?></span>
        </td>
        <td><?= $u['ultimo_login'] ? date('d/m/Y H:i', strtotime($u['ultimo_login'])) : '-' ?></td>
        <td class="d-flex flex-wrap gap-2">
          <?php if ($u['status']!=='aprovado'): ?>
            <a class="btn btn-sm btn-success" href="<?= site_url('admin/usuarios/aprovar/'.$u['id']) ?>">
              <i class="bi bi-check2-circle"></i> Aprovar
            </a>
          <?php endif; ?>

          <?php if ($u['status']!=='bloqueado'): ?>
            <a class="btn btn-sm btn-outline-danger" href="<?= site_url('admin/usuarios/bloquear/'.$u['id']) ?>">
              <i class="bi bi-slash-circle"></i> Bloquear
            </a>
          <?php endif; ?>

          <?php if ($u['perfil']!=='admin'): ?>
            <a class="btn btn-sm btn-dark" href="<?= site_url('admin/usuarios/promover/'.$u['id']) ?>">
              <i class="bi bi-shield-lock"></i> Tornar admin
            </a>
          <?php else: ?>
            <?php if ($u['id'] != session('usuario_id')): ?>
              <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/usuarios/despromover/'.$u['id']) ?>">
                <i class="bi bi-person-gear"></i> Remover admin
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <?php if ($u['id'] != session('usuario_id')): ?>
            <a class="btn btn-sm btn-outline-danger"
               href="<?= site_url('admin/usuarios/excluir/'.$u['id']) ?>"
               onclick="return confirm('Excluir este usuário?')">
              <i class="bi bi-trash"></i>
            </a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= $this->endSection() ?>