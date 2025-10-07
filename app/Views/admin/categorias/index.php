<?= $this->extend('layout/admin') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4">Categorias</h2>
  <a href="<?= site_url('admin/categorias/nova') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Nova
  </a>
</div>

<table class="table table-striped table-hover align-middle">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Slug</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($categorias as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= esc($c['nome']) ?></td>
        <td><?= esc($c['slug']) ?></td>
        <td>
          <a href="<?= site_url('admin/categorias/editar/'.$c['id']) ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil-square"></i>
          </a>
          <a href="<?= site_url('admin/categorias/excluir/'.$c['id']) ?>" class="btn btn-sm btn-danger" 
             onclick="return confirm('Deseja excluir esta categoria?')">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php endforeach ?>
  </tbody>
</table>
<?= $this->endSection() ?>
