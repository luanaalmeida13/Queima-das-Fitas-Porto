<?php
include '../../includes/db.php';
include '../../includes/bll_event.php';
include '../../includes/bll_admin.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
validarIdEvento($id);

$resultado      = processarEdicaoEvento($pdo, $id);
$errors         = $resultado['errors'];
$success        = $resultado['success'];
$evento         = $resultado['evento'];
$datetimeValue  = $resultado['datetimeValue'];
$eventTypes     = getEventTypes($pdo);
$tents          = getAllTents($pdo);

validarEvento($evento);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Evento – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_events.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Eventos
      </a>
      <h2 style="margin:0;">Editar Evento</h2>
    </div>

    <?= renderSucessoEvento($success) ?>
    <?= renderErrosEvento($errors) ?>

    <div class="form-card">
      <form action="edit_event.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome do evento</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($evento['name']) ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="event_type_id" class="form-control form-dark" required>
              <?= renderOpcoesEventTypes($eventTypes, $evento['event_type_id']) ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Data e hora</label>
            <input type="datetime-local" name="date_time" class="form-control form-dark"
                   value="<?= $datetimeValue ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Localização</label>
            <input type="text" name="location" class="form-control form-dark"
                   value="<?= htmlspecialchars($evento['location']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Barraca associada <span style="color:#555">(opcional)</span></label>
            <select name="tent_id" class="form-control form-dark">
              <?= renderOpcoesTents($tents, $evento['tent_id']) ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?= renderImagemEvento($evento) ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark"
                      rows="4"><?= htmlspecialchars($evento['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_events.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>