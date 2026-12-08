<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');
include '../persistence/conexao.php';

function jsonRemoveUnicodeSequences($struct) {
  return preg_replace("/\\\\u([a-f0-9]{4})/e", "iconv('UCS-4LE','ISO-8859-1',pack('V', hexdec('U$1')))", json_encode($struct));
}

$modal = isset($_REQUEST['modal']) && is_scalar($_REQUEST['modal'])
  ? trim((string) $_REQUEST['modal'])
  : '';
if ($modal === '') {
  http_response_code(400);
  exit;
}

//BUSCA NO BANCO
$statement = $wpdb->prepare("SELECT distinct tipo from descontosimuladorconvenios where modal = %s order by tipo asc", array( $modal) );
$rows = $wpdb->get_results($statement, ARRAY_A);

if (!empty($wpdb->last_error)) {
  error_log('[UVA convenios buscarTipo] Erro SQL: ' . $wpdb->last_error);
  http_response_code(500);
  exit;
}


//TRATA O RESULTADO
// Nao gerar TypeError quando nao ha resultados (PHP 8+).
$retorno_v = array();
foreach ((array) $rows as $row) {
  if (isset($row['tipo']) && is_scalar($row['tipo'])) {
    $tipo = trim((string) $row['tipo']);
    if ($tipo !== '') {
      $retorno_v[] = $tipo;
    }
  }
}

if (empty($retorno_v)) {
  error_log('[UVA convenios buscarTipo] Nenhum tipo retornado para a modalidade: ' . $modal);
}
echo implode('#', $retorno_v);

?>