<?php
include_once 'dal_import_export.php';

/* Normaliza uma linha do CSV */
function parseCSVRow(array $row): array {
    $count = count($row);
    $line  = trim($row[0], '"');
    $line  = str_replace('""', '"', $line);
    return $count === 1 ? str_getcsv($line) : $row;
}

/* Devolve os dados de export consoante a entidade */
function getExportData(PDO $pdo, string $entity): array|false {
    $map = [
        'artists' => ['rows' => db_exportArtists($pdo), 'headers' => ['id','name','genre','country','biography'],                                        'filename' => 'artistas.csv'],
        'events'  => ['rows' => db_exportEvents($pdo),  'headers' => ['id','name','type','date_time','location','description'],                           'filename' => 'eventos.csv'],
        'tents'   => ['rows' => db_exportTents($pdo),   'headers' => ['id','name','faculty','location','opening_time','closing_time','description'],       'filename' => 'barracas.csv'],
    ];
    return $map[$entity] ?? false;
}

/* Envia o CSV para download */
function exportCSV(PDO $pdo, string $entity): void {
    $data = getExportData($pdo, $entity);
    if (!$data) { header('Location: import_export.php'); exit; }
    if (ob_get_length()) ob_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $data['filename'] . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, $data['headers']);
    foreach ($data['rows'] as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}

/* Processa uma linha de artista */
function processarLinhaArtista(PDO $pdo, array $row): bool {
    if (count($row) < 2) return false;
    try { db_importArtist($pdo, $row); return true; }
    catch (PDOException $e) { return false; }
}

/* Processa uma linha de evento */
function processarLinhaEvento(PDO $pdo, array $row): bool {
    if (count($row) < 4) return false;
    try {
        $typeId = db_getEventTypeIdByName($pdo, trim($row[2] ?? ''));
        db_importEvent($pdo, $row, $typeId);
        return true;
    } catch (PDOException $e) { return false; }
}

/* Processa uma linha de barraca */
function processarLinhaBarraca(PDO $pdo, array $row): bool {
    if (count($row) < 4) return false;
    try {
        $facId = db_getFacultyIdByAcronym($pdo, trim($row[2] ?? ''));
        if (!$facId) return false;
        db_importTent($pdo, $row, $facId);
        return true;
    } catch (PDOException $e) { return false; }
}

/* Lê o ficheiro CSV e processa cada linha */
function lerEProcessarCSV(PDO $pdo, string $entity, string $tmpFile): array {
    $processadores = [
        'artists' => fn($row) => processarLinhaArtista($pdo, $row),
        'events'  => fn($row) => processarLinhaEvento($pdo, $row),
        'tents'   => fn($row) => processarLinhaBarraca($pdo, $row),
    ];
    $processar = $processadores[$entity] ?? null;
    $imported  = 0;
    $skipped   = 0;

    $handle = fopen($tmpFile, 'r');
    $bom    = fread($handle, 3);
    if ($bom !== "\xEF\xBB\xBF") rewind($handle);
    fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $row = parseCSVRow($row);
        $processar && ($processar($row) ? $imported++ : $skipped++);
    }
    fclose($handle);

    return ['imported' => $imported, 'skipped' => $skipped];
}

/* Valida o ficheiro CSV enviado */
function validarFicheiroCSV(array $file): string {
    if ($file['error'] !== UPLOAD_ERR_OK) return 'Erro ao fazer upload do ficheiro.';
    if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') return 'O ficheiro deve ser do tipo CSV.';
    return '';
}

/* Trata toda a lógica de import */
function processarImport(PDO $pdo): array {
    $success = [];
    $errors  = [];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['entity']) || empty($_FILES['csv_file'])) {
        return ['success' => $success, 'errors' => $errors];
    }

    $entity = $_POST['entity'];
    $file   = $_FILES['csv_file'];
    $erro   = validarFicheiroCSV($file);

    if ($erro !== '') {
        $errors[] = $erro;
        return ['success' => $success, 'errors' => $errors];
    }

    $resultado = lerEProcessarCSV($pdo, $entity, $file['tmp_name']);
    $imported  = $resultado['imported'];
    $skipped   = $resultado['skipped'];
    $labels    = ['artists' => 'artistas', 'events' => 'eventos', 'tents' => 'barracas'];
    $label     = $labels[$entity] ?? '';
    $success[] = "Import concluído: <strong>$imported</strong> $label adicionados"
               . ($skipped ? ", <strong>$skipped</strong> ignorados." : ".");

    return ['success' => $success, 'errors' => $errors];
}

/* Devolve os painéis disponíveis */
function getPanels(): array {
    return [
        'artists' => ['label' => 'Artistas', 'color' => '#E63946', 'icon' => 'bi-music-note-list',  'cols' => 'id, name, genre, country, biography'],
        'events'  => ['label' => 'Eventos',  'color' => '#6a0dad', 'icon' => 'bi-calendar-event',   'cols' => 'id, name, type, date_time, location, description'],
        'tents'   => ['label' => 'Barracas', 'color' => '#2A9D8F', 'icon' => 'bi-house-door',       'cols' => 'id, name, faculty, location, opening_time, closing_time, description'],
    ];
}

/* Devolve os painéis a mostrar consoante a entidade ativa */
function getPanelsToShow(array $panels, string|null $entity): array {
    return ($entity && isset($panels[$entity])) ? [$entity => $panels[$entity]] : $panels;
}

/* Devolve a classe de coluna consoante o número de painéis */
function getColClass(array $toShow): string {
    return count($toShow) === 1 ? 'col-lg-6 offset-lg-3' : 'col-lg-4';
}

/* Devolve o subtítulo consoante a entidade activa */
function getSubtitulo(string|null $entity): string {
    $map = [
        'artists' => 'Importa ou exporta artistas do festival.',
        'events'  => 'Importa ou exporta eventos do festival.',
        'tents'   => 'Importa ou exporta barracas do festival.',
    ];
    return $map[$entity] ?? 'Importa dados a partir de ficheiros CSV ou exporta a informação da base de dados.';
}

/* Gera o HTML do botão "Ver todos" */
function renderVerTodos(string|null $entity): string {
    if (!$entity) return '';
    return '<a href="import_export.php" class="btn-outline-r" style="font-size:0.82rem">
        <i class="bi bi-grid me-1"></i>Ver todos
    </a>';
}

/* Gera o HTML do feedback de sucesso */
function renderImportSuccess(array $messages): string {
    $html = '';
    foreach ($messages as $msg) {
        $html .= '<div class="alert-feedback alert-success-feedback mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>' . $msg . '
        </div>';
    }
    return $html;
}

/* Gera o HTML do feedback de erro */
function renderImportErrors(array $messages): string {
    $html = '';
    foreach ($messages as $msg) {
        $html .= '<div class="alert-feedback alert-error-feedback mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>' . htmlspecialchars($msg) . '
        </div>';
    }
    return $html;
}

/* Gera o HTML de todos os painéis */
function renderPanels(array $toShow, string $colClass): string {
    $html = '<div class="row g-4">';
    foreach ($toShow as $key => $p) {
        $html .= '
        <div class="' . $colClass . '">
          <div class="csv-panel">
            <div class="csv-panel-header" style="border-color:' . $p['color'] . '">
              <div class="csv-icon" style="background:' . $p['color'] . '"><i class="bi ' . $p['icon'] . '"></i></div>
              <div>
                <div class="csv-panel-title">' . $p['label'] . '</div>
                <div class="csv-panel-sub">Import e export de ' . strtolower($p['label']) . '</div>
              </div>
            </div>
            <div class="csv-section">
              <div class="csv-section-label"><i class="bi bi-download me-1"></i>Exportar</div>
              <p class="csv-desc">Gera um CSV com todos os ' . strtolower($p['label']) . ' da base de dados.</p>
              <a href="import_export.php?export=' . $key . '" class="btn-roxo w-100 text-center">
                <i class="bi bi-file-earmark-arrow-down me-2"></i>Exportar ' . strtolower($p['label']) . '.csv
              </a>
            </div>
            <div class="csv-section">
              <div class="csv-section-label"><i class="bi bi-upload me-1"></i>Importar</div>
              <p class="csv-desc">Colunas esperadas no CSV:<br><code>' . $p['cols'] . '</code></p>
              <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="entity" value="' . $key . '">
                <input type="hidden" name="return_entity" value="' . $key . '">
                <input type="file" name="csv_file" accept=".csv" class="form-control form-dark mb-2" required>
                <button type="submit" class="btn-outline-r w-100 text-center">
                  <i class="bi bi-file-earmark-arrow-up me-2"></i>Importar CSV
                </button>
              </form>
            </div>
          </div>
        </div>';
    }
    $html .= '</div>';
    return $html;
}
?>