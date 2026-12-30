<?php
include '../../includes/db.php';
include '../../includes/bll_import_export.php';
include '../../includes/bll_admin.php';
requireAdmin();

isset($_GET['export']) && exportCSV($pdo, $_GET['export']); 

$resultado    = processarImport($pdo);
$activeEntity = $_GET['entity'] ?? $_POST['entity'] ?? null; 
$panels       = getPanels();
$toShow       = getPanelsToShow($panels, $activeEntity); 
$colClass     = getColClass($toShow);

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Import / Export CSV – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span> Import / Export CSV
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title">
        <i class="bi bi-file-earmark-arrow-up me-2" style="color:#F4A261"></i>Import / Export CSV
      </h1>
      <p class="dash-subtitle"><?= getSubtitulo($activeEntity) ?></p>
    </div>
    <?= renderVerTodos($activeEntity) ?>
  </div>

  <?= renderImportSuccess($resultado['success']) ?>
  <?= renderImportErrors($resultado['errors']) ?>
  <?= renderPanels($toShow, $colClass) ?>

  <div class="csv-note mt-4">
    <i class="bi bi-info-circle me-2"></i>
    O import ignora a coluna <code>id</code> — os IDs são gerados automaticamente. 
    Para eventos, <code>type</code> deve ser o nome exacto (ex: <em>Concerto</em>).
    Para barracas, <code>faculty</code> deve ser a sigla exacta (ex: <em>FEUP</em>).
  </div>

</div>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>