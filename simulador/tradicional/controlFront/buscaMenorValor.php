<?php
if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
if (!defined('DONOTCACHEDB')) define('DONOTCACHEDB', true);
if (!defined('DONOTMINIFY')) define('DONOTMINIFY', true);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once $_SERVER['DOCUMENT_ROOT'].'/wp-load.php';
global $wpdb;

// Hora local do WP (America/Sao_Paulo, conforme Configurações > Geral)
$tz  = wp_timezone(); // WP 5.3+
$now = new DateTime('now', $tz);
$generated_at = $now->format('Y-m-d\TH:i:sP');

// Extra: Last-Modified e ETag ajudam você a ver mudança a cada request
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
$cache_fingerprint = md5($generated_at . (string) microtime(true));
header('ETag: "'.$cache_fingerprint.'"');

// ===== SUA QUERY ATUAL AQUI =====
$sql = "
  SELECT idsistema,
         MIN(LEAST(
           NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valoragendado,      '-', -1), ' ', '') AS UNSIGNED), 0),
           NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valortransferencia, '-', -1), ' ', '') AS UNSIGNED), 0),
           NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valorportador,      '-', -1), ' ', '') AS UNSIGNED), 0),
           NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valorenem,         '-', -1), ' ', '') AS UNSIGNED), 0)
         )) AS menor_valor
  FROM descontosimulador
  WHERE LOWER(modal) IN ('presencial','mix','virtual')
  GROUP BY idsistema
";
$rows = $wpdb->get_results($sql, ARRAY_A);

$out = [];
foreach ($rows ?: [] as $r) {
  if ($r['menor_valor'] !== null) $out[(int)$r['idsistema']] = (float)$r['menor_valor'];
}

// Cabeçalho visível no Network tab
header('X-Generated-At: '.$generated_at);
header('X-Server-TZ: ' . $tz->getName());

// Quer meta embutido? Chame com ?meta=1
if (!empty($_GET['meta'])) {
  $payload = [
    'data' => $out,
    '_meta' => [
      'generated_at' => $generated_at,
      'server_tz'    => $tz->getName(),
      'count'        => count($out),
      // Pequena trilha para diferenciar respostas
      'fingerprint'  => $cache_fingerprint,
    ],
  ];
  echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

// Padrão: mantém compatibilidade (só o mapa idsistema => valor)
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);