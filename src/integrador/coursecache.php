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
  $tablename = 'uva_courses_filter_cache'; 
  $main_sql_create = 'CREATE TABLE ' . $wpdb->prefix . $tablename . ' (`StudyAreaCategoryId` INT NOT NULL, `StudyAreaCategory` VARCHAR(200) NOT NULL, `TypeProgramCategoryId` INT NOT NULL,	`TypeProgramCategory` VARCHAR(200) NOT NULL, `CampiPoloId` INT NOT NULL, `CampiPolo` VARCHAR(200) NOT NULL,	`ModalityCategoryId` INT NOT NULL, `ModalityCategory` VARCHAR(200) NOT NULL);';    
  maybe_create_table( $wpdb->prefix . $tablename, $main_sql_create );
  $wpdb->query('TRUNCATE TABLE ' . $wpdb->prefix . $tablename);

  $studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
  $categoriesStudyArea = get_categories( array(
    'orderby' => 'name',
    'order'   => 'ASC',
    'parent' => $studyAreaCategoryId,
  ));

  foreach($categoriesStudyArea as $category1) {
    $categorieTypeProgramsId = get_category_by_slug('tipos-de-cursos')->term_id;
    $argsCategorieTypePrograms = array('child_of' => $categorieTypeProgramsId);
    $categoriesTypePrograms = get_categories($argsCategorieTypePrograms);
    foreach($categoriesTypePrograms as &$category2){
      $argsCampiPolo = array(
        'post_type' => 'campi-polos',
				'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
      );
      $result = new WP_Query($argsCampiPolo);
      while ( $result->have_posts() ){
        $result->the_post();
        $campiId = get_the_ID();
        $campiTitle = get_the_title();

        $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
        $argsCategorieModalities = array('child_of' => $categorieModalitiesId);
        $categoriesModalities = get_categories($argsCategorieModalities);
        foreach($categoriesModalities as &$category3){

          $argsCourses = array(
            'post_type' => 'cursos',
            'category__and' => array($category1->term_id, $category2->term_id)
          );

          $customQuery = array(
            'relation' => 'AND'
          );

	      array_push($customQuery, array(
            'key' => 'campos_do_curso_curso_ativo',
            'value' => '1',
            'compare' => '=='
          ));

          if ($category3->term_id == 17) { //Distancia
            array_push($customQuery, array(
              'key' => 'campos_modalidade_ead_campipolo',
              'value' => '"' . $campiId . '"',
              'compare' => 'LIKE'
            ));
          }else if ($category3->term_id == 16) { //Presencial
            array_push($customQuery, array(
              'key' => 'campos_modalidade_presencial_campipolo',
              'value' => '"' . $campiId . '"',
              'compare' => 'LIKE'
            ));
          }else if ($category3->term_id == 18) { //Semipresencial
            array_push($customQuery, array(
              'key' => 'campos_modalidade_semipresencial_campipolo',
              'value' => '"' . $campiId . '"',
              'compare' => 'LIKE'
            ));
          }
          $argsCourses['meta_query'] = $customQuery;

          $queryCourses = new WP_Query($argsCourses);

          if($queryCourses->have_posts()) {
            $wpdb->insert($wpdb->prefix . $tablename, array(
              'StudyAreaCategoryId' => $category1->term_id,
              'StudyAreaCategory' => $category1->name,
              'TypeProgramCategoryId' => $category2->term_id,
              'TypeProgramCategory' => $category2->name,
              'CampiPoloId' => $campiId,
              'CampiPolo' => $campiTitle,
              'ModalityCategoryId' => $category3->term_id,
              'ModalityCategory' => $category3->name,
            ));
          }
        }

        wp_reset_postdata();

      } 
    }
  }


?>