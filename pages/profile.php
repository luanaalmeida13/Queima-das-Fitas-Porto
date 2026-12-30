<?php

require_once '../includes/bll_profile.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = $_SESSION['user_id'];
$msgPwGet = $_GET['msg'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'perfil') {
        atualizarPerfil($uid, trim($_POST['nome']), trim($_POST['apelido']), trim($_POST['email']), trim($_POST['bio']), $_POST['faculty_id']);
        $msgPerfil = 'Perfil atualizado com sucesso.';
    } elseif ($acao === 'password') {
        $msgPw = alterarPassword($uid, $_POST['pw_atual'], $_POST['pw_nova'], $_POST['pw_conf']);
        if ($msgPw[0] === 'ok') {
            header('Location: profile.php?tab=tab-seguranca&msg=ok'); exit;
        }
    } elseif ($acao === 'remover_agenda') {
        removerDaAgenda($uid, (int)$_POST['event_id']);
        header('Location: profile.php?tab=tab-agenda'); exit;
    } elseif ($acao === 'apagar_av_evento') {
        apagarAvaliacaoEvento($uid, (int)$_POST['event_id']);
        header('Location: profile.php?tab=tab-avaliacoes'); exit;
    } elseif ($acao === 'apagar_av_barraca') {
        apagarAvaliacaoBarraca($uid, (int)$_POST['tent_id']);
        header('Location: profile.php?tab=tab-avaliacoes'); exit;
    } elseif ($acao === 'avaliar') {
        submeterAvaliacao($uid, $_POST['tipo'], (int)$_POST['item_id'], (int)$_POST['estrelas'], trim($_POST['comentario']) ?: null);
        header('Location: profile.php?tab=tab-avaliacoes'); exit;
    } elseif ($acao === 'adicionar_agenda') {
        $eventId = (int)($_POST['event_id'] ?? 0);
          if ($eventId > 0) adicionarAgenda($uid, $eventId);
            header('Location: profile.php?tab=tab-agenda'); exit;
    }
}

$user          = getPerfilUser($uid);
$agenda        = getAgendaUser($uid);
$avEventos     = getAvaliacoesEventos($uid);
$avBarracas    = getAvaliacoesBarracas($uid);
$faculdades    = getFaculdades();
$avTipo        = $_GET['av_tipo'] ?? 'evento';
$lista         = $avTipo === 'barraca' ? getTodasBarracas() : getTodosEventos();
$proxEvento    = getProximoEvento($agenda);
$alerta48h     = getAlerta48h($agenda);
$contagens     = getContagensAgenda($agenda);
$stats         = getEstatisticasAvaliacoes($avEventos, $avBarracas);
$user['n_agenda'] = count($agenda);
$tabActiva     = in_array($_GET['tab'] ?? '', ['tab-perfil','tab-agenda','tab-avaliacoes','tab-seguranca'])
                 ? $_GET['tab'] : 'tab-perfil';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>O Meu Perfil – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Conta · Queima das Fitas 2026</p>
      <h1>O Meu <span>Perfil</span></h1>
      <p class="mt-2">Gere as tuas informações pessoais, agenda e avaliações.</p>
    </div>
  </div>

  <div class="perfil-tabs">
    <div class="container d-flex gap-1">
      <button class="perfil-tab <?= $tabActiva==='tab-perfil'?'activo':'' ?>"     onclick="mudarTab(this,'tab-perfil')"><i class="bi bi-person me-1"></i>Perfil</button>
      <button class="perfil-tab <?= $tabActiva==='tab-agenda'?'activo':'' ?>"     onclick="mudarTab(this,'tab-agenda')"><i class="bi bi-calendar3 me-1"></i>A Minha Agenda</button>
      <button class="perfil-tab <?= $tabActiva==='tab-avaliacoes'?'activo':'' ?>" onclick="mudarTab(this,'tab-avaliacoes')"><i class="bi bi-star me-1"></i>As Minhas Avaliações</button>
      <button class="perfil-tab <?= $tabActiva==='tab-seguranca'?'activo':'' ?>"  onclick="mudarTab(this,'tab-seguranca')"><i class="bi bi-shield-lock me-1"></i>Segurança</button>
    </div>
  </div>

  <section>
    <div class="container">
      <div id="tab-perfil"     class="tab-content <?= $tabActiva==='tab-perfil'?'activo':'' ?>"><?= renderTabPerfil($user, $faculdades, $avEventos, $avBarracas, $msgPerfil ?? null) ?></div>
      <div id="tab-agenda"     class="tab-content <?= $tabActiva==='tab-agenda'?'activo':'' ?>"><?= renderTabAgenda($agenda, $contagens, $proxEvento, $alerta48h) ?></div>
      <div id="tab-avaliacoes" class="tab-content <?= $tabActiva==='tab-avaliacoes'?'activo':'' ?>"><?= renderTabAvaliacoes($avEventos, $avBarracas, $stats, $lista, $avTipo) ?></div>
      <div id="tab-seguranca" class="tab-content <?= $tabActiva==='tab-seguranca'?'activo':'' ?>"><?= renderTabSeguranca($msgPw ?? null, $msgPwGet ?? null) ?></div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function mudarTab(btn, id) {
      document.querySelectorAll('.perfil-tab').forEach(t => t.classList.remove('activo'));
      document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('activo'));
      btn.classList.add('activo');
      document.getElementById(id).classList.add('activo');
    }
    let estrelasSeleccionadas = 0;
    const starInput = document.getElementById('starInput');
    if (starInput) {
      starInput.addEventListener('click', e => {
        const s = e.target.closest('i'); if (!s) return;
        estrelasSeleccionadas = parseInt(s.dataset.v);
        document.getElementById('av-estrelas').value = estrelasSeleccionadas;
        renderEstrelas();
      });
      starInput.addEventListener('mouseover', e => {
        const s = e.target.closest('i'); if (!s) return;
        const v = parseInt(s.dataset.v);
        starInput.querySelectorAll('i').forEach((i, idx) => {
          i.className = idx < v ? 'bi bi-star-fill' : 'bi bi-star';
          i.style.color = idx < v ? '#6a0dad' : '#333';
        });
      });
      starInput.addEventListener('mouseleave', renderEstrelas);
    }
    function renderEstrelas() {
      if (!starInput) return;
      starInput.querySelectorAll('i').forEach((i, idx) => {
        i.className = idx < estrelasSeleccionadas ? 'bi bi-star-fill' : 'bi bi-star';
        i.style.color = idx < estrelasSeleccionadas ? '#6a0dad' : '#333';
      });
    }
    function verificarForca() {
      const pw = document.getElementById('pw-nova').value;
      const bar = document.getElementById('forca-bar');
      const txt = document.getElementById('forca-txt');
      let score = 0;
      if (pw.length >= 8) score++;
      if (/[A-Z]/.test(pw)) score++;
      if (/[0-9]/.test(pw)) score++;
      if (/[^A-Za-z0-9]/.test(pw)) score++;
      const cores = ['#c0392b','#e67e22','#f1c40f','#27ae60'];
      const labels = ['Fraca','Razoável','Boa','Forte'];
      bar.style.width = (score * 25) + '%';
      bar.style.background = cores[score-1] || '#222';
      txt.textContent = pw.length ? labels[score-1] || '' : '';
      txt.style.color = cores[score-1] || '#555';
    }
  </script>
  <?php if ($alerta48h): ?>
<div id="toast-alerta48h" class="toast-alerta" role="alert" aria-live="assertive">
  <div class="toast-alerta-header">
    <i class="bi bi-alarm-fill me-2"></i>
    <strong>Evento em menos de 48h!</strong>
    <button class="toast-alerta-fechar" onclick="fecharToast()" aria-label="Fechar">&times;</button>
  </div>
  <div class="toast-alerta-body">
    <div class="toast-alerta-nome"><?= htmlspecialchars($alerta48h['name']) ?></div>
    <div class="toast-alerta-meta">
      <i class="bi bi-calendar3 me-1"></i>
      <?= date('j M', strtotime($alerta48h['date_time'])) ?>
      às <?= $alerta48h['hora'] ?>
    </div>
    <div class="toast-alerta-meta">
      <i class="bi bi-geo-alt me-1"></i>
      <?= htmlspecialchars($alerta48h['location']) ?>
    </div>
    <a href="event_detail.php?id=<?= $alerta48h['id'] ?>" class="toast-alerta-link">
      Ver detalhes <i class="bi bi-arrow-right ms-1"></i>
    </a>
  </div>
</div>
<?php endif; ?>
 
<script>
  // Mostra o toast se o utilizador estiver no tab da agenda
  // ou se carregar no botão "A Minha Agenda"
  (function () {
    const toast      = document.getElementById('toast-alerta48h');
    const tabActiva  = '<?= $tabActiva ?>';
 
    // Mostra imediatamente se a agenda já está activa ao carregar a página
    if (toast && tabActiva === 'tab-agenda') {
      setTimeout(() => toast.classList.add('visivel'), 600);
    }
 
    // Mostra quando o utilizador clica no tab da agenda
    document.querySelectorAll('.perfil-tab').forEach(btn => {
      btn.addEventListener('click', function () {
        if (!toast) return;
        // Verifica se o tab clicado é o da agenda
        const id = this.getAttribute('onclick') || '';
        if (id.includes('tab-agenda')) {
          setTimeout(() => toast.classList.add('visivel'), 300);
        } else {
          toast.classList.remove('visivel');
        }
      });
    });
  })();
 
  function fecharToast() {
    const toast = document.getElementById('toast-alerta48h');
    if (toast) toast.classList.remove('visivel');
  }
 
  // Fecha automaticamente ao fim de 8 segundos
  setTimeout(() => {
    const t = document.getElementById('toast-alerta48h');
    if (t) t.classList.remove('visivel');
  }, 8000);
</script>
</body>
</html>