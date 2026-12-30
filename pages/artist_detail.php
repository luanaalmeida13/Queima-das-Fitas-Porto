<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artista – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<?php
include '../includes/db.php';
include '../includes/dal_artist.php';
include '../includes/bll_artist.php';

/* Vai buscar o id do artista que vem no URL */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* Chama a BLL para ir buscar os dados do artista */
$artista  = getArtistDetail($pdo, $id);
$concertos = getArtistConcerts($pdo, $id);

/* Se o artista não existir, mostra mensagem de erro */
if (!$artista) {
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Artista não encontrado.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>

<!-- Cabeçalho com informação principal do artista -->
<section class="hero" style="padding: 50px 0 40px;">
  <div class="container">
    <div class="row align-items-center g-4">

      <!-- Avatar com a imagem do artista -->
      <div class="col-md-3 text-center">
        <?php if (!empty($artista['image'])): ?>
          <img src="../<?= $artista['image'] ?>" class="artista-avatar-grande-img">
        <?php else: ?>
          <div class="artista-avatar-grande"><?= htmlspecialchars($artista['iniciais']) ?></div>
        <?php endif; ?>
      </div>

      <!-- Nome, género, país e biografia -->
      <div class="col-md-9">
        <p style="color:#6a0dad;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em">
          <?= htmlspecialchars($artista['country']) ?>
        </p>
        <h1 style="font-size:2.5rem;font-weight:bold;"><?= htmlspecialchars($artista['name']) ?></h1>
        <span class="evento-tipo tipo-concerto"><?= htmlspecialchars($artista['genre']) ?></span>
        <p class="mt-3" style="color:#aaa;max-width:600px;">
          <?= htmlspecialchars($artista['biography']) ?>
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Concertos do artista na Queima -->
<section>
  <div class="container">
    <h2>Concertos na Queima</h2>

    <?php if (empty($concertos)): ?>
      <p style="color:#aaa">Sem concertos associados a este artista.</p>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($concertos as $concerto): ?>
          <div class="col-md-6">
            <a href="event_detail.php?id=<?= $concerto['id'] ?>" class="evento-card">
              <span class="evento-tipo tipo-concerto">Concerto</span>
              <div class="evento-data">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d M · H\hi', strtotime($concerto['date_time'])) ?>
              </div>
              <div class="evento-nome"><?= htmlspecialchars($concerto['name']) ?></div>
              <div class="evento-local">
                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($concerto['location']) ?>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>