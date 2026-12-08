<?php
header('Access-Control-Allow-Origin: *');
date_default_timezone_set("America/Sao_Paulo");

require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');
global $wpdb;

$flag = 0;
$msg  = '';

// ===== senha (ajuste para UVA se necessário) =====
if (!isset($_POST['pwd']) || $_POST['pwd'] !== 'UVA*2020#') {
    $flag = 1;
    $msg = "Senha incorreta!";
}

if (empty($_FILES['arquivo']['tmp_name'])) {
    $flag = 1;
    $msg = "Arquivo não enviado.";
}

// ===== salvar importado (últimos 5) =====
$savedFile = '';
$tmpPath   = $_FILES['arquivo']['tmp_name'] ?? '';
$origName  = $_FILES['arquivo']['name'] ?? 'arquivo';
$ext       = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
$importDir = dirname(__DIR__) . '/importados';

if ($flag === 0) {
    if (!is_dir($importDir)) {
        @mkdir($importDir, 0755, true);
        @file_put_contents($importDir . '/index.php', "<?php\n// silence\n");
        @file_put_contents($importDir . '/.htaccess', "Options -Indexes\n");
    }

    if ($tmpPath && is_dir($importDir) && is_uploaded_file($tmpPath)) {
        $safeOrig = preg_replace('/[^A-Za-z0-9._-]/', '_', $origName);
        $stamp    = date('Ymd_His');
        $safeExt  = in_array($ext, ['xlsx', 'csv'], true) ? $ext : 'dat';

        $dest = $importDir . '/' . $stamp . '__' . $safeOrig;
        if (!preg_match('/\.' . preg_quote($safeExt, '/') . '$/i', $dest)) {
            $dest .= '.' . $safeExt;
        }

        if (@move_uploaded_file($tmpPath, $dest)) {
            $savedFile = basename($dest);
            $tmpPath = $dest;

            $files = array_merge(glob($importDir . '/*.xlsx') ?: [], glob($importDir . '/*.csv') ?: []);
            usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
            foreach (array_slice($files, 5) as $f) @unlink($f);
        }
    }
}

function uva_norm($s)
{
    return preg_replace('/\s+/u', ' ', trim((string)$s));
}

/**
 * UVA XLSX: aba RELAÇÃO, header na linha 4 (A=Numero, B=Nome), dados a partir da linha 5
 * Retorna array de pares: [ [cod, nome], ... ]
 */
function uva_read_xlsx_pairs($xlsxPath)
{
    if (!class_exists('ZipArchive')) throw new Exception('ZipArchive não disponível.');

    $zip = new ZipArchive();
    if ($zip->open($xlsxPath) !== true) throw new Exception('Não foi possível abrir o XLSX.');

    // ===== sharedStrings (onde ficam os textos) =====
    $shared = [];
    $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
    if ($sharedXml) {
        $sx = simplexml_load_string($sharedXml);
        if ($sx && isset($sx->si)) {
            foreach ($sx->si as $si) {
                if (isset($si->t)) {
                    $shared[] = (string)$si->t;
                } else {
                    $txt = '';
                    if (isset($si->r)) {
                        foreach ($si->r as $r) $txt .= (string)$r->t;
                    }
                    $shared[] = $txt;
                }
            }
        }
    }

    $cellValue = function ($c) use ($shared) {
        $t = isset($c['t']) ? (string)$c['t'] : '';
        if ($t === 's' && isset($c->v)) return $shared[(int)$c->v] ?? '';
        if ($t === 'inlineStr' && isset($c->is->t)) return (string)$c->is->t;
        return isset($c->v) ? (string)$c->v : '';
    };

    // normaliza header para comparação (remove espaços/acentos e padroniza)
    $normHeader = function ($s) {
        $s = preg_replace('/\s+/u', ' ', trim((string)$s));
        $s = mb_strtolower($s);
        // remove acentos (melhor esforço sem depender de intl)
        $map = ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n'];
        $s = strtr($s, $map);
        return $s;
    };

    // ===== 1) encontrar a sheet correta lendo A4/B4 (header) =====
    $sheetXml = null;

    for ($i = 1; $i <= 20; $i++) {
        $try = $zip->getFromName("xl/worksheets/sheet{$i}.xml");
        if (!$try) continue;

        $sheet = simplexml_load_string($try);
        if (!$sheet || !isset($sheet->sheetData->row)) continue;

        $a4 = '';
        $b4 = '';

        foreach ($sheet->sheetData->row as $row) {
            if ((int)$row['r'] !== 4) continue;

            foreach ($row->c as $c) {
                $ref = (string)$c['r']; // A4, B4 etc
                if ($ref === 'A4') $a4 = $cellValue($c);
                if ($ref === 'B4') $b4 = $cellValue($c);
            }
            break;
        }

        $a4n = $normHeader($a4);
        $b4n = $normHeader($b4);

        // aceita variações comuns que vocês podem receber
        $okA = (strpos($a4n, 'numero') !== false && strpos($a4n, 'convenio') !== false)
            || (strpos($a4n, 'convenio') !== false); // fallback
        $okB = (strpos($b4n, 'nome') !== false);

        if ($okA && $okB) {
            $sheetXml = $try;
            break;
        }
    }

    if (!$sheetXml) {
        $zip->close();
        throw new Exception('Não encontrei a aba com colunas "Número de Convênio" e "Nome" na linha 4 (A4/B4).');
    }

    // ===== 2) ler dados a partir da linha 5 (A=cod, B=nome) =====
    $sheet = simplexml_load_string($sheetXml);
    if (!isset($sheet->sheetData->row)) {
        $zip->close();
        throw new Exception('Planilha sem dados.');
    }

    $pairs = [];
    foreach ($sheet->sheetData->row as $row) {
        $rIndex = (int)$row['r'];
        if ($rIndex < 5) continue;

        $colA = '';
        $colB = '';

        foreach ($row->c as $c) {
            $ref = (string)$c['r'];
            if (preg_match('/^A\d+$/', $ref)) $colA = $cellValue($c);
            if (preg_match('/^B\d+$/', $ref)) $colB = $cellValue($c);
        }

        $cod  = (int)trim((string)$colA);
        $nome = uva_norm($colB);

        if ($cod <= 0 || $nome === '') continue;
        $pairs[] = [$cod, $nome];
    }

    $zip->close();
    return $pairs;
}

function uva_read_csv_pairs($csvPath)
{
    $content = file_get_contents($csvPath);
    if ($content === false) return [];
    $content = preg_replace("/\r\n|\r/", "\n", $content);
    $lines = array_filter(array_map('trim', explode("\n", $content)));
    if (!$lines) return [];

    $delimiter = (substr_count($lines[0], ';') >= substr_count($lines[0], ',')) ? ';' : ',';

    $pairs = [];
    foreach ($lines as $i => $line) {
        // pula header se existir
        if ($i === 0 && preg_match('/convenio|convênio|nome/i', $line)) continue;

        $cols = str_getcsv($line, $delimiter);
        $cod  = isset($cols[0]) ? (int)trim($cols[0]) : 0;
        $nome = isset($cols[1]) ? uva_norm($cols[1]) : '';

        if ($cod <= 0 || $nome === '') continue;
        $pairs[] = [$cod, $nome];
    }
    return $pairs;
}

// valida ext
if ($flag === 0 && !in_array($ext, ['xlsx', 'csv'], true)) {
    $flag = 1;
    $msg = "Envie um arquivo .xlsx (preferencial) ou .csv (fallback).";
}

// lê arquivo
$pairs = [];
if ($flag === 0) {
    try {
        $pairs = ($ext === 'xlsx') ? uva_read_xlsx_pairs($tmpPath) : uva_read_csv_pairs($tmpPath);
    } catch (Exception $e) {
        $flag = 1;
        $msg = "Erro ao ler arquivo: " . $e->getMessage();
    }
}

if ($flag === 0) {
    // remove duplicados por cod ou nome (defensivo)
    $seenCod = [];
    $seenName = [];
    $clean = [];

    foreach ($pairs as [$cod, $nome]) {
        $nome = uva_norm($nome);
        if ($cod <= 0 || $nome === '') continue;

        if (isset($seenCod[$cod])) continue;
        $key = mb_strtolower($nome);
        if (isset($seenName[$key])) continue;

        $seenCod[$cod] = true;
        $seenName[$key] = true;
        $clean[] = [$cod, $nome];
    }

    if (!$clean) {
        $flag = 1;
        $msg = "Nenhuma empresa válida encontrada no arquivo.";
    } else {
        $table = 'empresas_convenio';
        $backup_table = $table . '_backup_' . gmdate('Ymd_His');

        $wpdb->query("CREATE TABLE {$backup_table} AS SELECT * FROM {$table}");

        if (!empty($_POST['truncate_first'])) {
            $wpdb->query("TRUNCATE TABLE {$table}");
        }

        $inserted = 0;
        foreach ($clean as [$cod, $nome]) {
            $ok = $wpdb->insert($table, ['Nome' => $nome, 'cod_empresa' => $cod], ['%s', '%d']);
            if ($ok) $inserted++;
        }

        $msg = "Importação OK. Inseridas: {$inserted} | Backup: {$backup_table}";
        if ($savedFile) $msg .= " | Arquivo salvo: {$savedFile}";
    }
}

// redirect final
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$redirectUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/convenios/';
?>
<script>
    alert(<?php echo json_encode($msg); ?>);
    window.location.href = <?php echo json_encode($redirectUrl); ?>;
</script>