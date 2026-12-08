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
  $query = '';
  $query = "SELECT DISTINCT tipo, label_tipo FROM integrador_crm";
  $statement = $wpdb->prepare($query);
  $rows = $wpdb->get_results($statement);

  foreach( $rows as $row ) {
    $data[] = $row;
  }

  echo json_encode($data);

?>
