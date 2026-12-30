<?php
include '../../includes/db.php';
include '../../includes/bll_user.php';
include '../../includes/header.php';
include '../../includes/bll_admin.php';
requireAdmin();

handleUserActions($pdo);
$users = getAllUsersForTable($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Utilizadores – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Utilizadores</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-people-fill me-2" style="color:#6a0dad"></i>Gerir Utilizadores</h1>
      <p class="dash-subtitle">Consulta e gere os utilizadores registados na plataforma.</p>
    </div>
  </div>

  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar por nome ou email..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterRole" onchange="filterTable()" class="manage-select">
        <?= renderCountryOptions($users) ?>
      </select>
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativo</option>
        <option value="0">Inativo</option>
      </select>
    </div>
  </div>

  <div class="manage-table-wrap">
    <table class="manage-table" id="userTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Nome</th>
          <th>Email</th>
          <th>Role</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?= renderUserRows($users) ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= renderUserCount($users) ?></span>
    </div>
  </div>
</div>

<div class="modal-overlay" id="promoteModal">
  <div class="modal-box">
    <div class="modal-icon" style="color:#6a0dad"><i class="bi bi-shield-lock-fill"></i></div>
    <h3>Promover a Administrador</h3>
    <p>Tens a certeza que queres tornar <strong id="promoteTarget"></strong> em Administrador? Esta ação dá acesso total ao painel de gestão.</p>
    <div class="modal-actions">
      <button class="btn-outline-r" onclick="closeModal()">Cancelar</button>
      <a id="promoteConfirmBtn" href="#" class="btn-roxo">Promover</a>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const role   = document.getElementById('filterRole').value;
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#userTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const matchSearch = row.dataset.name.includes(search);
    const matchRole   = !role  || row.dataset.role  === role;
    const matchState  = !state || row.dataset.state === state;
    const show = matchSearch && matchRole && matchState;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' utilizador' + (visible !== 1 ? 'es' : '');
}

function confirmPromote(id, name) {
  document.getElementById('promoteTarget').textContent = name;
  document.getElementById('promoteConfirmBtn').href = 'manage_users.php?promote_id=' + id;
  document.getElementById('promoteModal').classList.add('active');
}

function closeModal() {
  document.getElementById('promoteModal').classList.remove('active');
}
</script>
</body>
</html>