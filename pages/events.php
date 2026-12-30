<?php
require_once '../includes/db.php';
require_once '../includes/bll_event.php';

$porDia    = getEventosPorDia($pdo);
$eventos   = getEventos($pdo);
$contagens = getEventsCount($eventos, $pdo);
$diasFiltro = getDiasFiltro($porDia);

$htmlPrograma  = renderEventosProgramaCompletoV2($porDia);
$htmlFiltrosDia = renderFiltrosDia($diasFiltro);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eventos – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Porto · 3 a 9 de Maio de 2026</p>
      <h1>Todos os <span>Eventos</span></h1>
      <p class="mt-2"><?= $contagens['total'] ?> eventos em 7 dias — concertos, cerimónias e actividades culturais.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col"><div class="stat-num"><?= $contagens['total'] ?></div><div class="stat-lbl">Eventos</div></div>
        <div class="col"><div class="stat-num"><?= $contagens['concertos'] ?></div><div class="stat-lbl">Concertos</div></div>
        <div class="col"><div class="stat-num"><?= $contagens['cerimonias'] ?></div><div class="stat-lbl">Cerimónias</div></div>
        <div class="col"><div class="stat-num"><?= $contagens['culturais'] ?></div><div class="stat-lbl">Culturais</div></div>
        <div class="col"><div class="stat-num" style="color:#f0c040"><i class="bi bi-star-fill" style="font-size:0.85em;color:#f0c040"></i> <?= $contagens['mediaGlobal'] ?></div><div class="stat-lbl">Média Global</div></div>
      </div>
    </div>
</div>

  <!-- Barra de filtros -->
  <div class="filtro-bar">
    <div class="container">

      <!-- Filtro por tipo -->
      <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
        <span style="font-size:0.78rem;color:#666">Tipo:</span>
        <button class="filtro-btn activo" onclick="filtrarTipo(this,'todos')">Todos</button>
        <button class="filtro-btn" onclick="filtrarTipo(this,'concerto')">Concertos</button>
        <button class="filtro-btn" onclick="filtrarTipo(this,'ceremonia')">Cerimónias</button>
        <button class="filtro-btn" onclick="filtrarTipo(this,'cultural')">Culturais</button>
        <div class="ms-auto">
          <input class="search-input" type="text" placeholder="🔍  Pesquisar evento..." id="searchInput" oninput="aplicarFiltros()">
        </div>
      </div>

      <!-- Filtro por dia -->
      <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
        <span style="font-size:0.78rem;color:#666">Dia:</span>
        <?= $htmlFiltrosDia ?>
      </div>

      <!-- Ordenação por rating -->
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:0.78rem;color:#666">Ordenar:</span>
        <button class="filtro-btn activo" onclick="ordenar(this,'data')"><i class="bi bi-calendar3 me-1"></i>Por data</button>
        <button class="filtro-btn" onclick="ordenar(this,'rating')"><i class="bi bi-star-fill me-1"></i>Melhor avaliação</button>
      </div>

    </div>
  </div>

  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2>Programa Completo</h2>
        <span style="font-size:0.8rem;color:#555" id="countLabel"><?= $contagens['total'] ?> eventos</span>
      </div>
      <div id="programaContainer">
        <?= $htmlPrograma ?>
      </div>
      <div id="semResultados" class="text-center py-5" style="display:none">
        <i class="bi bi-calendar-x" style="font-size:2rem;color:#333"></i>
        <p class="mt-2" style="color:#555;font-size:0.9rem">Nenhum evento encontrado.</p>
      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let filtroTipo   = 'todos';
    let filtroDia    = 'todos';
    let ordemActual  = 'data';

    function filtrarTipo(btn, tipo) {
      document.querySelectorAll('.filtro-bar .d-flex:nth-child(1) .filtro-btn').forEach(b => b.classList.remove('activo'));
      btn.classList.add('activo');
      filtroTipo = tipo;
      aplicarFiltros();
    }

    function filtrarDia(btn, dia) {
      document.querySelectorAll('.filtro-bar .d-flex:nth-child(2) .filtro-btn').forEach(b => b.classList.remove('activo'));
      btn.classList.add('activo');
      filtroDia = dia;
      aplicarFiltros();
    }

    function ordenar(btn, modo) {
      document.querySelectorAll('.filtro-bar .d-flex:nth-child(3) .filtro-btn').forEach(b => b.classList.remove('activo'));
      btn.classList.add('activo');
      ordemActual = modo;

      if (modo === 'rating') {
        // Recolhe todos os cards visíveis, ordena por rating e reinsere numa grelha plana
        const container = document.getElementById('programaContainer');
        const cards = [...container.querySelectorAll('.evento-col')];
        cards.sort((a, b) => parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating));

        // Esconde os grupos por dia, mostra numa grelha única
        container.querySelectorAll('.dia-header, .dia-row').forEach(el => el.style.display = 'none');

        let flatRow = document.getElementById('flatRow');
        if (!flatRow) {
          flatRow = document.createElement('div');
          flatRow.id = 'flatRow';
          flatRow.className = 'row g-3';
          container.appendChild(flatRow);
        }
        flatRow.innerHTML = '';
        cards.forEach(c => flatRow.appendChild(c.cloneNode(true)));
        flatRow.style.display = '';
      } else {
        // Volta à vista por dia
        const flatRow = document.getElementById('flatRow');
        if (flatRow) flatRow.style.display = 'none';
        document.querySelectorAll('.dia-header, .dia-row').forEach(el => el.style.display = '');
      }

      aplicarFiltros();
    }

    function aplicarFiltros() {
      const termo = document.getElementById('searchInput').value.toLowerCase();

      // Decide qual o conjunto de cards a filtrar
      const usaFlat = ordemActual === 'rating' && document.getElementById('flatRow');
      const cards = usaFlat
        ? [...document.querySelectorAll('#flatRow .evento-col')]
        : [...document.querySelectorAll('#programaContainer .dia-row .evento-col')];

      let n = 0;
      cards.forEach(ev => {
        const okTipo  = filtroTipo === 'todos' || ev.dataset.tipo === filtroTipo;
        const okDia   = filtroDia  === 'todos' || ev.dataset.dia  === filtroDia;
        const okNome  = !termo || ev.dataset.nome.includes(termo);
        const show    = okTipo && okDia && okNome;
        ev.style.display = show ? '' : 'none';
        if (show) n++;
      });

      // Esconde grupos de dia sem cards visíveis (só na vista normal)
      if (!usaFlat) {
        document.querySelectorAll('.dia-row').forEach(row => {
          const diaHeader = row.previousElementSibling;
          const temVisivel = [...row.querySelectorAll('.evento-col')].some(c => c.style.display !== 'none');
          row.style.display        = temVisivel ? '' : 'none';
          if (diaHeader) diaHeader.style.display = temVisivel ? '' : 'none';
        });
      }

      document.getElementById('countLabel').textContent = n + ' evento' + (n !== 1 ? 's' : '');
      document.getElementById('semResultados').style.display = n === 0 ? 'block' : 'none';
    }
  </script>
</body>
</html>