<?php
include '../../includes/db.php';
include '../../includes/bll_faculties.php';
include '../../includes/bll_admin.php';
requireAdmin();

$result = processarCriacaoFaculdade($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nova Faculdade – Queima das Fitas 2026</title>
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
      <h2 style="margin:0;">Nova Faculdade</h2>
    </div>

    <?= $result['success'] ? renderSucessoCriacaoFaculdade() : '' ?>
    <?= renderErrosFaculdade($result['errors']) ?>

    <div class="form-card">
      <form action="new_faculty.php" method="POST">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome da faculdade</label>
            <input type="text" name="name" class="form-control form-dark"
                   placeholder="ex: Faculdade de Engenharia"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Sigla</label>
            <input type="text" name="acronym" class="form-control form-dark"
                   placeholder="ex: FEUP" maxlength="10"
                   value="<?= htmlspecialchars($_POST['acronym'] ?? '') ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Cor representativa <span style="color:#555">(opcional)</span></label>
            <div class="d-flex align-items-center gap-2">
              <input type="color" name="color" class="form-control form-dark"
                     value="<?= htmlspecialchars($_POST['color'] ?? '#6a0dad') ?>"
                     style="height:38px;padding:2px 4px;cursor:pointer;width:60px;flex-shrink:0">
              <input type="text" id="colorHex" class="form-control form-dark"
                     value="<?= htmlspecialchars($_POST['color'] ?? '#6a0dad') ?>"
                     maxlength="7" placeholder="#6a0dad" readonly
                     style="font-family:monospace;font-size:0.85rem">
            </div>
          </div>

          <div class="col-md-8 d-flex align-items-end">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0">
              <span style="font-size:0.78rem;color:#666">Pré-visualização:</span>
              <div id="avatarPreview" class="tbl-avatar"
                   style="background:<?= htmlspecialchars($_POST['color'] ?? '#6a0dad') ?>;width:48px;height:48px;font-size:0.75rem">
                <?= htmlspecialchars(strtoupper($_POST['acronym'] ?? '??')) ?>
              </div>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Descrição <span style="color:#555">(opcional)</span></label>
            <textarea name="description" class="form-control form-dark" rows="4"
                      placeholder="Breve descrição da faculdade..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-plus-circle me-2"></i>Criar Faculdade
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
const colorInput    = document.querySelector('input[type="color"]');
const colorHex      = document.getElementById('colorHex');
const avatarPreview = document.getElementById('avatarPreview');
const acronymInput  = document.querySelector('input[name="acronym"]');

colorInput.addEventListener('input', () => {
  colorHex.value = colorInput.value.toUpperCase();
  avatarPreview.style.background = colorInput.value;
});

acronymInput.addEventListener('input', () => {
  avatarPreview.textContent = acronymInput.value.toUpperCase().slice(0, 5) || '??';
});
</script>
</body>
</html>