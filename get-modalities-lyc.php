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

  $statement = $wpdb->prepare("SELECT DISTINCT modalidade_codigo, modalidade_descicao FROM wp_uva_lyceum WHERE tipo_ingresso_codigo = %s", array( $entryCode));

  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>
