<?php
include '../../includes/db.php';
include '../../includes/bll_ratings.php';
include '../../includes/bll_admin.php';
requireAdmin();

$id   = isset($_GET['id'])   ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type']     : '';

if ($id <= 0 || !in_array($type, ['evento', 'barraca'])) {
    header('Location: manage_ratings.php');
    exit;
}

handleRatingDetailState($pdo, $id, $type);

$dados      = prepararDadosRatingDetail($pdo, $id, $type);
$r          = $dados['r'];
$nav        = $dados['nav'];
$color      = $dados['color'];
$textColor  = $dados['textColor'];
$iniciais   = $dados['iniciais'];
$dateDisp   = $dados['dateDisp'];

$avatar     = renderRatingDetailAvatar($r, $color, $textColor, $iniciais);
$stars      = renderRatingDetailStars((int)$r['score']);
$meta       = renderRatingDetailMeta($r, $type, $dateDisp);
$comment    = renderRatingComment($r);
$stateBtn   = renderRatingDetailStateButton($r, $id, $type);
$navigation = renderRatingNavigation($nav, $type);

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalhe de Avaliação – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span>
      <a href="manage_ratings.php" class="admin-bc-link">Gerir Avaliações</a>
      <span class="admin-bc-sep">/</span>
      Detalhe
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-star-fill me-2" style="color:#E9C46A"></i>Detalhe da Avaliação</h1>
      <p class="dash-subtitle">Informação completa sobre a avaliação e comentário associado.</p>
    </div>
    <?= $stateBtn ?>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7">

      <div class="rating-detail-card mb-3">

        <div class="rating-detail-header">
          <?= $avatar ?>
          <div class="flex-grow-1">
            <div class="rating-detail-user"><?= htmlspecialchars($r['user_name']) ?></div>
            <div class="rating-detail-email"><?= htmlspecialchars($r['email']) ?></div>
          </div>
          <div class="text-end">
            <div class="rating-big-stars"><?= $stars ?></div>
            <div class="rating-big-num"><?= $r['score'] ?> / 5</div>
          </div>
        </div>

        <div class="rating-detail-meta">
          <?= $meta ?>
        </div>

        <div class="rating-comment-wrap" style="padding:1rem 1.25rem;border-top:1px solid #222">
          <div class="rating-panel-title">
            <i class="bi bi-chat-left-text me-2" style="color:#6a0dad"></i>Comentário
          </div>
          <?= $comment ?>
        </div>

      </div>

      <div class="rating-nav">
        <?= $navigation ?>
      </div>

    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>