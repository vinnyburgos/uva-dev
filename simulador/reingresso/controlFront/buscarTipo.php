<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');
include '../persistence/conexao.php';

function jsonRemoveUnicodeSequences($struct) {
  return preg_replace("/\\\\u([a-f0-9]{4})/e", "iconv('UCS-4LE','ISO-8859-1',pack('V', hexdec('U$1')))", json_encode($struct));
}

$modal = $_REQUEST['modal'];

//BUSCA NO BANCO
$statement = $wpdb->prepare("SELECT distinct tipo from descontosimulador where modal = %s order by tipo asc", array( $modal) );
$rows = $wpdb->get_results($statement, ARRAY_A);


//TRATA O RESULTADO
foreach( $rows as $row ) {
  $vetor[] = array_map('utf8_encode', $row);
}

foreach($vetor as $key){
  $retorno_v[] = $key['tipo'];
}

$retorno = implode('#',$retorno_v);

echo trim($retorno);

?>
