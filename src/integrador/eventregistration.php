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
  $tablename = 'uva_event_registration';
  //$wpdb->query('DROP TABLE ' . $wpdb->prefix . $tablename);
  $main_sql_create = 'CREATE TABLE ' . $wpdb->prefix . $tablename . ' (`id` INT NOT NULL AUTO_INCREMENT, `event_id` INT NOT NULL, `event_name` VARCHAR(500) NOT NULL, `name` VARCHAR(100) NOT NULL, `email` VARCHAR(100) NOT NULL, `phone` VARCHAR(20) NOT NULL, `student` BOOLEAN NOT NULL, `registration_number` VARCHAR(11) NULL, `cpf` VARCHAR(16) NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id`));';    
  maybe_create_table( $wpdb->prefix . $tablename, $main_sql_create );
?>