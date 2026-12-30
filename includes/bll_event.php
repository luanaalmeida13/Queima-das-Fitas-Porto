<?php
include_once 'dal_event.php';

/* Vai buscar todos os eventos para a tabela */
function getAllEventsForTable(PDO $pdo): array {
    return db_getAllEventsForAdmin($pdo);
}

/* Vai buscar todos os eventos ordenados por data */
function getEventos(PDO $pdo): array {
    return db_getEvents($pdo);
}

/* Agrupa eventos por dia (uso interno) */
function agruparEventosPorDia(array $eventos): array {
    $porDia = [];
    foreach ($eventos as $ev) { 
        $dia = date('Y-m-d', strtotime($ev['date_time'])); 
        $porDia[$dia][] = $ev;
    }
    return $porDia;
}

/* Devolve eventos agrupados por dia com todos os campos de apresentação pré-calculados */
function getEventosPorDia(PDO $pdo): array {
    $diasPT = [
        'Sunday' => 'Domingo', 'Monday' => 'Segunda-feira', 'Tuesday' => 'Terça-feira',
        'Wednesday' => 'Quarta-feira', 'Thursday' => 'Quinta-feira',
        'Friday' => 'Sexta-feira', 'Saturday' => 'Sábado',
    ];
    $mesesPT = [
        '01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril',
        '05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto',
        '09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro',
    ];
    $tipoClasse = [
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        'Atividade Cultural'  => 'tipo-cultural',
    ];

    $eventos = db_getEventos($pdo);
    $porDia  = [];

    foreach ($eventos as $ev) {
        $dia = date('Y-m-d', strtotime($ev['date_time']));
        if (!isset($porDia[$dia])) {
            $ts = strtotime($dia);
            $porDia[$dia] = [
                'label_data'   => $diasPT[date('l', $ts)] . ', ' . date('j', $ts) . ' de ' . $mesesPT[date('m', $ts)],
                'count_label'  => '',
                'eventos'      => [],
            ];
        }
        $tipoKey = strtolower(str_replace(['ó','ê','â'], ['o','e','a'], $ev['tipo']));
        $tipoKey = preg_replace('/[^a-z]/', '', $tipoKey);
        if (str_contains($tipoKey, 'cultural'))  $tipoKey = 'cultural';
        if (str_contains($tipoKey, 'cerim'))     $tipoKey = 'ceremonia';
        if (str_contains($tipoKey, 'concerto'))  $tipoKey = 'concerto';

        $ev['tipo_key']   = $tipoKey;
        $ev['classe']     = $tipoClasse[$ev['tipo']] ?? 'tipo-cultural';
        $ev['hora']       = date('H\hi', strtotime($ev['date_time']));
        $ev['nome_lower'] = strtolower($ev['name']);
        $porDia[$dia]['eventos'][] = $ev;
    }

    foreach ($porDia as $dia => &$d) {
        $n = count($d['eventos']);
        $d['count_label'] = $n . ' evento' . ($n !== 1 ? 's' : '');
    }

    return $porDia;
}

/* Vai buscar os tipos de evento */
function getEventTypes(PDO $pdo): array {
    return db_getEventTypes($pdo);
}

/* Vai buscar os dias com eventos */
function getEventDays(PDO $pdo): array {
    return db_getEventDays($pdo);
}

/* Vai buscar todas as barracas */
function getAllTents(PDO $pdo): array {
    return db_getAllTentsSelect($pdo);
}

/* Vai buscar um evento pelo id para edição */
function getEventById(PDO $pdo, int $id): array|false {
    return db_getEventByIdForEdit($pdo, $id);
}

/* Atualiza um evento */
function updateEvent(PDO $pdo, int $id, array $data): void {
    db_updateEvent($pdo, $id, $data);
}

/* Ativa ou desativa um evento */
function setEventState(PDO $pdo, int $id, int $state): void {
    db_setEventState($pdo, $id, $state);
}

/* Cria um novo evento */
function createEvent(PDO $pdo, array $data): int {
    return db_createEvent($pdo, $data);
}

/* Vai buscar os dados completos de um evento para a página de detalhe */
function getEventDetail(PDO $pdo, int $id): array|false { 
    $evento = db_getEventById($pdo, $id);
    if (!$evento) return false;
    $badge_class = 'tipo-cultural';
    if ($evento['event_type_id'] == 2) $badge_class = 'tipo-concerto';
    if ($evento['event_type_id'] == 1) $badge_class = 'tipo-ceremonia';
    $evento['badge_class'] = $badge_class;
    return $evento;
}

/* Vai buscar os artistas do evento e gera as iniciais */
function getEventArtistsWithIniciais(PDO $pdo, int $eventId): array {
    $artistas = db_getEventArtists($pdo, $eventId);
    foreach ($artistas as &$artista) {
        $palavras = explode(' ', $artista['name']);
        $iniciais = '';
        foreach ($palavras as $p) {
            $iniciais .= strtoupper($p[0]);
            if (strlen($iniciais) >= 2) break;
        }
        $artista['iniciais'] = $iniciais;
    }
    return $artistas;
}

/* Vai buscar o rating do evento */
function getEventRating(PDO $pdo, int $eventId): array {
    return db_getEventRating($pdo, $eventId);
}

/* Valida o id e redireciona se inválido */
function validarIdEvento(int $id): void {
    if ($id <= 0) {
        header('Location: manage_events.php');
        exit;
    }
}

/* Valida se o evento existe e redireciona se não existir */
function validarEvento(array|false $evento): void {
    if (!$evento) {
        header('Location: manage_events.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucessoEvento(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Evento atualizado com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErrosEvento(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Gera o HTML da imagem atual do evento */
function renderImagemEvento(array $evento): string {
    if (empty($evento['image'])) return '';
    return '<div class="mb-2">
        <img src="../../' . htmlspecialchars($evento['image']) . '"
             alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
    </div>';
}

/* Gera o HTML das opções de tipos de evento */
function renderOpcoesEventTypes(array $types, int $selectedId): string {
    $html = '<option value="">-- Selecionar --</option>';
    foreach ($types as $type) {
        $selected = $type['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $type['id'] . '" ' . $selected . '>'
               . htmlspecialchars($type['name']) . '</option>';
    }
    return $html;
}

/* Gera o HTML das opções de barracas */
function renderOpcoesTents(array $tents, ?int $selectedId): string {
    $html = '<option value="">-- Nenhuma --</option>';
    foreach ($tents as $tent) {
        $selected = $tent['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $tent['id'] . '" ' . $selected . '>'
               . htmlspecialchars($tent['name']) . '</option>';
    }
    return $html;
}

/* Trata toda a lógica de edição do evento */
function processarEdicaoEvento(PDO $pdo, int $id): array {
    $evento  = getEventById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name          = trim($_POST['name']         ?? '');
        $description   = trim($_POST['description']  ?? '');
        $date_time     = trim($_POST['date_time']     ?? '');
        $location      = trim($_POST['location']      ?? '');
        $event_type_id = (int)($_POST['event_type_id'] ?? 0);
        $tent_id       = ($_POST['tent_id'] ?? '') !== '' ? (int)$_POST['tent_id'] : null;

        if ($name === '')         $errors[] = 'O nome é obrigatório.';
        if ($date_time === '')    $errors[] = 'A data e hora são obrigatórias.';
        if ($location === '')     $errors[] = 'A localização é obrigatória.';
        if ($event_type_id <= 0) $errors[] = 'Seleciona um tipo de evento.';

        $image = $evento['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'event_' . $id . '_' . time() . '.' . $ext;
            $uploadDir = '../../images/events/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/events/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            updateEvent($pdo, $id, [
                'name'          => $name,
                'description'   => $description,
                'date_time'     => date('Y-m-d H:i:s', strtotime($date_time)),
                'location'      => $location,
                'event_type_id' => $event_type_id,
                'tent_id'       => $tent_id,
                'image'         => $image,
            ]);
            $evento  = getEventById($pdo, $id);
            $success = true;
        }
    }

    $datetimeValue = (new DateTime($evento['date_time']))->format('Y-m-d\TH:i');

    return [
        'errors'        => $errors,
        'success'       => $success,
        'evento'        => $evento,
        'datetimeValue' => $datetimeValue,
    ];
}

/* Retorna contagens de eventos por tipo */
function getEventosContagens(array $eventos): array {
    return [
        'total'     => count($eventos),
        'concertos' => count(array_filter($eventos, fn($e) => $e['tipo'] === 'Concerto')),
        'cerimonias'=> count(array_filter($eventos, fn($e) => $e['tipo'] === 'Cerimónia Académica')),
        'culturais' => count(array_filter($eventos, fn($e) => $e['tipo'] === 'Atividade Cultural')),
    ];
}

/* Renderiza o programa completo agrupado por dia */
function renderEventosProgramaCompleto(array $porDia): string {
    ob_start(); ?>
    <?php foreach ($porDia as $dia): ?>
    <div class="dia-header dia-sep">
      <div class="dia-header-data"><?= $dia['label_data'] ?></div>
      <div class="dia-header-info"><?= $dia['count_label'] ?></div>
    </div>
    <div class="d-flex flex-column gap-2 mb-2">
      <?php foreach ($dia['eventos'] as $ev): ?>
      <div class="evento-col" data-tipo="<?= $ev['tipo_key'] ?>" data-nome="<?= htmlspecialchars($ev['nome_lower']) ?>">
        <div class="lista-card lista-card-flex">
          <div class="evento-hora"><?= $ev['hora'] ?></div>
          <span class="evento-tipo <?= $ev['classe'] ?>"><?= htmlspecialchars($ev['tipo']) ?></span>
          <div class="flex-grow-1">
            <div class="card-nome"><?= htmlspecialchars($ev['name']) ?></div>
            <div class="card-sub"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?></div>
          </div>
          <a href="event_detail.php?id=<?= $ev['id'] ?>" class="btn-ver">Ver Detalhes</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <?php return ob_get_clean();
}

/* Renderiza o hero da página de detalhe de evento */
function renderEventDetailHero(array $evento, array $rating): string {
    ob_start(); ?>
    <section class="hero" style="padding:50px 0 40px">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-md-3 text-center">
            <?php if (!empty($evento['image'])): ?>
              <img src="../<?= $evento['image'] ?>" class="artista-avatar-grande-img">
            <?php else: ?>
              <div class="artista-avatar-grande">
                <?php if ($evento['event_type_id'] == 2): ?><i class="bi bi-music-note-beamed"></i>
                <?php elseif ($evento['event_type_id'] == 1): ?><i class="bi bi-mortarboard"></i>
                <?php else: ?><i class="bi bi-star"></i>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
          <div class="col-md-9">
            <span class="evento-tipo <?= $evento['badge_class'] ?>"><?= htmlspecialchars($evento['tipo_nome']) ?></span>
            <h1 style="font-size:2.2rem;font-weight:bold;margin-top:0.5rem"><?= htmlspecialchars($evento['name']) ?></h1>
            <p style="color:#6a0dad;font-size:0.9rem;margin-bottom:0.25rem">
              <i class="bi bi-calendar3 me-1"></i><?= date('d \d\e F \d\e Y · H\hi', strtotime($evento['date_time'])) ?>
            </p>
            <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem">
              <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($evento['location']) ?>
            </p>
            <?php if (!empty($evento['barraca_nome'])): ?>
            <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem">
              <i class="bi bi-house me-1"></i><?= htmlspecialchars($evento['barraca_nome']) ?>
            </p>
            <?php endif; ?>
            <p class="evento-rating mt-2" style="border:none;padding:0">
                <?php if ($rating['total'] > 0): ?>
                    <i class="bi bi-star-fill" style="color:#f5c518"></i>
                    <?= number_format($rating['media'], 1) ?> / 5
                    <span style="color:#666;font-size:0.75rem">(<?= $rating['total'] ?> avaliação<?= $rating['total'] != 1 ? 'ões' : '' ?>)</span>
                <?php else: ?>
                    <i class="bi bi-star" style="color:#666"></i>
                    <span style="color:#666;font-size:0.85rem">Sem avaliações ainda</span>
                <?php endif; ?>
            </p>    
            <p class="mt-3" style="color:#aaa;max-width:600px"><?= htmlspecialchars($evento['description']) ?></p>
          </div>
        </div>
      </div>
    </section>
    <?php return ob_get_clean();
}

function renderEventRatingSection(array $rating): string {
    $media = (float)($rating['media'] ?? 0);
    $total = (int)($rating['total'] ?? 0);

    ob_start(); ?>
    <section style="background:#111;padding:2rem 0;border-top:1px solid #222;">
      <div class="container">
        <h2 style="font-size:1.3rem;margin-bottom:1.25rem">Classificação</h2>
        <div class="d-flex align-items-center gap-4 flex-wrap">

          <div class="text-center" style="min-width:90px">
            <div style="font-size:3rem;font-weight:bold;color:#f5c518;line-height:1">
              <?= $total > 0 ? number_format($media, 1) : '—' ?>
            </div>
            <div style="color:#666;font-size:0.8rem">de 5</div>
          </div>

          <div>
            <?php for ($i = 1; $i <= 5; $i++):
              if ($media >= $i)          $icon = 'bi-star-fill';
              elseif ($media >= $i - .5) $icon = 'bi-star-half';
              else                       $icon = 'bi-star';
            ?>
              <i class="bi <?= $icon ?>" style="font-size:1.6rem;color:#f5c518"></i>
            <?php endfor; ?>
            <div style="color:#666;font-size:0.85rem;margin-top:0.3rem">
              <?= $total ?> avaliação<?= $total != 1 ? 'ões' : '' ?>
            </div>
          </div>

        </div>
      </div>
    </section>
    <?php return ob_get_clean();
}

/* Renderiza a secção de artistas do evento */
function renderEventArtistasSection(array $artistas): string {
    if (empty($artistas)) return '';
    ob_start(); ?>
    <section style="background:#161616;border-top:1px solid #222;border-bottom:1px solid #222">
      <div class="container">
        <h2>Artistas</h2>
        <div class="row g-2">
          <?php foreach ($artistas as $artista): ?>
          <div class="col-md-6 col-lg-4">
            <a href="artist_detail.php?id=<?= $artista['id'] ?>" class="artista-item">
              <?php if (!empty($artista['image'])): ?>
                <img src="../<?= $artista['image'] ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0">
              <?php else: ?>
                <div class="artista-sigla"><?= htmlspecialchars($artista['iniciais']) ?></div>
              <?php endif; ?>
              <div>
                <div class="artista-nome"><?= htmlspecialchars($artista['name']) ?></div>
                <div class="artista-genero"><?= htmlspecialchars($artista['genre']) ?></div>
              </div>
              <span style="margin-left:auto"><i class="bi bi-arrow-right" style="color:#6a0dad"></i></span>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php return ob_get_clean();
}
/* Trata o handler de estado (ativar/desativar) */
function handleEventState(PDO $pdo): void {
    isset($_GET['delete_id'])  && setEventState($pdo, (int)$_GET['delete_id'],  0);
    isset($_GET['restore_id']) && setEventState($pdo, (int)$_GET['restore_id'], 1);
    (isset($_GET['delete_id']) || isset($_GET['restore_id'])) && header('Location: manage_events.php') && exit();
}

/* Traduz o mês de inglês para português */
function traduzirMes(string $label): string {
    return str_replace(
        ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        $label
    );
}

/* Devolve o mapa de tipos de evento para CSS */
function getTypeCssMap(): array {
    return [
        1 => ['class' => 'tipo-ceremonia', 'label' => 'Cerimónia'],
        2 => ['class' => 'tipo-concerto',  'label' => 'Concerto'],
        3 => ['class' => 'tipo-cultural',  'label' => 'Cultural'],
    ];
}

/* Gera o HTML das opções de tipos para o select do filtro */
function renderOpcoesEventTypesFiltro(array $types): string {
    $html = '<option value="">Todos os tipos</option>';
    foreach ($types as $type) {
        $html .= '<option value="' . $type['id'] . '">'
               . htmlspecialchars($type['name']) . '</option>';
    }
    return $html;
}

/* Gera o HTML das opções de dias para o select do filtro */
function renderOpcoesDias(array $days): string {
    $html = '<option value="">Todos os dias</option>';
    foreach ($days as $day) {
        $label = traduzirMes(date('j M', strtotime($day['day'])));
        $html .= '<option value="' . $label . '">' . $label . '</option>';
    }
    return $html;
}

/* Gera o HTML do badge de estado do evento */
function renderEventStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>';
}

/* Gera o HTML dos botões de ação do evento */
function renderEventActions(array $ev): string {
    $toggle = $ev['state']
        ? '<a href="manage_events.php?delete_id='  . $ev['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_events.php?restore_id=' . $ev['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="../event_detail.php?id=' . $ev['id'] . '" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
        <a href="edit_event.php?id='      . $ev['id'] . '" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela de eventos */
function renderEventRows(array $events): string {
    $typeCssMap = getTypeCssMap();
    $html       = '';
    foreach ($events as $ev) {
        $dt       = new DateTime($ev['date_time']);
        $dayLabel = traduzirMes($dt->format('j M'));
        $hour     = $dt->format('H\hi');
        $typeId   = (int)$ev['event_type_id'];
        $css      = $typeCssMap[$typeId] ?? ['class' => 'tipo-cultural', 'label' => $ev['type_name']];
        $rating   = $ev['avg_rating'] > 0 ? $ev['avg_rating'] : '—';
        $html    .= '
        <tr data-type="' . $typeId   . '" data-day="' . $dayLabel . '">
          <td><span class="evento-tipo ' . $css['class'] . '">' . $css['label'] . '</span></td>
          <td><span class="tbl-name">'   . htmlspecialchars($ev['name'])     . '</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>' . $dayLabel . ' · ' . $hour . '</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>'  . htmlspecialchars($ev['location']) . '</span></td>
          <td>' . renderEventStateBadge($ev['state']) . '</td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> ' . $rating . '</span></td>
          <td class="tbl-actions">' . renderEventActions($ev) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé da tabela com o total de eventos */
function renderEventCount(array $events): string {
    $total = count($events);
    return $total . ' evento' . ($total != 1 ? 's' : '');
}

/* Gera o HTML das opções de tipos para o formulário de criação */
function renderOpcoesEventTypesNew(array $types): string {
    $html = '<option value="">-- Selecionar --</option>';
    $selected = (int) ($_POST['event_type_id'] ?? 0);
    foreach ($types as $type) {
        $sel   = $type['id'] == $selected ? 'selected' : '';
        $html .= '<option value="' . $type['id'] . '" ' . $sel . '>'
               . htmlspecialchars($type['name']) . '</option>';
    }
    return $html;
}

/* Gera o HTML das opções de barracas para o formulário de criação */
function renderOpcoesTentsNew(array $tents): string {
    $html = '<option value="">-- Nenhuma --</option>';
    $selected = (int) ($_POST['tent_id'] ?? 0);
    foreach ($tents as $tent) {
        $sel   = $tent['id'] == $selected ? 'selected' : '';
        $html .= '<option value="' . $tent['id'] . '" ' . $sel . '>'
               . htmlspecialchars($tent['name']) . '</option>';
    }
    return $html;
}

/* Gera o HTML do feedback de sucesso para criação */
function renderSucessoCriacaoEvento(): string {
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Evento criado com sucesso.
        <a href="manage_events.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
    </div>';
}

/* Renderiza a grelha de próximos eventos para a homepage */
function renderEventosHome(array $eventos, int $limite = 3): string {
    $tipoClasse = [
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        'Atividade Cultural'  => 'tipo-cultural',
    ];
    $tipoLabel = [
        'Concerto'            => 'Concerto',
        'Cerimónia Académica' => 'Cerimónia',
        'Atividade Cultural'  => 'Cultural',
    ];

    $html = '<div class="row g-3">';
    foreach (array_slice($eventos, 0, $limite) as $ev) {
        $classe = $tipoClasse[$ev['tipo']] ?? 'tipo-cultural';
        $label  = $tipoLabel[$ev['tipo']]  ?? $ev['tipo'];
        $data   = date('j M', strtotime($ev['date_time']));
        $hora   = date('H\hi', strtotime($ev['date_time']));
        $id     = (int) $ev['id'];

        $html .= '
        <div class="col-md-4">
          <a href="pages/event_detail.php?id=' . $id . '" class="evento-card">
            <span class="evento-tipo ' . $classe . '">' . $label . '</span>
            <div class="evento-data"><i class="bi bi-calendar3 me-1"></i>' . $data . ' · ' . $hora . '</div>
            <div class="evento-nome">' . htmlspecialchars($ev['name']) . '</div>
            <div class="evento-local"><i class="bi bi-geo-alt me-1"></i>' . htmlspecialchars($ev['location']) . '</div>
          </a>
        </div>';
    }
    $html .= '</div>';
    return $html;
}

/* Trata toda a lógica de criação de um novo evento */
function processarCriacaoEvento(PDO $pdo): array {
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name          = trim($_POST['name']          ?? '');
        $description   = trim($_POST['description']   ?? '');
        $date_time     = trim($_POST['date_time']      ?? '');
        $location      = trim($_POST['location']       ?? '');
        $event_type_id = (int) ($_POST['event_type_id'] ?? 0);
        $tent_id       = ($_POST['tent_id'] ?? '') !== '' ? (int) $_POST['tent_id'] : null;

        if ($name === '')        $errors[] = 'O nome é obrigatório.';
        if ($date_time === '')   $errors[] = 'A data e hora são obrigatórias.';
        if ($location === '')    $errors[] = 'A localização é obrigatória.';
        if ($event_type_id <= 0) $errors[] = 'Seleciona um tipo de evento.';

        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'event_' . time() . '.' . $ext;
            $uploadDir = '../../images/events/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/events/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            createEvent($pdo, [
                'name'          => $name,
                'description'   => $description,
                'date_time'     => date('Y-m-d H:i:s', strtotime($date_time)),
                'location'      => $location,
                'event_type_id' => $event_type_id,
                'tent_id'       => $tent_id,
                'image'         => $image,
            ]);
            $success = true;
        }
    }

    return ['errors' => $errors, 'success' => $success];
}
/* Devolve os dias distintos com eventos para os botões de filtro */
function getDiasFiltro(array $porDia): array {
    $diasPT = [
        'Sunday'=>'Dom','Monday'=>'Seg','Tuesday'=>'Ter',
        'Wednesday'=>'Qua','Thursday'=>'Qui','Friday'=>'Sex','Saturday'=>'Sáb',
    ];
    $result = [];
    foreach ($porDia as $dia => $d) {
        $ts = strtotime($dia);
        $result[] = [
            'valor'  => $dia,
            'label'  => $diasPT[date('l', $ts)] . ' ' . date('j/m', $ts),
        ];
    }
    return $result;
}

/* Gera os botões de filtro por dia */
function renderFiltrosDia(array $diasFiltro): string {
    $html = '<button class="filtro-btn" onclick="filtrarDia(this,\'todos\')">Todos os dias</button>';
    foreach ($diasFiltro as $d) {
        $html .= '<button class="filtro-btn" onclick="filtrarDia(this,\'' . $d['valor'] . '\')">'
               . $d['label'] . '</button>';
    }
    return $html;
}

/* Gera o HTML do programa completo com atributos para filtro por dia e rating */
function renderEventosProgramaCompletoV2(array $porDia): string {
    $html = '';
    foreach ($porDia as $dia => $d) {
        $html .= '
        <div class="dia-header" data-dia="' . $dia . '">
          <span>' . $d['label_data'] . '</span>
          <span class="dia-count">' . $d['count_label'] . '</span>
        </div>
        <div class="row g-3 mb-4 dia-row" data-dia="' . $dia . '">';

        foreach ($d['eventos'] as $ev) {
            $rating     = $ev['avg_rating'] ?? 0;
            if ($rating > 0) {
                $stars = '';
                for ($i = 1; $i <= 5; $i++) {
                    if ($rating >= $i)          $icon = 'bi-star-fill';
                    elseif ($rating >= $i - .5) $icon = 'bi-star-half';
                    else                        $icon = 'bi-star';
                    $stars .= '<i class="bi ' . $icon . '" style="color:#f5c518"></i>';
                }
                $ratingDisp = '<div class="evento-rating">' . $stars . ' ' . number_format((float)$rating, 1) . '</div>';
            } else {
                $ratingDisp = '';
            }

            $html .= '
            <div class="col-md-4 evento-col"
                 data-tipo="'   . $ev['tipo_key']   . '"
                 data-nome="'   . $ev['nome_lower']  . '"
                 data-dia="'    . $dia               . '"
                 data-rating="' . (float)$rating      . '">
              <a href="event_detail.php?id=' . $ev['id'] . '" class="evento-card">
                <span class="evento-tipo ' . $ev['classe'] . '">' . htmlspecialchars($ev['tipo']) . '</span>
                <div class="evento-data"><i class="bi bi-calendar3 me-1"></i>' . $ev['hora'] . '</div>
                <div class="evento-nome">' . htmlspecialchars($ev['name']) . '</div>
                <div class="evento-local"><i class="bi bi-geo-alt me-1"></i>' . htmlspecialchars($ev['location']) . '</div>
                ' . $ratingDisp . '
              </a>
            </div>';
        }
        $html .= '</div>';
    }
    return $html;
}

/* Devolve contagens por tipo para a stats bar */
function getEventsCount(array $eventos, PDO $pdo): array {
    $total      = count($eventos);
    $concertos  = count(array_filter($eventos, fn($e) => str_contains(strtolower($e['tipo']), 'concerto')));
    $cerimonias = count(array_filter($eventos, fn($e) => str_contains(strtolower($e['tipo']), 'cerim')));
    $culturais  = count(array_filter($eventos, fn($e) => str_contains(strtolower($e['tipo']), 'cultural')));

    $mediaGlobal = db_getGlobalAvgRating($pdo); // <-- só esta linha calcula a média

    return compact('total', 'concertos', 'cerimonias', 'culturais', 'mediaGlobal');
}
?>