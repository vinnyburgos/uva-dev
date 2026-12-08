<?php
  $wp_load = '../../../wp-load.php';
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
  $entryCode = $_GET['entryCode'] ?? '';
  $modalityCode = $_GET['modalityCode'] ?? '';
  $campiCode = $_GET['campiCode'] ?? '';
  $courseCode = $_GET['courseCode'] ?? '';

  $statement = $wpdb->prepare("SELECT DISTINCT turno_codigo, turno_descricao FROM wp_uva_lyceum WHERE tipo_ingresso_codigo = %s AND modalidade_codigo = %s AND campus_codigo = %s AND curso_codigo = %s", array( $entryCode, $modalityCode, $campiCode, $courseCode)) ;
  
  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>
