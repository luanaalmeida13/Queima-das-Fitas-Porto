<?php
require_once '../includes/bll_user.php';

$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0; 
$user    = getUserDetail($id); 
$agenda  = getUserAgenda($id);
$ratings = getUserRatings($id);

if (!$user) { 
    include '../includes/header.php';
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Utilizador não encontrado.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Utilizador – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="admin-breadcrumb">
    <div class="container">
      <span>
        <a href="admin/dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
        <span class="admin-bc-sep">/</span>
        <a href="admin/manage_users.php" class="admin-bc-link">Gerir Utilizadores</a>
        <span class="admin-bc-sep">/</span>
        <?= htmlspecialchars($user['name']) ?>
      </span>
      <span class="admin-badge">Admin</span>
    </div>
  </div>

  <?= renderUserHero($user) ?> 

  <div class="container" style="padding:2rem 0 4rem">
    <div class="row g-4">
      <div class="col-lg-6">
        <h2>Agenda Pessoal</h2>
        <?= renderUserAgendaSection($agenda) ?> 
      </div>
      <div class="col-lg-6">
        <h2>Avaliações</h2>
        <?= renderUserRatingsSection($ratings) ?>
      </div>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>