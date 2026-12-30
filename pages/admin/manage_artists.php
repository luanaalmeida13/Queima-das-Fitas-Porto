<?php
include '../../includes/db.php';
include '../../includes/bll_artist.php';
include '../../includes/bll_admin.php';
requireAdmin();

handleArtistState($pdo);

$artists = getAllArtistsForTable($pdo);

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Artistas – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Artistas</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-music-note-list me-2" style="color:#E63946"></i>Gerir Artistas</h1>
      <p class="dash-subtitle">Cria, edita e remove artistas associados ao festival.</p>
    </div>
    <a href="new_artist.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Artista</a>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar artista..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterCountry" onchange="filterTable()" class="manage-select">
        <?= renderOpcoesCountries($artists) ?>
      </select>
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativo</option>
        <option value="0">Inativo</option>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="artistTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Nome</th>
          <th>Género</th>
          <th>País</th>
          <th>Eventos</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderArtistRows($artists) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderArtistCount($artists) ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search  = document.getElementById('searchInput').value.toLowerCase();
  const country = document.getElementById('filterCountry').value.toLowerCase();
  const state   = document.getElementById('filterState').value;
  const rows    = document.querySelectorAll('#artistTable tbody tr');
  let visible   = 0;
  rows.forEach(row => {
    const show = row.dataset.name.includes(search)
              && (!country || row.dataset.country.includes(country))
              && (!state   || row.dataset.state === state);
    row.style.display = show ? '' : 'none';
    show && visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' artista' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>