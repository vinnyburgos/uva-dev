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

  $statement = $wpdb->prepare(
  "SELECT DISTINCT campus_codigo, campus_descricao
   FROM wp_uva_lyceum
   WHERE tipo_ingresso_codigo = %s
     AND modalidade_codigo = %s
   ORDER BY campus_descricao COLLATE utf8mb3_unicode_ci ASC",
  array($entryCode, $modalityCode)
);


  
  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>