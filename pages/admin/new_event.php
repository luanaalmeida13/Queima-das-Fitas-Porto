<?php
include '../../includes/db.php';
include '../../includes/bll_event.php';
include '../../includes/bll_admin.php';
requireAdmin();

$result = processarCriacaoEvento($pdo);
$types  = getEventTypes($pdo);
$tents  = getAllTents($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novo Evento – Queima das Fitas 2026</title>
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
      <h2 style="margin:0;">Novo Evento</h2>
    </div>

    <?= $result['success'] ? renderSucessoCriacaoEvento() : '' ?> 
    <?= renderErrosEvento($result['errors']) ?>

    <div class="form-card">
      <form action="new_event.php" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label">Nome do evento</label>
            <input type="text" name="name" class="form-control form-dark"
                   placeholder="ex: Concerto de Abertura"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="event_type_id" class="form-control form-dark" required>
              <?= renderOpcoesEventTypesNew($types) ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Data e hora</label>
            <input type="datetime-local" name="date_time" class="form-control form-dark"
                   value="<?= htmlspecialchars($_POST['date_time'] ?? '') ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Localização</label>
            <input type="text" name="location" class="form-control form-dark"
                   placeholder="ex: Palco Principal – Parque da Cidade"
                   value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Barraca associada <span style="color:#555">(opcional)</span></label>
            <select name="tent_id" class="form-control form-dark">
              <?= renderOpcoesTentsNew($tents) ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(opcional)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark" rows="4"
                      placeholder="Descrição do evento..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-plus-circle me-2"></i>Criar Evento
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