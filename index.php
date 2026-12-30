<?php
include_once 'includes/db.php';
include_once 'includes/bll_tents.php';
include_once 'includes/bll_artist.php';
include_once 'includes/bll_event.php';  

$barracas = getBarracas($pdo);
$artistas = getArtistas($pdo);
$eventos  = getEventos($pdo);  
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/header.php'; ?>

  <!-- secção principal com o título, botões e imagem -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <!-- coluna da esquerda: texto, botões e estatísticas -->
        <div class="col-lg-7" style="width: 50.33333333%;">
          <p style="color:#6a0dad;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em">Porto · 3 a 9 de Maio de 2026</p>
          <h1>QUEIMA DAS<br><span>FITAS</span> 2026</h1>
          <p class="mt-3 mb-4">O maior festival académico do norte de Portugal.<br>7 dias de cerimónias, concertos e atividades culturais.</p>
          <!-- botões de ação principal -->
          <div class="d-flex gap-3 flex-wrap">
              <a href="pages/events.php" class="btn-roxo"><i class="bi bi-calendar3 me-2"></i>Ver Programa</a>
              <?php if (empty($_SESSION['user_id'])): ?>
                  <a href="pages/register.php" class="btn-outline-r"><i class="bi bi-person-plus me-2"></i>Registar</a>
              <?php endif; ?>
          </div>
          <!-- estatísticas rápidas do festival -->
          <div class="d-flex gap-4 mt-4 flex-wrap">
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">21</span><br><small style="color:#666;font-size:0.72rem">EVENTOS</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">16</span><br><small style="color:#666;font-size:0.72rem">ARTISTAS</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">8</span><br><small style="color:#666;font-size:0.72rem">FACULDADES</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">7</span><br><small style="color:#666;font-size:0.72rem">DIAS</small></div>
          </div>
        </div>
        <!-- coluna da direita: imagem do festival (escondida no telemóvel) -->
        <div class="col-lg-5 d-none d-lg-block">
          <img src="images/queima.jpg" alt="Queima das Fitas" style="width:120%;border-radius:8px;object-fit:cover;max-height:380px;">
        </div>
      </div>
    </div>
  </section>

  <!-- listagem dos próximos eventos com data, local e avaliação -->
  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Próximos Eventos</h2>
        <a href="pages/events.php" class="ver-todos">Ver todos <i class="bi bi-arrow-right"></i></a>
      </div>
      <?= renderEventosHome($eventos, 3) ?>
    </div>
  </section>

  <!-- artistas em destaque no festival -->
  <section style="background:#161616;border-top:1px solid #222;border-bottom:1px solid #222">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Artistas em Destaque</h2>
        <a href="pages/artists.php" class="ver-todos">Ver todos <i class="bi bi-arrow-right"></i></a>
      </div>
      <?= renderArtistasHome($artistas, 8) ?>
    </div>
  </section>

  <!-- barracas das faculdades com horários e cores identificativas -->
  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Barracas das Faculdades</h2>
        <a href="pages/tents.php" class="ver-todos">Ver todas <i class="bi bi-arrow-right"></i></a>
      </div>
      <?= renderBarracasHome($barracas) ?>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/countdown.js"></script>
</body>
</html>