<?= $this->extend('layout/admin') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4">Projetos</h2>
  <a href="<?= site_url('admin/projetos/novo') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Novo
  </a>
</div>

<table class="table table-striped table-hover align-middle">
  <thead>
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Categoria</th>
      <th>Status</th>
      <th>Publicado em</th>
      <th style="width:140px">Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($projetos as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= esc($p['titulo']) ?></td>
        <td><?= esc($p['categoria_nome'] ?? '-') ?></td>
        <td>
          <span class="badge bg-<?= $p['status']==='publicado'?'success':'secondary' ?>">
            <?= esc($p['status']) ?>
          </span>
        </td>
        <td><?= esc($p['publicado_em'] ?? '-') ?></td>
        <td>
          <a href="<?= site_url('admin/projetos/editar/'.$p['id']) ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil-square"></i>
          </a>
          <a href="<?= site_url('admin/projetos/excluir/'.$p['id']) ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Excluir este projeto?')">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php endforeach ?>
  </tbody>
</table>
<?= $this->endSection() ?>
