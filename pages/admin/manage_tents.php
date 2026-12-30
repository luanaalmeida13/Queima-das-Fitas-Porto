<?php
include '../../includes/bll_admin.php';
requireAdmin();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Barracas – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php
include '../../includes/db.php';
include '../../includes/bll_tents.php';
include '../../includes/header.php';

handleTentState($pdo);
$tents = getAllTentsForTable($pdo);
?>

<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span> Gerir Barracas
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-house-door me-2" style="color:#2A9D8F"></i>Gerir Barracas</h1>
      <p class="dash-subtitle">Gere as barracas das faculdades, horários e localizações.</p>
    </div>
    <a href="new_tent.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Barraca</a>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar barraca ou faculdade..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterHours" onchange="filterTable()" class="manage-select">
        <option value="">Todos os horários</option>
        <option value="19">Abre às 19h</option>
        <option value="20">Abre às 20h</option>
        <option value="21">Abre às 21h</option>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="tentTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Sigla</th>
          <th>Faculdade</th>
          <th>Horário</th>
          <th>Localização</th>
          <th>Rating</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderTentRows($tents) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderTentCount($tents) ?></span>
    </div>
  </div>

</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const hours  = document.getElementById('filterHours').value;
  const rows   = document.querySelectorAll('#tentTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const matchSearch = row.dataset.name.includes(search);
    const matchHours  = !hours || row.dataset.hours === hours;
    const show = matchSearch && matchHours;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' barraca' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>