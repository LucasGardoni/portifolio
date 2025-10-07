<?= $this->extend('layout/admin') ?>

<?= $this->section('conteudo') ?>
<h2 class="h4 mb-4"><?= isset($categoria) ? 'Editar' : 'Nova' ?> Categoria</h2>

<form method="post" action="<?= isset($categoria) 
    ? site_url('admin/categorias/atualizar/'.$categoria['id']) 
    : site_url('admin/categorias/salvar') ?>">

  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="nome" class="form-control" 
           value="<?= old('nome', $categoria['nome'] ?? '') ?>" required>
  </div>

  <div class="text-end">
    <button class="btn btn-primary">Salvar</button>
    <a href="<?= site_url('admin/categorias') ?>" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
<?= $this->endSection() ?>
