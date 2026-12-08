<?php

  //$wp_load = mysqli_connect('45.132.157.1', 'u326864353_UsimUVA', 'M@ilLab10', 'u326864353_simUVA');
  //mysqli_set_charset($wp_load, 'utf-8');

  $wp_load = '../../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
      require_once( $wp_load );
      // Nenhuma saída deve ser emitida: este arquivo também é incluído por endpoints JSON.
  }else if ( file_exists( $wp_load_live ) ) {
      require_once( $wp_load_live );
  }else{
      die('no-load');
      echo "<script>console.log('no-load');</script>";
  }

  global $wpdb;
    

?>