<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');

include '../persistence/conexao.php';

// $idCurso = '560';
$idCurso = $_REQUEST['idCurso'];

$statement = $wpdb->prepare("SELECT * from descontosimuladorconvenios where id = %s", array( $idCurso) );
$rows = $wpdb->get_results($statement, ARRAY_A);

foreach( $rows as $row ) {
  $vetor[] = array_map('utf8_encode', $row);
}

$forma_ingresso = trim($vetor[0]['forma_ingresso']);

if(trim($forma_ingresso) == ""){
  $forma_ingresso = "todas";
}

echo trim($forma_ingresso);

?>
