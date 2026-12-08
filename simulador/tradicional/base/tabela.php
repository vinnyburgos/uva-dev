<?php

header('Content-type: application/json; charset="utf-8"', true);
header('Access-Control-Allow-Origin: *');

include '../persistence/conexao.php';

function jsonRemoveUnicodeSequences($struct) {
  return preg_replace_callback("/\\\\u([a-f0-9]{4})/", function ($matches) {
    iconv('UCS-4LE','ISO-8859-1',pack('V', hexdec('U'.$matches[0])));
  }, json_encode($struct));
}

//
$modal = $_REQUEST['modal'];
$tipo = $_REQUEST['tipo'];
$turno = $_REQUEST['turno'];
$campus = $_REQUEST['campus'];

// $modal = "virtual";
// $turno = "4";
// $tipo = "pos";
// $campus = "6";

$statement = $wpdb->prepare("SELECT * from descontosimulador where turno IN (%s) and modal IN (%s) and tipo IN (%s) and campus IN (%s) order by curso asc", array($turno, $modal, $tipo, $campus) );
$rows = $wpdb->get_results($statement, ARRAY_A);


foreach( $rows as $row ) {
  $row['valorreingresso'] = trim($row['valorreingresso']);  // Trim whitespace and newline characters
  $vetor[] = $row;
}

print json_encode($vetor);

?>