<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');

include '../persistence/conexao.php';

$modal = $_REQUEST['modal'];
$tipo = $_REQUEST['tipo'];
$campus = $_REQUEST['campus'];

//BUSCA NO BANCO
$statement = $wpdb->prepare("SELECT distinct turno from descontosimuladorconvenios where modal = %s AND tipo = %s AND campus = %s order by turno asc", array( $modal, $tipo, $campus) );
$rows = $wpdb->get_results($statement, ARRAY_A);


//TRATA O RESULTADO
foreach( $rows as $row ) {
  $vetor[] = array_map('utf8_encode', $row);
}

foreach($vetor as $key){
  $retorno_v[] = $key['turno'];
}

$retorno = implode('#',$retorno_v);

echo trim($retorno);

?>
