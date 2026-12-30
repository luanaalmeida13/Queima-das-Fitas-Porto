<?php
include '../includes/db.php';
include '../includes/bll_artist.php';

$artistas = getArtistas($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artistas – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<div class="page-header">
  <div class="container">
    <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Porto · 3 a 9 de Maio de 2026</p>
    <h1>Todos os <span>Artistas</span></h1>
    <p class="mt-2"><?= count($artistas) ?> artistas nacionais e internacionais em 7 dias de festival.</p>
  </div>
</div>

<div class="stats-bar">
  <div class="container">
    <?= renderArtistStats($pdo, $artistas) ?>
  </div>
</div>

<div class="filtro-bar">
  <div class="container">
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span style="font-size:0.78rem;color:#666">Filtrar:</span>
      <button class="filtro-btn activo" onclick="filtrar(this,'todos')">Todos</button>
      <button class="filtro-btn" onclick="filtrar(this,'pop')">Pop</button>
      <button class="filtro-btn" onclick="filtrar(this,'rock')">Rock / Metal</button>
      <button class="filtro-btn" onclick="filtrar(this,'electronic')">Eletrónica</button>
      <button class="filtro-btn" onclick="filtrar(this,'pt')">🇵🇹 Portugueses</button>
      <div class="ms-auto">
        <input class="search-input" type="text" placeholder="🔍  Pesquisar artista..." id="searchInput" oninput="pesquisar()">
      </div>
    </div>
  </div>
</div>

<section>
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Alinhamento 2026</h2>
      <span style="font-size:0.8rem;color:#555" id="countLabel"><?= count($artistas) ?> artista<?= count($artistas) != 1 ? 's' : '' ?></span>
    </div>
    <div class="row g-3" id="artistasGrid">
      <?= renderArtistCards($artistas) ?>
    </div>
    <div id="semResultados" class="text-center py-5" style="display:none">
      <i class="bi bi-search" style="font-size:2rem;color:#333"></i>
      <p class="mt-2" style="color:#555;font-size:0.9rem">Nenhum artista encontrado.</p>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let filtroActivo = 'todos';

function filtrar(btn, tipo) {
  document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('activo'));
  btn.classList.add('activo');
  filtroActivo = tipo;
  aplicarFiltros();
}

function pesquisar() { aplicarFiltros(); }

function aplicarFiltros() {
  const termo = document.getElementById('searchInput').value.toLowerCase();
  let n = 0;
  document.querySelectorAll('.artista-col').forEach(col => {
    const g  = col.dataset.genero;
    const p  = col.dataset.pais;
    const nm = col.dataset.nome;
    const passaF =
      filtroActivo === 'todos' ||
      (filtroActivo === 'pop'        && g.includes('pop'))                              ||
      (filtroActivo === 'rock'       && (g.includes('rock') || g.includes('metal')))    ||
      (filtroActivo === 'electronic' && (g.includes('electr') || g.includes('eletró'))) ||
      (filtroActivo === 'pt'         && p === 'pt');
    const passaP = !termo || nm.includes(termo) || g.includes(termo);
    col.style.display = (passaF && passaP) ? '' : 'none';
    if (passaF && passaP) n++;
  });
  document.getElementById('countLabel').textContent = n + ' artista' + (n !== 1 ? 's' : '');
  document.getElementById('semResultados').style.display = n === 0 ? 'block' : 'none';
}
</script>
</body>
</html>