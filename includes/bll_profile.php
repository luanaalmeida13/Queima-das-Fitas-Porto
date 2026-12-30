<?php
include_once 'db.php';
include_once 'dal_profile.php';

/* helpers internos */
function _tipoClasse(string $tipo): string { // mapeia tipo de evento para classe CSS
    return match($tipo) {
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        default               => 'tipo-cultural',
    };
}

function _mesesPT(): array {
    return ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun',
            '07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];
}

/* Vai buscar os dados do utilizador com iniciais e nome dividido */
function getPerfilUser(int $uid): array|false {
    global $pdo;
    $user = db_getUserProfile($pdo, $uid);
    if (!$user) return false;
    $partes            = explode(' ', $user['name'], 2); // divide o nome em nome próprio e apelido
    $user['nome_proprio'] = $partes[0] ?? '';
    $user['apelido']      = $partes[1] ?? '';
    $user['iniciais']     = substr(
        implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $user['name']))), 0, 2 
    );
    return $user;
}

/* Atualiza as informações pessoais do perfil */
function atualizarPerfil(int $uid, string $nome, string $apelido, string $email, string $bio, mixed $facultyId): void {
    global $pdo;

    $profilePic = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $ext       = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $newName   = 'user_' . $uid . '_' . time() . '.' . $ext;
        $uploadDir = '../images/profiles/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadDir . $newName)) {
            $profilePic = 'images/profiles/' . $newName;
        }
    }

    db_updateUserProfile($pdo, $uid, trim($nome . ' ' . $apelido), trim($email), trim($bio), $facultyId ?: null, $profilePic);
}

/* Altera a palavra-passe — retorna ['ok'|'erro', mensagem] */
function alterarPassword(int $uid, string $pwAtual, string $pwNova, string $pwConf): array {
    global $pdo;
    $hash = db_getUserPassword($pdo, $uid);

    if (!password_verify($pwAtual, $hash)) {
        return ['erro', 'A password atual está incorreta.'];
    }
    if ($pwNova !== $pwConf) {
        return ['erro', 'As novas passwords não coincidem.'];
    }
    if (strlen($pwNova) < 6) {
        return ['erro', 'A nova password deve ter pelo menos 6 caracteres.'];
    }

    $novoHash = password_hash($pwNova, PASSWORD_DEFAULT);
    db_updateUserPassword($pdo, $uid, $novoHash);
    return ['ok', 'Password alterada com sucesso.'];
}


/* Vai buscar a agenda com campos de apresentação pré-calculados */
function getAgendaUser(int $uid): array {
    global $pdo;
    $agora = new DateTime();
    $meses = _mesesPT();
    $items = db_getUserAgenda($pdo, $uid);
    foreach ($items as &$ev) {
        $dt          = new DateTime($ev['date_time']);
        $diff        = $dt->diff($agora);
        $horas       = $diff->h + ($diff->days * 24);
        $ev['e48h']  = $horas <= 48 && $dt > $agora;
        $ev['classe'] = _tipoClasse($ev['tipo']);
        $ev['dia']   = date('d', strtotime($ev['date_time']));
        $ev['mes']   = $meses[date('m', strtotime($ev['date_time']))];
        $ev['hora']  = date('H\hi', strtotime($ev['date_time']));
    }
    return $items;
}

/* Remove um evento da agenda */
function removerDaAgenda(int $uid, int $eventId): void {
    global $pdo;
    db_removeFromAgenda($pdo, $uid, $eventId);
}

/* Vai buscar o próximo evento futuro da agenda */
function getProximoEvento(array $agenda): array|null {
    $agora = new DateTime();
    foreach ($agenda as $ev) {
        if (new DateTime($ev['date_time']) > $agora) return $ev;
    }
    return null;
}

/* Vai buscar o primeiro evento nas próximas 48 horas */
function getAlerta48h(array $agenda): array|null {
    $agora = new DateTime();
    foreach ($agenda as $ev) {
        $dt    = new DateTime($ev['date_time']);
        $diff  = $dt->diff($agora); 
        $horas = $diff->h + ($diff->days * 24);
        if ($horas <= 48 && $dt > $agora) return $ev;
    }
    return null;
}

/* Retorna contagens por tipo de evento na agenda */
function getContagensAgenda(array $agenda): array {
    $contagens = ['Concerto' => 0, 'Cerimónia Académica' => 0, 'Atividade Cultural' => 0];
    foreach ($agenda as $ev) {
        $contagens[$ev['tipo']] = ($contagens[$ev['tipo']] ?? 0) + 1;
    }
    return $contagens;
}

/* Vai buscar as avaliações de eventos com campos pré-calculados */
function getAvaliacoesEventos(int $uid): array {
    global $pdo;
    $items = db_getUserEventRatings($pdo, $uid);
    foreach ($items as &$av) {
        $av['classe']   = _tipoClasse($av['tipo']);
        $av['data_fmt'] = date('j M Y', strtotime($av['date_time']));
    }
    return $items;
}

/* Apaga uma avaliação de evento */
function apagarAvaliacaoEvento(int $uid, int $eventId): void {
    global $pdo;
    db_deleteUserEventRating($pdo, $uid, $eventId);
}

/* Vai buscar as avaliações de barracas com campos pré-calculados */
function getAvaliacoesBarracas(int $uid): array {
    global $pdo;
    $items = db_getUserTentRatings($pdo, $uid);
    foreach ($items as &$av) {
        $av['data_fmt'] = date('j M Y', strtotime($av['created_at']));
    }
    return $items;
}

/* Apaga uma avaliação de barraca */
function apagarAvaliacaoBarraca(int $uid, int $tentId): void {
    global $pdo;
    db_deleteUserTentRating($pdo, $uid, $tentId);
}

/* Submete uma avaliação de evento ou barraca */
function submeterAvaliacao(int $uid, string $tipo, int $itemId, int $score, ?string $comentario): void {
    global $pdo;
    $score = max(1, min(5, $score));
    if ($tipo === 'evento') {
        db_upsertEventRating($pdo, $uid, $itemId, $score, $comentario ?: null);
    } else {
        db_upsertTentRating($pdo, $uid, $itemId, $score, $comentario ?: null);
    }
}

/* Retorna estatísticas das avaliações do utilizador */
function getEstatisticasAvaliacoes(array $avEventos, array $avBarracas): array {
    $total = count($avEventos) + count($avBarracas);
    $soma  = array_sum(array_column($avEventos, 'score')) + array_sum(array_column($avBarracas, 'score'));
    return [
        'total' => $total,
        'media' => $total > 0 ? round($soma / $total, 1) : 0,
    ];
}

/* Gera o HTML das estrelas de avaliação */
function renderEstrelas(int $score): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $score
            ? '<i class="bi bi-star-fill star-fill"></i>'
            : '<i class="bi bi-star star-empty"></i>';
    }
    return $html;
}

/* ── Listas para formulários ── */
function getFaculdades(): array    { global $pdo; return db_getProfileFaculties($pdo); }
function getTodosEventos(): array  { global $pdo; return db_getProfileEventList($pdo); }
function getTodasBarracas(): array { global $pdo; return db_getProfileTentList($pdo); }

/* Renderiza o tab de perfil */
function renderTabPerfil(array $user, array $faculdades, array $avEventos, array $avBarracas, ?string $msgPerfil): string {
    $stats = getEstatisticasAvaliacoes($avEventos, $avBarracas);
    ob_start(); ?>
    <?php if ($msgPerfil): ?>
    <div class="alerta-sucesso mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msgPerfil) ?></div>
    <?php endif; ?>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="painel text-center">
          <?php if (!empty($user['profile_pic'])): ?>
            <img src="../<?= htmlspecialchars($user['profile_pic']) ?>"
                 alt="Foto de perfil"
                 style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #6a0dad;margin:0 auto 1rem auto;display:block">
          <?php else: ?>
            <div class="avatar-grande mx-auto mb-3"><?= $user['iniciais'] ?></div>
          <?php endif; ?>
          <div class="fw-bold mb-1" style="font-size:1.05rem"><?= htmlspecialchars($user['name']) ?></div>
          <div class="mb-2" style="font-size:0.8rem;color:#888"><?= htmlspecialchars($user['email']) ?></div>
          <span class="role-badge"><?= htmlspecialchars($user['role_name']) ?></span>
          <hr style="border-color:#222;margin:1.2rem 0">
          <div class="row g-3">
            <div class="col-6 mini-stat"><div class="mini-num"><?= $user['n_agenda'] ?></div><div class="mini-lbl">Eventos</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= $stats['total'] ?></div><div class="mini-lbl">Avaliações</div></div>
          </div>
          <hr style="border-color:#222;margin:1.2rem 0">
          <div style="font-size:0.75rem;color:#555"><i class="bi bi-building me-1"></i><?= htmlspecialchars($user['fac_name'] ?? 'Sem faculdade') ?></div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="painel">
          <div class="painel-titulo">Informações Pessoais</div>
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="acao" value="perfil">
            <div class="row g-3">
              <div class="col-sm-6">
                <div class="form-label-q">Nome próprio</div>
                <input class="form-control-q" type="text" name="nome" value="<?= htmlspecialchars($user['nome_proprio']) ?>" required>
              </div>
              <div class="col-sm-6">
                <div class="form-label-q">Apelido</div>
                <input class="form-control-q" type="text" name="apelido" value="<?= htmlspecialchars($user['apelido']) ?>">
              </div>
              <div class="col-sm-6">
                <div class="form-label-q">E-mail</div>
                <input class="form-control-q" type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
              </div>
              <div class="col-sm-6">
                <div class="form-label-q">ID de utilizador</div>
                <input class="form-control-q" type="text" value="#<?= $user['id'] ?>" disabled>
              </div>
              <div class="col-12">
                <div class="form-label-q">Foto de Perfil</div>
                <?php if (!empty($user['profile_pic'])): ?>
                <div class="mb-2">
                  <img src="../<?= htmlspecialchars($user['profile_pic']) ?>"
                       style="height:50px;border-radius:50%;border:2px solid #6a0dad;object-fit:cover">
                </div>
                <?php endif; ?>
                <input class="form-control-q" type="file" name="profile_pic" accept="image/*">
              </div>
              <div class="col-12">
                <div class="form-label-q">Faculdade</div>
                <select class="form-control-q" name="faculty_id">
                  <option value="">— Sem faculdade —</option>
                  <?php foreach ($faculdades as $f): ?>
                  <option value="<?= $f['id'] ?>" <?= $user['faculty_id']==$f['id']?'selected':'' ?>>
                    <?= htmlspecialchars($f['name']) ?> (<?= $f['acronym'] ?>)
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <div class="form-label-q">Bio (opcional)</div>
                <textarea class="form-control-q" rows="3" name="bio" placeholder="Escreve algo sobre ti..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
              </div>
            </div>
            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn-roxo"><i class="bi bi-check-lg me-1"></i>Guardar Alterações</button>
              <a href="profile.php" class="btn-outline" style="text-decoration:none">Cancelar</a>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}

/* Adiciona um evento à agenda */
function adicionarAgenda(int $uid, int $eventId): void {
    global $pdo;
    db_addToAgenda($pdo, $uid, $eventId);
}

/* Verifica se evento já está na agenda */
function isInAgenda(int $uid, int $eventId): bool {
    global $pdo;
    return db_isInAgenda($pdo, $uid, $eventId);
}

/* Vai buscar eventos agrupados por tipo para o formulário da agenda */
function getEventosPorTipo(): array {
    global $pdo;
    $stmt = $pdo->query("
        SELECT e.id, e.name, e.date_time, e.location, et.name AS tipo, et.id AS tipo_id
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        WHERE e.state = 1
        ORDER BY et.name, e.date_time
    ");
    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $agrupados = [];
    foreach ($eventos as $ev) {
        $agrupados[$ev['tipo']][] = $ev;
    }
    return $agrupados;
}

/* Renderiza o tab de agenda */
function renderTabAgenda(array $agenda, array $contagens, ?array $proxEvento, ?array $alerta48h): string {
    $eventosPorTipo = getEventosPorTipo();
    $tipoClasse = [
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        'Atividade Cultural'  => 'tipo-cultural',
    ];
    ob_start(); ?>
    <?php if ($alerta48h): ?>
    <div class="alerta-48h mb-4">
      <i class="bi bi-alarm me-2"></i><strong>Evento nas próximas 48 horas!</strong>
      O <strong><?= htmlspecialchars($alerta48h['name']) ?></strong> começa em breve ·
      <?= date('j M', strtotime($alerta48h['date_time'])) ?> às <?= $alerta48h['hora'] ?> ·
      <?= htmlspecialchars($alerta48h['location']) ?>
    </div>
    <?php endif; ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="painel">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="painel-titulo mb-0">Eventos Seleccionados</div>
          </div>
          <?php if (empty($agenda)): ?>
          <div class="text-center py-4">
            <i class="bi bi-calendar-x" style="font-size:2rem;color:#333"></i>
            <p class="mt-2" style="color:#555;font-size:0.85rem">A tua agenda está vazia. Adiciona eventos ao lado!</p>
          </div>
          <?php else: ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($agenda as $ev): ?>
            <div class="agenda-item">
              <div class="agenda-data">
                <div class="agenda-dia"><?= $ev['dia'] ?></div>
                <div class="agenda-mes"><?= $ev['mes'] ?></div>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2">
                  <div class="agenda-nome"><?= htmlspecialchars($ev['name']) ?></div>
                  <?php if ($ev['e48h']): ?><span class="agenda-alerta"><i class="bi bi-alarm me-1"></i>&lt; 48h</span><?php endif; ?>
                </div>
                <div class="agenda-meta">
                  <i class="bi bi-clock me-1"></i><?= $ev['hora'] ?> ·
                  <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?>
                </div>
                <div class="mt-1"><span class="evento-tipo <?= $ev['classe'] ?>"><?= htmlspecialchars($ev['tipo']) ?></span></div>
              </div>
              <form method="POST" style="display:inline">
                <input type="hidden" name="acao" value="remover_agenda">
                <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                <button type="submit" class="btn-perigo" onclick="return confirm('Remover este evento da agenda?')"><i class="bi bi-trash"></i></button>
              </form>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-4">
        <!-- Formulário para adicionar à agenda -->
        <div class="painel mb-3">
          <div class="painel-titulo">Adicionar à Agenda</div>
          <form method="POST" id="form-agenda">
            <input type="hidden" name="acao" value="adicionar_agenda">
            <div class="mb-3">
              <div class="form-label-q">Tipo de Evento</div>
              <select class="form-control-q" name="tipo_evento" id="sel-tipo" onchange="filtrarEventos()">
                <option value="">— Selecionar tipo —</option>
                <?php foreach (array_keys($eventosPorTipo) as $tipo): ?>
                <option value="<?= htmlspecialchars($tipo) ?>"><?= htmlspecialchars($tipo) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <div class="form-label-q">Evento</div>
              <select class="form-control-q" name="event_id" id="sel-evento" onchange="mostrarInfoEvento()">
                <option value="">— Selecionar evento —</option>
                <?php foreach ($eventosPorTipo as $tipo => $eventos): ?>
                  <?php foreach ($eventos as $ev): ?>
                  <option value="<?= $ev['id'] ?>"
                          data-tipo="<?= htmlspecialchars($tipo) ?>"
                          data-data="<?= date('j M', strtotime($ev['date_time'])) ?>"
                          data-hora="<?= date('H\hi', strtotime($ev['date_time'])) ?>"
                          data-local="<?= htmlspecialchars($ev['location']) ?>"
                          data-classe="<?= $tipoClasse[$tipo] ?? 'tipo-cultural' ?>">
                    <?= htmlspecialchars($ev['name']) ?>
                  </option>
                  <?php endforeach; ?>
                <?php endforeach; ?>
              </select>
            </div>
            <!-- Info do evento seleccionado -->
            <div id="info-evento" style="display:none;background:#111;border:1px solid #222;border-radius:6px;padding:0.75rem;margin-bottom:1rem;font-size:0.8rem">
              <div id="info-tipo" class="mb-1"></div>
              <div style="color:#ccc"><i class="bi bi-calendar3 me-1"></i><span id="info-data"></span> · <i class="bi bi-clock me-1"></i><span id="info-hora"></span></div>
              <div style="color:#888;margin-top:0.25rem"><i class="bi bi-geo-alt me-1"></i><span id="info-local"></span></div>
            </div>
            <button type="submit" class="btn-roxo w-100"><i class="bi bi-calendar-plus me-1"></i>Adicionar à Agenda</button>
          </form>
        </div>
        <!-- Resumo e próximo evento -->
        <div class="painel mb-3">
          <div class="painel-titulo">Resumo da Agenda</div>
          <div class="row g-3 text-center">
            <div class="col-6 mini-stat"><div class="mini-num"><?= count($agenda) ?></div><div class="mini-lbl">Eventos</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= $contagens['Concerto'] ?></div><div class="mini-lbl">Concertos</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= $contagens['Cerimónia Académica'] ?></div><div class="mini-lbl">Cerimónias</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= $contagens['Atividade Cultural'] ?></div><div class="mini-lbl">Cultural</div></div>
          </div>
        </div>
        <?php if ($proxEvento): ?>
        <div class="painel">
          <div class="painel-titulo">Próximo Evento</div>
          <div style="font-size:0.88rem;font-weight:bold;margin-bottom:0.25rem"><?= htmlspecialchars($proxEvento['name']) ?></div>
          <div style="font-size:0.75rem;color:#888"><i class="bi bi-calendar3 me-1"></i><?= date('j M', strtotime($proxEvento['date_time'])) ?> às <?= $proxEvento['hora'] ?></div>
          <div style="font-size:0.75rem;color:#888"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($proxEvento['location']) ?></div>
          <a href="event_detail.php?id=<?= $proxEvento['id'] ?>" style="font-size:0.78rem;color:#6a0dad;text-decoration:none;display:inline-block;margin-top:0.6rem">Ver detalhes →</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <script>
    const eventosPorTipo = <?= json_encode($eventosPorTipo) ?>;

    function filtrarEventos() {
      const tipo      = document.getElementById('sel-tipo').value;
      const selEvento = document.getElementById('sel-evento');
      const opts      = selEvento.querySelectorAll('option');
      opts.forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!tipo || opt.dataset.tipo === tipo) ? '' : 'none';
      });
      selEvento.value = '';
      document.getElementById('info-evento').style.display = 'none';
    }

    function mostrarInfoEvento() {
      const sel  = document.getElementById('sel-evento');
      const opt  = sel.options[sel.selectedIndex];
      const info = document.getElementById('info-evento');
      if (!opt.value) { info.style.display = 'none'; return; }
      document.getElementById('info-tipo').innerHTML  = '<span class="evento-tipo ' + opt.dataset.classe + '">' + opt.dataset.tipo + '</span>';
      document.getElementById('info-data').textContent = opt.dataset.data;
      document.getElementById('info-hora').textContent = opt.dataset.hora;
      document.getElementById('info-local').textContent = opt.dataset.local;
      info.style.display = 'block';
    }
    </script>
    <?php return ob_get_clean();
}

/* Renderiza o tab de avaliações */
function renderTabAvaliacoes(array $avEventos, array $avBarracas, array $stats, array $lista, string $avTipo): string {
    ob_start(); ?>
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="painel">
          <div class="painel-titulo">As Minhas Avaliações</div>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($avEventos as $av): ?>
            <div class="rating-item">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="rating-nome"><?= htmlspecialchars($av['ev_name']) ?></div>
                  <div class="rating-tipo"><span class="evento-tipo <?= $av['classe'] ?>"><?= $av['tipo'] ?></span> · <?= $av['data_fmt'] ?></div>
                </div>
                <div class="d-flex gap-1"><?= renderEstrelas($av['score']) ?></div>
              </div>
              <?php if ($av['comment']): ?>
              <div class="rating-comentario"><?= htmlspecialchars($av['comment']) ?></div>
              <?php endif; ?>
              <form method="POST" class="mt-2" style="display:inline">
                <input type="hidden" name="acao" value="apagar_av_evento">
                <input type="hidden" name="event_id" value="<?= $av['event_id'] ?>">
                <button class="btn-perigo" onclick="return confirm('Apagar esta avaliação?')"><i class="bi bi-trash me-1"></i>Apagar</button>
              </form>
            </div>
            <?php endforeach; ?>
            <?php foreach ($avBarracas as $av): ?>
            <div class="rating-item">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="rating-nome"><?= htmlspecialchars($av['tent_name']) ?></div>
                  <div class="rating-tipo"><span class="evento-tipo tipo-cultural">Barraca</span> · <?= $av['data_fmt'] ?></div>
                </div>
                <div class="d-flex gap-1"><?= renderEstrelas($av['score']) ?></div>
              </div>
              <?php if ($av['comment']): ?>
              <div class="rating-comentario"><?= htmlspecialchars($av['comment']) ?></div>
              <?php endif; ?>
              <form method="POST" class="mt-2" style="display:inline">
                <input type="hidden" name="acao" value="apagar_av_barraca">
                <input type="hidden" name="tent_id" value="<?= $av['tent_id'] ?>">
                <button class="btn-perigo" onclick="return confirm('Apagar esta avaliação?')"><i class="bi bi-trash me-1"></i>Apagar</button>
              </form>
            </div>
            <?php endforeach; ?>
            <?php if (empty($avEventos) && empty($avBarracas)): ?>
            <p style="color:#555;font-size:0.85rem">Ainda não fizeste nenhuma avaliação.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="painel mb-3">
          <div class="painel-titulo">Nova Avaliação</div>
          <form method="POST">
            <input type="hidden" name="acao" value="avaliar">
            <div class="mb-3">
              <div class="form-label-q">Tipo</div>
                <select class="form-control-q" name="tipo" onchange="window.location='profile.php?tab=tab-avaliacoes&av_tipo='+this.value">
                <option value="evento"  <?= $avTipo==='evento' ?'selected':'' ?>>Evento</option>
                <option value="barraca" <?= $avTipo==='barraca'?'selected':'' ?>>Barraca</option>
              </select>
            </div>
            <div class="mb-3">
              <div class="form-label-q">Seleccionar</div>
              <select class="form-control-q" name="item_id">
                <?php foreach ($lista as $item): ?>
                <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <div class="form-label-q">Classificação</div>
              <div class="star-input" id="starInput">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="bi bi-star" data-v="<?= $i ?>"></i>
                <?php endfor; ?>
              </div>
              <input type="hidden" name="estrelas" id="av-estrelas" value="0">
            </div>
            <div class="mb-3">
              <div class="form-label-q">Comentário (opcional)</div>
              <textarea class="form-control-q" rows="3" name="comentario" placeholder="Partilha a tua experiência..."></textarea>
            </div>
            <button type="submit" class="btn-roxo w-100"><i class="bi bi-send me-1"></i>Publicar Avaliação</button>
          </form>
        </div>
        <div class="painel">
          <div class="painel-titulo">Estatísticas Pessoais</div>
          <div class="row g-3 text-center">
            <div class="col-6 mini-stat"><div class="mini-num"><?= $stats['total'] ?></div><div class="mini-lbl">Avaliações</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= $stats['media'] ?></div><div class="mini-lbl">Média Dada</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= count($avEventos) ?></div><div class="mini-lbl">Eventos Avaliados</div></div>
            <div class="col-6 mini-stat"><div class="mini-num"><?= count($avBarracas) ?></div><div class="mini-lbl">Barracas Avaliadas</div></div>
          </div>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}

/* Renderiza o tab de segurança */
function renderTabSeguranca(?array $msgPw, ?string $msgPwGet = null): string {
    ob_start(); ?>
    <div class="row g-4 justify-content-center">
      <div class="col-lg-5">
        <div class="painel">
          <div class="painel-titulo">Alterar Palavra-passe</div>
          <?php if ($msgPwGet === 'ok'): ?>
          <div class="alerta-sucesso mb-3"><i class="bi bi-check-circle me-1"></i>Palavra-passe atualizada com sucesso.</div>
          <?php elseif ($msgPw): ?>
          <div class="<?= $msgPw[0]==='ok' ? 'alerta-sucesso' : 'alerta-erro' ?> mb-3">
            <?= htmlspecialchars($msgPw[1]) ?>
          </div>
          <?php endif; ?>
          <form method="POST">
            <input type="hidden" name="acao" value="password">
            <div class="mb-3">
              <div class="form-label-q">Palavra-passe atual</div>
              <input class="form-control-q" type="password" name="pw_atual" placeholder="••••••••" required>
            </div>
            <div class="mb-3">
              <div class="form-label-q">Nova palavra-passe</div>
              <input class="form-control-q" type="password" name="pw_nova" id="pw-nova" placeholder="••••••••" oninput="verificarForca()" required>
              <div id="forca-bar" style="height:3px;border-radius:2px;margin-top:6px;background:#222;transition:all 0.3s"></div>
              <div id="forca-txt" style="font-size:0.7rem;color:#555;margin-top:3px"></div>
            </div>
            <div class="mb-4">
              <div class="form-label-q">Confirmar nova palavra-passe</div>
              <input class="form-control-q" type="password" name="pw_conf" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-roxo"><i class="bi bi-shield-check me-1"></i>Atualizar Palavra-passe</button>
          </form>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}