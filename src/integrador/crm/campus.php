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
  $modalityCode = $_GET['modalityCode'] ?? '';

  if($typeCourseCode && $modalityCode) {
    $statement = $wpdb->prepare("SELECT DISTINCT campus, label_campus FROM integrador_crm WHERE tipo = %s AND modalidade = %s", array( $typeCourseCode, $modalityCode) );

    $rows = $wpdb->get_results($statement);
    foreach( $rows as $row ) {
      $data[] = $row;
    }
  } else {
    $defaultValue = (object) ['code' => null, 'name' => 'Indisponível'];
    $data = array($defaultValue);
  }

  echo json_encode($data);
?>
