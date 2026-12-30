<?php
include '../../includes/db.php';
include '../../includes/bll_tents.php';
include '../../includes/bll_admin.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
validarIdTent($id);

$resultado     = processarEdicaoTent($pdo, $id);
$errors        = $resultado['errors'];
$success       = $resultado['success'];
$tent          = $resultado['tent'];
$openingValue  = $resultado['openingValue'];
$closingValue  = $resultado['closingValue'];
$faculties     = getAllFaculties($pdo);

validarTent($tent);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Barraca – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_tents.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Barracas
      </a>
      <h2 style="margin:0;">Editar Barraca</h2>
    </div>

    <?= renderSucessoTent($success) ?>
    <?= renderErrosTent($errors) ?>

    <div class="form-card">
      <form action="edit_tent.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome da barraca</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($tent['name']) ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Faculdade associada</label>
            <select name="faculty_id" class="form-control form-dark" required>
              <?= renderOpcoesFaculdades($faculties, $tent['faculty_id']) ?>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label">Localização no recinto</label>
            <input type="text" name="location" class="form-control form-dark"
                   value="<?= htmlspecialchars($tent['location']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Hora de abertura</label>
            <input type="time" name="opening_time" class="form-control form-dark"
                   value="<?= $openingValue ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Hora de encerramento</label>
            <input type="time" name="closing_time" class="form-control form-dark"
                   value="<?= $closingValue ?>" required>
          </div>

          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?= renderImagemTent($tent) ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark"
                      rows="4"><?= htmlspecialchars($tent['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_tents.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>