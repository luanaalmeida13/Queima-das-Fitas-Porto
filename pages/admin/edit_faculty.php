<?php
include '../../includes/db.php';
include '../../includes/bll_faculties.php';
include '../../includes/bll_admin.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
validarIdFaculdade($id);

$resultado = processarEdicaoFaculdade($pdo, $id);
$errors    = $resultado['errors'];
$success   = $resultado['success'];
$faculty   = $resultado['faculty'];

validarFaculdade($faculty);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Faculdade – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_faculties.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Faculdades
      </a>
      <h2 style="margin:0;">Editar Faculdade</h2>
    </div>

    <?= renderSucessoFaculdade($success) ?>
    <?= renderErrosFaculdade($errors) ?>

    <div class="form-card">
      <form action="edit_faculty.php?id=<?= $id ?>" method="POST">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome da faculdade</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($faculty['name']) ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Sigla</label>
            <input type="text" name="acronym" class="form-control form-dark"
                   value="<?= htmlspecialchars($faculty['acronym']) ?>"
                   maxlength="10" style="text-transform:uppercase" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Cor representativa</label>
            <div class="d-flex align-items-center gap-3">
              <input type="color" name="color" id="colorPicker"
                     class="form-control form-dark"
                     value="<?= htmlspecialchars($faculty['color'] ?: '#6a0dad') ?>"
                     style="height:38px;padding:2px 4px;cursor:pointer;width:60px;">
              <input type="text" id="colorHex" class="form-control form-dark"
                     value="<?= htmlspecialchars($faculty['color'] ?: '#6a0dad') ?>"
                     maxlength="7" placeholder="#000000">
            </div>
            <small style="color:#555;font-size:0.72rem">Usada no avatar da barraca e filtros</small>
          </div>

          <div class="col-md-6 d-flex align-items-end">
            <div>
              <label class="form-label">Pré-visualização</label>
              <div class="d-flex align-items-center gap-3">
                <div id="avatarPreview" class="tbl-avatar"
                     style="background:<?= htmlspecialchars($faculty['color'] ?: '#6a0dad') ?>;
                            color:#fff;font-size:<?= strlen($faculty['acronym']) > 4 ? '0.55rem' : '0.6rem' ?>">
                  <?= htmlspecialchars($faculty['acronym']) ?>
                </div>
                <span id="avatarLabel" style="color:#aaa;font-size:0.85rem">
                  <?= htmlspecialchars($faculty['acronym']) ?>
                </span>
              </div>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark"
                      rows="4"><?= htmlspecialchars($faculty['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_faculties.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function syncColor(hex) {
    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
        document.getElementById('colorPicker').value = hex;
        updatePreview(hex);
    }
}

document.getElementById('colorPicker').addEventListener('input', function () {
    document.getElementById('colorHex').value = this.value;
    updatePreview(this.value);
});

document.getElementById('colorHex').addEventListener('input', function () {
    syncColor(this.value);
});

document.querySelector('[name="acronym"]').addEventListener('input', function () {
    const val = this.value.toUpperCase();
    const preview = document.getElementById('avatarPreview');
    preview.textContent = val;
    preview.style.fontSize = val.length > 4 ? '0.55rem' : '0.6rem';
    document.getElementById('avatarLabel').textContent = val;
});

function updatePreview(hex) {
    const preview = document.getElementById('avatarPreview');
    preview.style.background = hex;
    const r = parseInt(hex.slice(1,3),16);
    const g = parseInt(hex.slice(3,5),16);
    const b = parseInt(hex.slice(5,7),16);
    const luminance = (0.299*r + 0.587*g + 0.114*b) / 255;
    preview.style.color = luminance > 0.55 ? '#111' : '#fff';
}
</script>
</body>
</html>