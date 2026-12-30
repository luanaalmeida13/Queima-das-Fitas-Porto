<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barraca – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<?php
include '../includes/db.php';
include '../includes/dal_tent.php';
include '../includes/bll_tents.php';

/* Vai buscar o id da barraca que vem no URL */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* Chama a BLL para ir buscar os dados */
$barraca = getTentDetail($pdo, $id);
$eventos = getTentEventsWithBadge($pdo, $id);
$rating  = getTentRating($pdo, $id);

/* Se a barraca não existir, mostra mensagem de erro */
if (!$barraca) {
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Barraca não encontrada.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>

<!-- Cabeçalho com informação principal da barraca -->
<section class="hero" style="padding: 50px 0 40px;">
  <div class="container">
    <div class="row align-items-center g-4">

      <!-- Avatar com imagem ou sigla da faculdade -->
      <div class="col-md-3 text-center">
        <?php if (!empty($barraca['image'])): ?>
          <img src="../<?= $barraca['image'] ?>" class="artista-avatar-grande-img">
        <?php else: ?>
          <div class="artista-avatar-grande" style="background: <?= htmlspecialchars($barraca['faculdade_cor']) ?>;">
            <?= htmlspecialchars($barraca['faculdade_sigla']) ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Nome, faculdade, horário, local e descrição -->
      <div class="col-md-9">
        <p style="color:#6a0dad;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em">
          <?= htmlspecialchars($barraca['faculty_name']) ?>
        </p>
        <h1 style="font-size:2.2rem;font-weight:bold;">
          <?= htmlspecialchars($barraca['name']) ?>
        </h1>

        <!-- Horário de funcionamento -->
        <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem;">
          <i class="bi bi-clock me-1"></i>
          <?= date('H\hi', strtotime($barraca['opening_time'])) ?>
          –
          <?= date('H\hi', strtotime($barraca['closing_time'])) ?>
        </p>

        <!-- Localização dentro do recinto -->
        <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem;">
          <i class="bi bi-geo-alt me-1"></i>
          <?= htmlspecialchars($barraca['location']) ?>
        </p>

        <!-- Avaliação média -->
        <?php if ($rating['total'] > 0): ?>
          <p class="evento-rating mt-2" style="border:none;padding:0;">
            <i class="bi bi-star-fill"></i>
            <?= number_format($rating['media'], 1) ?> / 5
            <span style="color:#666;font-size:0.75rem;">(<?= $rating['total'] ?> avaliações)</span>
          </p>
        <?php endif; ?>

        <!-- Descrição -->
        <p class="mt-3" style="color:#aaa;max-width:600px;">
          <?= htmlspecialchars($barraca['description']) ?>
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Eventos que decorrem nesta barraca -->
<?php if (!empty($eventos)): ?>
<section>
  <div class="container">
    <h2>Eventos nesta Barraca</h2>
    <div class="row g-3">
      <?php foreach ($eventos as $evento): ?>
        <div class="col-md-6">
          <a href="event_detail.php?id=<?= $evento['id'] ?>" class="evento-card">
            <span class="evento-tipo <?= $evento['badge_class'] ?>">
              <?= htmlspecialchars($evento['tipo_nome']) ?>
            </span>
            <div class="evento-data">
              <i class="bi bi-calendar3 me-1"></i>
              <?= date('d M · H\hi', strtotime($evento['date_time'])) ?>
            </div>
            <div class="evento-nome"><?= htmlspecialchars($evento['name']) ?></div>
            <div class="evento-local">
              <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($evento['location']) ?>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>