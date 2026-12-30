<?php
include '../../includes/db.php';
include '../../includes/bll_faculties.php';
include '../../includes/bll_admin.php';
requireAdmin();

handleFacultyState($pdo); 

$faculties = getAllFacultiesForTable($pdo);

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Faculdades – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Faculdades</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-building me-2" style="color:#2A9D8F"></i>Gerir Faculdades</h1>
      <p class="dash-subtitle">Cria, edita e remove faculdades associadas ao festival.</p>
    </div>
    <a href="new_faculty.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Faculdade</a>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar faculdade..." id="searchInput" oninput="filterTable()"> 
    </div>
    <div class="manage-filters">
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativa</option>
        <option value="0">Inativa</option>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="facultyTable">
      <thead>
        <tr>
          <th style="width:48px"></th> 
          <th>Sigla</th>
          <th>Nome</th>
          <th>Cor</th>
          <th>Barracas</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderFacultyRows($faculties) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderFacultyCount($faculties) ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() { 
  const search = document.getElementById('searchInput').value.toLowerCase(); 
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#facultyTable tbody tr'); 
  let visible  = 0;
  rows.forEach(row => {
    const show = row.dataset.name.includes(search)
              && (!state || row.dataset.state === state);
    row.style.display = show ? '' : 'none';
    show && visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' faculdade' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>