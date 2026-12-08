<?php
  $wp_load = '../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
    require_once( $wp_load );
  }else if ( file_exists( $wp_load_live ) ) {
    require_once( $wp_load_live );
  }else{
    die('no-load');
  }

  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  global $wpdb;
  $tablename = 'uva_ead_partner'; 
  $main_sql_create = 'CREATE TABLE ' . $wpdb->prefix . $tablename . ' (`id` INT NOT NULL AUTO_INCREMENT, `name` VARCHAR(100) NOT NULL, `email` VARCHAR(100) NOT NULL, `phone` VARCHAR(100) NOT NULL, `place` VARCHAR(100) NOT NULL, `place_detail_available` BOOLEAN NOT NULL, `place_detail` VARCHAR(200) NULL, `partner_availability` VARCHAR(50) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id`));';    
  maybe_create_table( $wpdb->prefix . $tablename, $main_sql_create );
?>
