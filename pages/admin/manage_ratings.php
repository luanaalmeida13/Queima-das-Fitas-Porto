<?php
include '../../includes/db.php';
include '../../includes/bll_ratings.php';
include '../../includes/bll_admin.php';
requireAdmin();

handleRatingState($pdo); 

$ratings = getAllRatingsForTable($pdo);
$stats   = getRatingsStats($pdo); 

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Avaliações – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Avaliações</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-star-half me-2" style="color:#E9C46A"></i>Gerir Avaliações</h1>
      <p class="dash-subtitle">Consulta e gere avaliações feitas pelos utilizadores a eventos e barracas.</p>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-star-fill"></i></div>
        <div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Total</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(106,13,173,0.15);color:#6a0dad"><i class="bi bi-calendar-event"></i></div>
        <div><div class="stat-value"><?= $stats['total_eventos'] ?></div><div class="stat-label">A eventos</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(42,157,143,0.12);color:#2A9D8F"><i class="bi bi-house-door"></i></div>
        <div><div class="stat-value"><?= $stats['total_barracas'] ?></div><div class="stat-label">A barracas</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-bar-chart"></i></div>
        <div><div class="stat-value"><?= $stats['media_geral'] ?? '—' ?></div><div class="stat-label">Média geral</div></div>
      </div>
    </div>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar por utilizador ou alvo..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterType" onchange="filterTable()" class="manage-select">
        <option value="">Todos os tipos</option>
        <option value="evento">Evento</option>
        <option value="barraca">Barraca</option>
      </select>
      <select id="filterStars" onchange="filterTable()" class="manage-select">
        <option value="">Todas as notas</option>
        <option value="5">★★★★★ 5</option>
        <option value="4">★★★★☆ 4</option>
        <option value="3">★★★☆☆ 3</option>
        <option value="2">★★☆☆☆ 2</option>
        <option value="1">★☆☆☆☆ 1</option>
      </select>
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativa</option>
        <option value="0">Inativa</option>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="ratingTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Utilizador</th>
          <th>Avaliado</th>
          <th>Tipo</th>
          <th>Nota</th>
          <th>Data</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderRatingRows($ratings) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderRatingCount($ratings) ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const type   = document.getElementById('filterType').value;
  const stars  = document.getElementById('filterStars').value;
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#ratingTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const show = row.dataset.name.includes(search)
              && (!type  || row.dataset.type  === type)
              && (!stars || row.dataset.stars  === stars)
              && (!state || row.dataset.state  === state);
    row.style.display = show ? '' : 'none';
    show && visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' avaliação' + (visible !== 1 ? 'ões' : '');
}
</script>
</body>
</html>