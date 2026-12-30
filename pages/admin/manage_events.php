<?php
include '../../includes/db.php';
include '../../includes/bll_event.php';
include '../../includes/bll_admin.php';
requireAdmin();

handleEventState($pdo);

$events     = getAllEventsForTable($pdo);
$eventTypes = getEventTypes($pdo);
$eventDays  = getEventDays($pdo);

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Eventos – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Eventos</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-calendar-event me-2" style="color:#6a0dad"></i>Gerir Eventos</h1>
      <p class="dash-subtitle">Cria, edita e remove eventos do programa do festival.</p>
    </div>
    <a href="new_event.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Evento</a>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar evento..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterType" onchange="filterTable()" class="manage-select">
        <?= renderOpcoesEventTypesFiltro($eventTypes) ?>
      </select>
      <select id="filterDay" onchange="filterTable()" class="manage-select">
        <?= renderOpcoesDias($eventDays) ?>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="eventTable">
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Nome</th>
          <th>Data & Hora</th>
          <th>Local</th>
          <th>Estado</th>
          <th>Rating</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderEventRows($events) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderEventCount($events) ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const type   = document.getElementById('filterType').value;
  const day    = document.getElementById('filterDay').value;
  const rows   = document.querySelectorAll('#eventTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const show = row.querySelector('.tbl-name').textContent.toLowerCase().includes(search)
              && (!type || row.dataset.type === type)
              && (!day  || row.dataset.day  === day);
    row.style.display = show ? '' : 'none';
    show && visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' evento' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>