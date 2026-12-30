<?php
require_once '../includes/db.php';
require_once '../includes/dal_event.php';
require_once '../includes/bll_event.php';

$id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$evento   = getEventDetail($pdo, $id);
$artistas = getEventArtistsWithIniciais($pdo, $id);
$rating   = getEventRating($pdo, $id);

if (!$evento) {
    include '../includes/header.php';
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Evento não encontrado.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($evento['name']) ?> – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>
  <?= renderEventDetailHero($evento, $rating) ?>
  <?= renderEventArtistasSection($artistas) ?>
  <?= renderEventRatingSection($rating) ?>
  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>