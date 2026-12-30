<?php
include '../../includes/db.php';
include '../../includes/bll_artist.php';~
include '../../includes/bll_admin.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // aqui garantimos que o ID é um inteiro válido
validarIdArtista($id); 

$resultado      = processarEdicaoArtista($pdo, $id);
$errors         = $resultado['errors'];
$success        = $resultado['success'];
$artista        = $resultado['artista'];
$artistEventIds = $resultado['artistEventIds'];
$concerts       = getAllConcerts($pdo);

validarArtista($artista); 
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Artista – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_artists.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Artistas
      </a>
      <h2 style="margin:0;">Editar Artista</h2>
    </div>

    <?= renderSucesso($success) ?> // render é uma função que retorna o HTML formatado para mensagens de sucesso ou erro
    <?= renderErros($errors) ?> 

    <div class="form-card">
      <form action="edit_artist.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data"> 

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome do artista</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['name']) ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">País</label>
            <input type="text" name="country" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['country'] ?? '') ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Género musical</label>
            <input type="text" name="genre" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['genre'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Eventos associados <span style="color:#555">(opcional)</span></label>
            <select name="event_ids[]" class="form-control form-dark" multiple size="4">
              <?= renderOpcoesConcertos($concerts, $artistEventIds) ?> 
            </select>
            <small style="color:#555;font-size:0.72rem">Ctrl+clique para selecionar vários</small>
          </div>

          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?= renderImagemArtista($artista) ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <div class="col-12">
            <label class="form-label">Biografia</label>
            <textarea name="biography" class="form-control form-dark"
                      rows="5"><?= htmlspecialchars($artista['biography'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_artists.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>