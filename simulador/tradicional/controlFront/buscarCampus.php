<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');

include '../persistence/conexao.php';

function jsonRemoveUnicodeSequences($struct) {
  return preg_replace("/\\\\u([a-f0-9]{4})/e", "iconv('UCS-4LE','ISO-8859-1',pack('V', hexdec('U$1')))", json_encode($struct));
}

$modal = $_REQUEST['modal'];
$tipo = $_REQUEST['tipo'];

//BUSCA NO BANCO
$statement = $wpdb->prepare("SELECT distinct campus from descontosimulador where modal = %s AND tipo = %s order by campus asc", array( $modal, $tipo) );
$rows = $wpdb->get_results($statement, ARRAY_A);

//TRATA O RESULTADO
foreach( $rows as $row ) {
  $vetor[] = array_map('utf8_encode', $row);
}

$vetor = $vetor ?? []; // Initialize to an empty array if no results
foreach($vetor as $key){
  $retorno_v[] = $key['campus'];
}

$retorno = implode('#',$retorno_v);

/* Apresentando problema no carregamento de Campus
if (isset($retorno_v) && is_array($retorno_v)) {
    $resultado = implode(',', $retorno_v);
} else {
    $resultado = '';
}
*/
echo trim($retorno);


?>