<?php
require_once '../includes/db.php';
require_once '../includes/bll_tents.php';
$barracas    = getBarracas($pdo);
$stats       = getBarracasStats($pdo);
$mediaGlobal = $stats['media_global'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barracas – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Parque da Cidade · Porto · 3 a 9 de Maio de 2026</p>
      <h1>Todas as <span>Barracas</span></h1>
      <p class="mt-2"><?= count($barracas) ?> barracas das faculdades da UP — comida, bebida e boa disposição todas as noites.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col"><div class="stat-num"><?= $stats['total_barracas'] ?></div><div class="stat-lbl">Barracas</div></div>
        <div class="col"><div class="stat-num"><?= $stats['total_noites'] ?></div><div class="stat-lbl">Noites</div></div>
        <div class="col"><div class="stat-num"><?= $stats['abertura_fmt'] ?>h</div><div class="stat-lbl">Abertura Mais Cedo</div></div>
        <div class="col"><div class="stat-num"><?= $stats['encerramento_fmt'] ?>h</div><div class="stat-lbl">Encerramento Mais Tarde</div></div>
        <div class="col">
          <div class="stat-num" style="color:#f0c040">
            <i class="bi bi-star-fill" style="font-size:0.85em;margin-right:0.15em"></i>
            <?= $mediaGlobal > 0 ? $mediaGlobal : '—' ?>
          </div>
          <div class="stat-lbl">Média Global</div>
        </div>
      </div>
    </div>
  </div>

  <div class="info-bar">
    <div class="container">
      <div class="d-flex align-items-center gap-2" style="font-size:0.82rem;color:#888">
        <i class="bi bi-geo-alt-fill" style="color:#6a0dad"></i>
        <span>Todas as barracas estão localizadas no <strong style="color:#f0f0f0">Recinto do Parque da Cidade</strong>, Porto — acesso gratuito durante o festival.</span>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <h2>Barracas das Faculdades</h2>
      <?= renderBarracasGrid($barracas) ?>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>