<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/SINF1/SINF1_queima_das_fitas/index.php">QUEIMA DAS FITAS</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-center gap-3">
        <li class="nav-item"><a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/events.php">Eventos</a></li>
        <li class="nav-item"><a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/artists.php">Artistas</a></li>
        <li class="nav-item"><a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/tents.php">Barracas</a></li>
        <li class="nav-item"><a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/faculties.php">Faculdades</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- aqui o user ja fez login, logo mostra o nome e botão de logout -->
          <li class="nav-item">
            <a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/profile.php">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user_name']) ?>
            </a>
          </li>
          <?php if ($_SESSION['user_role'] == 1): ?>
            <!-- se for administrador, mostra link para o dashboard -->
            <li class="nav-item">
              <a class="nav-link" href="/SINF1/SINF1_queima_das_fitas/pages/admin/dashboard.php" style="color:#6a0dad !important;">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
              </a>
            </li>
          <?php endif; ?>
          <li class="nav-item">
            <a href="/SINF1/SINF1_queima_das_fitas/pages/logout.php" class="btn-nav">
              <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
          </li>

        <?php else: ?>
          <!-- aqui o user nao fez login, logo mostra botão de login -->
          <li class="nav-item">
            <a href="/SINF1/SINF1_queima_das_fitas/pages/login.php" class="btn-nav">Login</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>