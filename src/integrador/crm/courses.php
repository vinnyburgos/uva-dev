<?php
  $wp_load = '../../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
      require_once( $wp_load );
  }else if ( file_exists( $wp_load_live ) ) {
      require_once( $wp_load_live );
  }else{
      die('no-load');
  }

  global $wpdb;

  $data = array();
  $typeCourseCode = $_GET['typeCourseCode'] ?? '';
  $modalityCode= $_GET['modalityCode'] ?? '';
  $campusCode = $_GET['campusCode'] ?? '';

  if($typeCourseCode && $modalityCode && $campusCode) {
    $statement = $wpdb->prepare("SELECT DISTINCT id_sistema, UPPER(curso) as curso, tipo_de_oportunidade FROM integrador_crm WHERE tipo = %s AND modalidade = %s AND campus = %s", array( $typeCourseCode, $modalityCode, $campusCode));

    $rows = $wpdb->get_results($statement);
    foreach( $rows as $row ) {
      $data[] = $row;
    }
  } else {
    $defaultValue = (object) ['id_sistema' => null, 'curso' => 'Indisponível'];
    $data = array($defaultValue);
  }

  echo json_encode($data);
?>
