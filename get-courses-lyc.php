<?php
    
     
    header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST');

header("Access-Control-Allow-Headers: *");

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

  $statement = $wpdb->prepare("SELECT DISTINCT curso_codigo, curso_descricao FROM wp_uva_lyceum WHERE tipo_ingresso_codigo = %s AND modalidade_codigo = %s AND campus_codigo = %s ORDER BY curso_descricao", array( $entryCode, $modalityCode, $campiCode)) ;
  
  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>