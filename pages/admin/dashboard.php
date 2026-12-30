<?php
include '../../includes/bll_admin.php';
requireAdmin();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php
require_once '../../includes/db.php';        // disponibiliza $pdo
require_once '../../includes/bll_dashboard.php';
 
$totalEventos      = countEventos($pdo);
$totalArtistas     = countArtistas($pdo);
$totalFaculdades   = countFaculdades($pdo);
$totalUtilizadores = countUtilizadores($pdo);
$totalBarracas     = countBarracas($pdo);
$totalAvaliacoes   = countAvaliacoes($pdo);
 
include '../../includes/header.php'; ?>

<div class="admin-breadcrumb">
  <div class="container">
    <span><i class="bi bi-shield-lock me-1"></i>Painel de Administração</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>
 
<div class="container" style="padding: 2.5rem 0 4rem;">
 
  <!-- Welcome header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title">Olá, Administrador</h1>
      <p class="dash-subtitle">Bem-vindo ao painel de controlo da Queima das Fitas 2026. Gere todos os conteúdos do festival a partir daqui.</p>
    </div>
    <div class="dash-date">
      <i class="bi bi-calendar3 me-1"></i>
      <?php echo date('d \d\e F \d\e Y'); ?>
    </div>
  </div>
 
  <!-- Stats row -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(106,13,173,0.15);color:#6a0dad"><i class="bi bi-calendar-event"></i></div>
        <div class="stat-value"><?php echo $totalEventos; ?></div>
        <div class="stat-label">Eventos</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(230,57,70,0.12);color:#E63946"><i class="bi bi-music-note-beamed"></i></div>
        <div class="stat-value"><?php echo $totalArtistas; ?></div>
        <div class="stat-label">Artistas</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(42,157,143,0.12);color:#2A9D8F"><i class="bi bi-people"></i></div>
        <div class="stat-value"><?php echo $totalFaculdades; ?></div>
        <div class="stat-label">Faculdades</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-person-check"></i></div>
        <div class="stat-value"><?php echo $totalUtilizadores; ?></div>
        <div class="stat-label">Utilizadores</div>
      </div>
    </div>
  </div>
 
  <!-- Main management panels -->
  <h2 class="dash-section-title">Gestão de Conteúdos</h2>
  <div class="row g-4 mb-5">
 
    <!-- Manage Events -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#6a0dad">
          <div class="manage-icon" style="background:#6a0dad"><i class="bi bi-calendar-event"></i></div>
          <div>
            <div class="manage-card-title">Eventos</div>
          </div>
        </div>
        <p class="manage-card-desc">Cria, edita e remove eventos do festival. Gere cerimónias académicas, concertos e atividades culturais.</p>
        <div class="manage-actions">
          <a href="manage_events.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Eventos</a>
          <a href="new_event.php" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Novo Evento</a>
        </div>
        <div class="d-flex gap-2 mt-1">
            <a href="import_export.php?export=events" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-download me-1"></i>Export CSV</a>
            <a href="import_export.php?entity=events" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-upload me-1"></i>Import CSV</a>
        </div>
        <div class="manage-quick-links">
          <pre></pre>
        </div>
      </div>
    </div>
 
    <!-- Manage Artists -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#E63946">
          <div class="manage-icon" style="background:#E63946"><i class="bi bi-music-note-list"></i></div>
          <div>
            <div class="manage-card-title">Artistas</div>
          </div>
        </div>
        <p class="manage-card-desc">Gere os artistas que atuam no festival. Associa artistas a eventos de concerto e edita as suas biografias.</p>
        <div class="manage-actions">
          <a href="manage_artists.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Artistas</a>
          <a href="new_artist.php" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Novo Artista</a>
        </div>
        <div class="d-flex gap-2 mt-1">
            <a href="import_export.php?export=artists" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-download me-1"></i>Export CSV</a>
            <a href="import_export.php?entity=artists" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-upload me-1"></i>Import CSV</a>
        </div>
        <div class="manage-quick-links">
          <pre></pre>
        </div>
      </div>
    </div>
 
    <!-- Manage Tents -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#2A9D8F">
          <div class="manage-icon" style="background:#2A9D8F"><i class="bi bi-house-door"></i></div>
          <div>
            <div class="manage-card-title">Barracas</div>
          </div>
        </div>
        <p class="manage-card-desc">Gere as barracas das faculdades, os seus horários, localizações e informações associadas a cada faculdade.</p>
        <div class="manage-actions">
          <a href="manage_tents.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Barracas</a>
          <a href="new_tent.php" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Nova Barraca</a>
        </div>
        <div class="d-flex gap-2 mt-1">
            <a href="import_export.php?export=tents" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-download me-1"></i>Export CSV</a>
            <a href="import_export.php?entity=tents" class="btn-outline-r text-center flex-fill" style="font-size:0.75rem"><i class="bi bi-upload me-1"></i>Import CSV</a>
        </div>
        <div class="manage-quick-links">
          <pre></pre>
        </div>
      </div>
    </div>
  </div>
 
  <!-- Secondary management -->
  <h2 class="dash-section-title">Gestão de Utilizadores & Sistema</h2>
  <div class="row g-3 mb-5">
 
    <div class="col-md-4 col-6">
      <a href="manage_users.php" class="sys-card">
        <div class="sys-card-icon" style="color:#6a0dad"><i class="bi bi-people-fill"></i></div>
        <div class="sys-card-label">Utilizadores</div>
        <div class="sys-card-sub"><?php echo $totalUtilizadores; ?> registados</div>
      </a>
    </div>
    <div class="col-md-4 col-6">
      <a href="manage_faculties.php" class="sys-card">
        <div class="sys-card-icon" style="color:#2A9D8F"><i class="bi bi-building"></i></div>
        <div class="sys-card-label">Faculdades</div>
        <div class="sys-card-sub"><?php echo $totalFaculdades; ?> faculdades</div>
      </a>
    </div>
    <div class="col-md-4 col-6">
      <a href="manage_ratings.php" class="sys-card">
        <div class="sys-card-icon" style="color:#E9C46A"><i class="bi bi-star-half"></i></div>
        <div class="sys-card-label">Avaliações</div>
        <div class="sys-card-sub"><?php echo $totalAvaliacoes; ?> avaliações</div>
      </a>
    </div>
  </div>
 
</div>
 
<?php include '../../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>