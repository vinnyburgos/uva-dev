<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header("Access-Control-Allow-Headers: *");

$wp_load = '../../../wp-load.php';
$wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
if (file_exists($wp_load)) {
    require_once($wp_load);
} else if (file_exists($wp_load_live)) {
    require_once($wp_load_live);
} else {
    die('no-load');
}

global $wpdb;

$data = json_decode(file_get_contents("php://input"), true);

if (is_array($data)) {
    $entryCode = $data['entryCode'] ?? '';
    $modalityCode = $data['modalityCode'] ?? '';
    $campiCode = $data['campiCode'] ?? '';
    $courseCode = $data['courseCode'] ?? '';
    $turnCode = $data['turnCode'] ?? '';

    $statement = $wpdb->prepare(
        "SELECT oferta_de_curso FROM wp_uva_lyceum WHERE tipo_ingresso_codigo = %s AND modalidade_codigo = %s AND campus_codigo = %s AND curso_codigo = %s AND turno_codigo = %s LIMIT 1",
        $entryCode, $modalityCode, $campiCode, $courseCode, $turnCode
    );

    $rows = $wpdb->get_results($statement);
    $result = new stdClass();

    foreach ($rows as $row) {
        $result->rows = 1;
        $result->oferta = $row->oferta_de_curso;
        echo json_encode($result);
        die;
    }

    $result->rows = 0;
    echo json_encode($result);
}
?>