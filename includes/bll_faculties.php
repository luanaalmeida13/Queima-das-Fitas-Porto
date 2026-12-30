<?php
include_once 'dal_faculty.php';

/* Vai buscar todas as faculdades para a tabela */
function getAllFacultiesForTable(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* Vai buscar todas as faculdades com horário da barraca e campos pré-calculados */
function getFaculdades(PDO $pdo): array {
    $faculdades = db_getFaculdades($pdo);
    $claras = ['#E9C46A', '#F4A261'];
    foreach ($faculdades as &$f) {
        $f['cor_texto']   = in_array($f['color'], $claras) ? '#111' : '#fff';
        $f['opening_fmt'] = $f['opening_time'] ? substr($f['opening_time'], 0, 5) : null;
        $f['closing_fmt'] = $f['closing_time'] ? substr($f['closing_time'], 0, 5) : null;
    }
    return $faculdades;
}

/* Vai buscar uma faculdade pelo id */
function getFacultyById(PDO $pdo, int $id): array|false {
    return db_getFacultyById($pdo, $id);
}

/* Ativa ou desativa uma faculdade */
function setFacultyState(PDO $pdo, int $id, int $state): void {
    db_setFacultyState($pdo, $id, $state);
}

/* Atualiza uma faculdade */
function updateFaculty(PDO $pdo, int $id, array $data): void {
    db_updateFaculty($pdo, $id, $data);
}

/* Cria uma nova faculdade */
function createFaculty(PDO $pdo, array $data): int {
    return db_createFaculty($pdo, $data);
}

/* Trata o handler de estado (ativar/desativar) */
function handleFacultyState(PDO $pdo): void {
    isset($_GET['delete_id'])  && setFacultyState($pdo, (int)$_GET['delete_id'],  0);
    isset($_GET['restore_id']) && setFacultyState($pdo, (int)$_GET['restore_id'], 1);
    (isset($_GET['delete_id']) || isset($_GET['restore_id'])) && header('Location: manage_faculties.php') && exit();
}

/* Valida o id e redireciona se inválido */
function validarIdFaculdade(int $id): void {
    if ($id <= 0) {
        header('Location: manage_faculties.php');
        exit;
    }
}

/* Valida se a faculdade existe e redireciona se não existir */
function validarFaculdade(array|false $faculty): void {
    if (!$faculty) {
        header('Location: manage_faculties.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucessoFaculdade(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Faculdade atualizada com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErrosFaculdade(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Trata toda a lógica de edição da faculdade */
function processarEdicaoFaculdade(PDO $pdo, int $id): array {
    $faculty = getFacultyById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']        ?? '');
        $acronym     = strtoupper(trim($_POST['acronym'] ?? ''));
        $description = trim($_POST['description'] ?? '');
        $color       = trim($_POST['color']       ?? '');

        if ($name === '')    $errors[] = 'O nome é obrigatório.';
        if ($acronym === '') $errors[] = 'A sigla é obrigatória.';
        if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            $errors[] = 'A cor deve estar no formato hexadecimal (ex: #0055A5).';
        }

        if (empty($errors)) {
            updateFaculty($pdo, $id, [
                'name'        => $name,
                'acronym'     => $acronym,
                'description' => $description,
                'color'       => $color ?: null,
            ]);
            $faculty = getFacultyById($pdo, $id);
            $success = true;
        }
    }

    return [
        'errors'  => $errors,
        'success' => $success,
        'faculty' => $faculty,
    ];
}

/* Renderiza a grelha de faculdades */
function renderFaculdadesGrid(array $faculdades): string {
    ob_start(); ?>
    <div class="row g-3">
      <?php foreach ($faculdades as $f): ?>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="fac-card">
          <div class="fac-topo" style="background:<?= htmlspecialchars($f['color']) ?>;color:<?= $f['cor_texto'] ?>">
            <?= htmlspecialchars($f['acronym']) ?>
          </div>
          <div class="fac-body">
            <div class="fac-nome"><?= htmlspecialchars($f['name']) ?></div>
            <div class="fac-sigla-label">Universidade do Porto</div>
            <div class="fac-meta"><i class="bi bi-info-circle"></i><?= htmlspecialchars($f['description']) ?></div>
            <?php if ($f['opening_fmt']): ?>
            <div class="fac-alunos"><i class="bi bi-shop me-1"></i>Barraca: Aberta <?= $f['opening_fmt'] ?>h – <?= $f['closing_fmt'] ?>h</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php return ob_get_clean();
}

/* Devolve as cores claras que precisam de texto escuro */
function getLightColors(): array {
    return ['#E9C46A', '#F4A261', '#FFFFFF', '#FFD700'];
}

/* Calcula a cor do texto consoante o fundo */
function getTextColor(string|null $color): string {
    return in_array($color, getLightColors()) ? '#111' : '#fff';
}

/* Gera o HTML do avatar da faculdade */
function renderAvatarFaculty(array $f): string {
    $color     = htmlspecialchars($f['color'] ?: '#6a0dad');
    $textColor = getTextColor($f['color']);
    $fontSize  = strlen($f['acronym']) > 4 ? '0.55rem' : '0.6rem';
    return '<div class="tbl-avatar" style="background:' . $color . ';color:' . $textColor . ';font-size:' . $fontSize . '">'
         . htmlspecialchars($f['acronym']) . '</div>';
}

/* Gera o HTML da célula de cor da faculdade */
function renderFacultyColor(array $f): string {
    $color = htmlspecialchars($f['color'] ?: '#6a0dad');
    return $f['color']
        ? '<span class="faculty-color-dot" style="background:' . $color . '"></span><span class="tbl-local">' . $color . '</span>'
        : '<span class="tbl-local" style="color:#555">—</span>';
}

/* Gera o HTML do badge de estado da faculdade */
function renderFacultyStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>';
}

/* Gera o HTML dos botões de acção da faculdade */
function renderFacultyActions(array $f): string {
    $toggle = $f['state']
        ? '<a href="manage_faculties.php?delete_id='  . $f['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_faculties.php?restore_id=' . $f['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="edit_faculty.php?id=' . $f['id'] . '" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela de faculdades */
function renderFacultyRows(array $faculties): string {
    $html = '';
    foreach ($faculties as $f) {
        $html .= '
        <tr data-name="'  . strtolower($f['acronym'] . ' ' . $f['name']) . '"
            data-state="' . $f['state'] . '">
          <td>' . renderAvatarFaculty($f) . '</td>
          <td><span class="tbl-name">'  . htmlspecialchars($f['acronym']) . '</span></td>
          <td><span class="tbl-local">' . htmlspecialchars($f['name'])    . '</span></td>
          <td>' . renderFacultyColor($f) . '</td>
          <td><span class="tbl-count">' . $f['tent_count'] . ' barraca' . ($f['tent_count'] != 1 ? 's' : '') . '</span></td>
          <td>' . renderFacultyStateBadge($f['state']) . '</td>
          <td class="tbl-actions">' . renderFacultyActions($f) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé da tabela com o total de faculdades */
function renderFacultyCount(array $faculties): string {
    $total = count($faculties);
    return $total . ' faculdade' . ($total !== 1 ? 's' : '');
}

/* Gera o HTML do feedback de sucesso para criação */
function renderSucessoCriacaoFaculdade(): string {
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Faculdade criada com sucesso.
        <a href="manage_faculties.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
    </div>';
}

/* Trata toda a lógica de criação de uma nova faculdade */
function processarCriacaoFaculdade(PDO $pdo): array {
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']        ?? '');
        $acronym     = strtoupper(trim($_POST['acronym'] ?? ''));
        $description = trim($_POST['description'] ?? '');
        $color       = trim($_POST['color']       ?? '');

        if ($name === '')    $errors[] = 'O nome é obrigatório.';
        if ($acronym === '') $errors[] = 'A sigla é obrigatória.';
        if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            $errors[] = 'A cor deve estar no formato hexadecimal (ex: #0055A5).';
        }

        if (empty($errors)) {
            createFaculty($pdo, [
                'name'        => $name,
                'acronym'     => $acronym,
                'description' => $description,
                'color'       => $color ?: null,
            ]);
            $success = true;
        }
    }

    return ['errors' => $errors, 'success' => $success];
}
?>