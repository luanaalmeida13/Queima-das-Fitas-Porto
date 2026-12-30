<?php
require_once '../includes/db.php';
require_once '../includes/bll_faculties.php';
$faculdades = getFaculdades($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculdades – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Universidade do Porto · Queima das Fitas 2026</p>
      <h1>Todas as <span>Faculdades</span></h1>
      <p class="mt-2"><?= count($faculdades) ?> faculdades da Universidade do Porto participam na Queima das Fitas 2026.</p>
    </div>
  </div>

  <section>
    <div class="container">
      <h2>Faculdades Participantes</h2>
      <?= renderFaculdadesGrid($faculdades) ?>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>