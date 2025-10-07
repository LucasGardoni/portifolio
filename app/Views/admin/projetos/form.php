<?= $this->extend('layout/admin') ?>
<?php helper('form'); ?>

<?= $this->section('conteudo') ?>
<?php
  $isEdit = isset($projeto);
  $action = $isEdit
    ? site_url('admin/projetos/atualizar/'.$projeto['id'])
    : site_url('admin/projetos/salvar');
?>
<h2 class="h4 mb-4"><?= $isEdit ? 'Editar' : 'Novo' ?> Projeto</h2>

<form method="post" action="<?= $action ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control"
             value="<?= old('titulo', $projeto['titulo'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
      <label class="form-label">Categoria</label>
      <select name="categoria_id" class="form-select" required>
        <option value="">Selecione...</option>
        <?php foreach ($categorias as $c): ?>
          <option value="<?= $c['id'] ?>"
            <?= set_select('categoria_id', $c['id'], (int)($projeto['categoria_id'] ?? 0) === (int)$c['id']) ?>>
            <?= esc($c['nome']) ?>
          </option>
        <?php endforeach ?>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="rascunho"  <?= set_select('status','rascunho', ($projeto['status'] ?? '')==='rascunho') ?>>Rascunho</option>
        <option value="publicado" <?= set_select('status','publicado',($projeto['status'] ?? '')==='publicado') ?>>Publicado</option>
      </select>
    </div>

    <div class="col-12">
      <label class="form-label">Tecnologias (separadas por vírgula)</label>
      <input type="text" name="tecnologias" class="form-control"
             value="<?= old('tecnologias', $projeto['tecnologias'] ?? '') ?>">
    </div>

    <div class="col-12">
      <label class="form-label">Link Externo (GitHub / Demo)</label>
      <input type="url" name="link_externo" class="form-control"
             value="<?= old('link_externo', $projeto['link_externo'] ?? '') ?>">
    </div>

    <div class="col-12">
      <label class="form-label">Descrição</label>
      <!-- add o id para o CKEditor -->
      <textarea id="descricao" name="descricao" class="form-control" rows="6"><?= old('descricao', $projeto['descricao'] ?? '') ?></textarea>
    </div>

    <div class="col-md-6">
      <label class="form-label">Imagem de capa</label>
      <input type="file" name="imagem_capa" class="form-control" accept="image/*">
      <?php if (!empty($projeto['imagem_capa'])): ?>
        <div class="mt-2">
          <!-- usar a rota pública que serve arquivos do writable -->
          <img src="<?= site_url('midia/projetos/'.$projeto['imagem_capa']) ?>"
               class="img-thumbnail" style="max-height:140px" alt="Capa">
        </div>
      <?php endif ?>
    </div>

    <div class="col-md-3">
      <label class="form-label">Publicado em</label>
      <input type="datetime-local" name="publicado_em" class="form-control"
             value="<?=
               old('publicado_em',
                   !empty($projeto['publicado_em'])
                   ? date('Y-m-d\TH:i', strtotime($projeto['publicado_em']))
                   : ''
               )
             ?>">
    </div>

    <div class="col-12 text-end">
      <button class="btn btn-primary">Salvar</button>
      <a href="<?= site_url('admin/projetos') ?>" class="btn btn-secondary">Cancelar</a>
    </div>
  </div>
</form>
<?= $this->endSection() ?> <!-- fecha 'conteudo' -->

<?= $this->section('scripts') ?>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
  ClassicEditor
    .create(document.querySelector('#descricao'), {
      language: 'pt-br',
      toolbar: [
        'heading','|','bold','italic','underline','link','bulletedList','numberedList',
        'blockQuote','insertTable','undo','redo'
      ]
    })
    .catch(console.error);
</script>
<?= $this->endSection() ?>
