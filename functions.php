<?php


if ( ! function_exists( 'ujpn_load_template' ) ) {
  /**
   * Puxa o template Parceiros Nova a partir da pasta parceiro/ do tema.
   */
  function ujpn_load_template() {
    $candidates = array(
      get_stylesheet_directory() . '/parceiro/inc/bootstrap.php',
      get_template_directory() . '/parceiro/inc/bootstrap.php',
    );

    foreach ( $candidates as $bootstrap ) {
      if ( is_readable( $bootstrap ) ) {
        require_once $bootstrap;
        return;
      }
    }
  }
}

ujpn_load_template();


global $post;
function themeStyle() {
  wp_enqueue_style('theme-css', get_template_directory_uri() . '/dist/css/main.css', array(), '1.4.158016', 'all' );
  
  // CSS do LAB copiado para o tema
  wp_enqueue_style(
      'lab-style',
      get_template_directory_uri() . '/dist/css/style-lab.css',
      array(),
      '1.0.1', // versão inicial, incremente conforme atualizar
      'all'
  );
  
  wp_enqueue_script( 'theme-scripts', get_template_directory_uri() . '/dist/js/script.js', array(), '1.6.05', true );
  wp_localize_script('theme-scripts', 'wpAjax', array('ajaxUrl' => admin_url('admin-ajax.php')));
  wp_localize_script('theme-scripts', 'WPURLS', array( 'siteUrl' => get_option('siteurl'), 'templateSlug' => get_single_template(), 'urlTheme' => get_template_directory_uri()));
  wp_enqueue_script('mask-ext', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js', null, null, false);
  wp_deregister_script('jquery-core-js');
  wp_deregister_script('jquery');
  $template = get_page_template();

  if(strpos($template, 'page-simulator.php') !== false){
      wp_enqueue_script('jqueryvalidate', get_template_directory_uri() . '/simulador/tradicional/lib/jquery.validate.js', null, null, true); 
      wp_enqueue_script('func', get_template_directory_uri() . '/simulador/tradicional/lib/functions.js', array(), '1.0.5', true );
      wp_enqueue_script('script1', get_template_directory_uri() . '/simulador/tradicional/js/script1.js', array(), '1.4.8', true ); 
      wp_enqueue_script('controlfront', get_template_directory_uri() . '/simulador/tradicional/controlFront/scriptFront.js', array(), '1.2.2', true );
      wp_enqueue_script('validadores', get_template_directory_uri() . '/simulador/tradicional/lib/validadores.js', array(), '1.0.4', true );
  }

  if(strpos($template, 'page-graduacao.php') !== false){
      wp_enqueue_script('jqueryvalidate', get_template_directory_uri() . '/simulador/tradicional/lib/jquery.validate.js', null, null, true);
      wp_enqueue_script('func', get_template_directory_uri() . '/simulador/tradicional/lib/functions.js', array(), '1.0.2', true );
      wp_enqueue_script('script1', get_template_directory_uri() . '/simulador/tradicional/js/script1.js', array(), '1.4.8', true );
      wp_enqueue_script('controlfront', get_template_directory_uri() . '/simulador/tradicional/controlFront/scriptFront.js', array(), '1.2.2', true );
      wp_enqueue_script('validadores', get_template_directory_uri() . '/simulador/tradicional/lib/validadores.js', array(), '1.0.2', true );
  }

  if(strpos($template, 'page-convênios.php') !== false){
      wp_enqueue_script('jqueryvalidate', get_template_directory_uri() . '/simulador/convenio/lib/jquery.validate.js', null, null, true);
      wp_enqueue_script('func', get_template_directory_uri() . '/simulador/convenio/lib/functions.js', array(), '1.0.210', true );
      wp_enqueue_script('script1', get_template_directory_uri() . '/simulador/convenio/js/script1.js', array(), '1.4.4', true );
      wp_enqueue_script('controlfront', get_template_directory_uri() . '/simulador/convenio/controlFront/scriptFront.js', array(), '1.2.2', true );
      wp_enqueue_script('validadores', get_template_directory_uri() . '/simulador/convenio/lib/validadores.js', array(), '1.0.2', true );
  }
  if(strpos($template, 'page-graduacao.php') !== false){
      wp_enqueue_script('jqueryvalidate', get_template_directory_uri() . '/simulador/convenio/lib/jquery.validate.js', null, null, true);
      wp_enqueue_script('func', get_template_directory_uri() . '/simulador/convenio/lib/functions.js', array(), '1.0.2', true );
      wp_enqueue_script('script1', get_template_directory_uri() . '/simulador/convenio/js/script1.js', array(), '1.4.4', true );
      wp_enqueue_script('controlfront', get_template_directory_uri() . '/simulador/convenio/controlFront/scriptFront.js', array(), '1.2.2', true );
      wp_enqueue_script('validadores', get_template_directory_uri() . '/simulador/convenio/lib/validadores.js', array(), '1.0.2', true );
  }
  if(strpos($template, 'page-medicina.php') !== false){
      wp_enqueue_script('jqueryvalidate', get_template_directory_uri() . '/simulador/convenio/lib/jquery.validate.js', null, null, true);
      wp_enqueue_script('func', get_template_directory_uri() . '/simulador/convenio/lib/functions.js', array(), '1.0.1', true );
      wp_enqueue_script('script1', get_template_directory_uri() . '/dist/js/script1Medicina.js', array(), '1.1.9', true );
      wp_enqueue_script('controlfront', get_template_directory_uri() . '/simulador/convenio/controlFront/scriptFront.js', array(), '1.2.2', true );
      wp_enqueue_script('validadores', get_template_directory_uri() . '/simulador/convenio/lib/validadores.js', array(), '1.0.2', true );
  }
}
add_action('wp_enqueue_scripts', 'themeStyle');
add_action('wp_ajax_nopriv_filter', 'master_filter_ajax');
add_action('wp_ajax_filter', 'master_filter_ajax');

function adicionar_adobe_fonts() {
  wp_enqueue_style('adobe-fonts', 'https://use.typekit.net/fma2duu.css', [], null);
}
add_action('wp_enqueue_scripts', 'adicionar_adobe_fonts');

function master_filter_ajax() {
  $postTypeRequest = $_POST['postType'];
  if($postTypeRequest === 'campi-polos') {
    function filter_ajax_campi() {
      $orderCampi = $_POST['orderBy'];
      $cityName = $_POST['cityName'];
      $loadMore = $_POST['loadMore'];
      $numberPosts = $_POST['numberPosts'];
      $argsCampiPolo = array(
        'post_type' => 'campi-polos',
        'posts_per_page' => 5,
      );
      if($orderCampi) {
        $argsCampiPolo['orderby'] = 'title';
        $argsCampiPolo['order'] = 'ASC';
      }
      if($cityName) {
        $argsCampiPolo['s'] = esc_attr($cityName);
      }
      $hasCampisToLoad = true;
      if($loadMore) {
        $argsCampiPoloWithoutNumberPerPage = $argsCampiPolo;
        $argsCampiPoloWithoutNumberPerPage['posts_per_page'] = -1;
        $queryCampiPoloWithoutNumberPerPage = new WP_Query($argsCampiPoloWithoutNumberPerPage);
        $loadMorePostsCount = $queryCampiPoloWithoutNumberPerPage->post_count - $argsCampiPolo['posts_per_page'];
        $argsCampiPolo['posts_per_page'] = $numberPosts + 5;
        if($queryCampiPoloWithoutNumberPerPage->post_count <= $argsCampiPolo['posts_per_page']) {
          $hasCampisToLoad = false;
        }
      }
      $queryCampiPolos = new WP_Query($argsCampiPolo);
      $argsCampiPoloWithoutNumberPerPage = $argsCampiPolo;
      $argsCampiPoloWithoutNumberPerPage['posts_per_page'] = -1;
      $queryCampiPolosWithoutNumberPerPage = new WP_Query($argsCampiPoloWithoutNumberPerPage);
      esc_html(get_template_part('template-part/pages/campi/campi', 'campi-polo-result', array(
        'numberCampisPolosFound' => $queryCampiPolosWithoutNumberPerPage->post_count,
      )));
      while ( $queryCampiPolos->have_posts() ) : $queryCampiPolos->the_post();
        get_template_part('template-part/pages/campi/campi', 'campi-polo-card', null);
      endwhile; wp_reset_postdata();
      if($queryCampiPolosWithoutNumberPerPage->post_count > 5 && $hasCampisToLoad) :
        esc_html(get_template_part('template-part/pages/campi/campi', 'campi-polo-load-more', array(
          'number-posts-render' => $argsCampiPolo['posts_per_page']
        )));
      endif;
    }
    filter_ajax_campi();
  } else if($postTypeRequest === 'evento') {
      $formatEvent = $_POST['formatEvent'];
      $themeEvent = $_POST['themeEvent'];
      $campusEvent = $_POST['campusEvent'];
      $termSearch = $_POST['termEvent'];
      $loadMore = $_POST['loadMore'];
      $numberPosts = $_POST['numberPosts'];
      $currentDate = $_POST['currentDate'];
      $argsEvents = array(
        'post_type' => 'evento',
        'posts_per_page' => 6,
      );
      $arrCategories = array();
      if((bool)$themeEvent) {
        array_push($arrCategories, $themeEvent);
        $argsEvents['category__and'] = $arrCategories;
      }
      if((bool)$formatEvent) {
        array_push($arrCategories, $formatEvent);
        $argsEvents['category__and'] = $arrCategories;
      }
      if((bool)$termSearch) {
        $argsEvents['s'] = $termSearch;
      }
      $customQuery = array(
        'relation' => 'OR'
      );
      if((bool)$campusEvent) {
        array_push($customQuery, array(
          'key' => 'local',
          'value' => $campusEvent,
          'compare' => 'LIKE'
        ));
      }
      if($currentDate) {
        $currentDate = $currentDate;
        $currentDateToTime = strtotime($currentDate);
        $currentDateToTimeFormatted = date('Y-m-d', $currentDateToTime);

        array_push($customQuery, array(
          'key' => 'dia_do_evento',
          'value' => $currentDateToTimeFormatted,
          'compare' => '>=',
          'type' => 'DATETIME'
        ));
      }
      $argsEvents['meta_query'] = $customQuery;
      $hasEventsToLoad = true;
      if($loadMore) {
        $argsEventsWithoutNumberPerPage = $argsEvents;
        $argsEventsWithoutNumberPerPage['posts_per_page'] = -1;
        $queryEventsWithoutNumberPerPage = new WP_Query($argsEventsWithoutNumberPerPage);
        $loadMorePostsCount = $queryEventsWithoutNumberPerPage->post_count - $argsEvents['posts_per_page'];
        $argsEvents['posts_per_page'] = $numberPosts + 6;
        if($queryEventsWithoutNumberPerPage->post_count <= $argsEvents['posts_per_page']) {
          $hasEventsToLoad = false;
        }
      }
      $queryEvents = new WP_Query($argsEvents);
      $argsEventsWithoutNumberPerPage = $argsEvents;
      $argsEventsWithoutNumberPerPage['posts_per_page'] = -1;
      $queryEventsWithoutNumberPerPage = new WP_Query($argsEventsWithoutNumberPerPage);
      esc_html(get_template_part('template-part/events/events', 'found', array(
        'numberEventsFound' => $queryEventsWithoutNumberPerPage->post_count,
      )));
      $eventsData = get_posts($argsEvents);
      get_template_part('template-part/events/events', 'grid', array('eventsData' => $eventsData));
      if($queryEventsWithoutNumberPerPage->post_count > 5 && $hasEventsToLoad) :
        esc_html(get_template_part('template-part/events/events', 'load-more', array(
          'number-posts-render' => $argsEvents['posts_per_page']
        )));
      endif;
      exit();
  } else if($postTypeRequest === 'evento' && $typeComponent) {
    $formatEvent = $_POST['formatEvent'];
    $themeEvent = $_POST['themeEvent'];
    $campusEvent = $_POST['campusEvent'];
    $termSearch = $_POST['termEvent'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $argsEvents = array(
      'post_type' => 'evento',
      'posts_per_page' => 6,
    );
    $typeComponent = 'calendar';
    $arrCategories = array();
    if((bool)$themeEvent) {
      array_push($arrCategories, $themeEvent);
      $argsEvents['category__and'] = $arrCategories;
    }
    if((bool)$formatEvent) {
      array_push($arrCategories, $formatEvent);
      $argsEvents['category__and'] = $arrCategories;
    }
  } else if($postTypeRequest === 'lista-de-noticias') {
    $formatNotice = $_POST['formatNotice'];
    $themeNotice = $_POST['themeNotice'];
    $campusNotice = $_POST['campusNotice'];
    $termSearch = $_POST['termNotice'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $firstAjax = $_POST['firstAjax'];
    $argsNoticies = array(
      'post_type' => 'lista-de-noticias',
      'posts_per_page' => wp_is_mobile() ? 4 : 8,
    );
    $arrCategories = array();
    if((bool)$themeNotice) {
      array_push($arrCategories, $themeNotice);
      $argsNoticies['category__and'] = $arrCategories;
    }
    if((bool)$formatNotice) {
      array_push($arrCategories, $formatNotice);
      $argsNoticies['category__and'] = $arrCategories;
    }
    if((bool)$termSearch) {
      $argsNoticies['s'] = $termSearch;
    }
    $customQuery = array(
      'relation' => 'OR'
    );
    if((bool)$campusNotice) {
      array_push($customQuery, array(
        'key' => 'noticia_campus',
        'value' => $campusNotice,
        'compare' => 'LIKE'
      ));
    }
    $argsNoticies['meta_query'] = $customQuery;
    if($firstAjax) {
      $argsNoticies['meta_key'] = 'noticia_possui_destaque';
      $argsNoticies['meta_value'] = 'destaque0';
    }
    $hasNoticiesToLoad = true;
    if($loadMore) {
      $argsNoticiesWithoutNumberPerPage = $argsNoticies;
      $argsNoticiesWithoutNumberPerPage['posts_per_page'] = -1;
      $queryNoticiesWithoutNumberPerPage = new WP_Query($argsNoticiesWithoutNumberPerPage);
      $loadMorePostsCount = $queryNoticiesWithoutNumberPerPage->post_count - $argsNoticies['posts_per_page'];
      $argsNoticies['posts_per_page'] = $numberPosts + 4;
      if($queryNoticiesWithoutNumberPerPage->post_count <= $argsNoticies['posts_per_page']) {
        $hasNoticiesToLoad = false;
      }
    }
    $queryNoticies = new WP_Query($argsNoticies);
    $argsNoticiesWithoutNumberPerPage = $argsNoticies;
    $argsNoticiesWithoutNumberPerPage['posts_per_page'] = -1;
    $queryNoticiesWithoutNumberPerPage = new WP_Query($argsNoticiesWithoutNumberPerPage);
    if(!$firstAjax) {
      esc_html(get_template_part('template-part/noticies/noticies', 'found', array(
        'numberNoticiesFound' => $queryNoticiesWithoutNumberPerPage->post_count,
      )));
    }
    $noticiesData = get_posts($argsNoticies);
    get_template_part('template-part/noticies/noticies', 'grid', array('noticiesData' => $noticiesData));
    if($queryNoticiesWithoutNumberPerPage->post_count > 8 && $hasNoticiesToLoad) :
      esc_html(get_template_part('template-part/noticies/noticies', 'load-more', array(
        'number-posts-render' => $argsNoticies['posts_per_page'], 'firstAjax' => $firstAjax
      )));
    endif;
    exit();
  } else if($postTypeRequest === 'postagens') {
    $studyArea = $_POST['studyArea'];
    $show = $_POST['show'];
    $orderBy = $_POST['orderBy'];
    $perDate = $_POST['perDate'];
    $blogSearch = $_POST['blogSearch'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $firstAjax = $_POST['firstAjax'];
    $argsBlog = array(
      'post_type' => 'postagens',
      'posts_per_page' => wp_is_mobile() ? 4 : 12,
    );
    $arrCategories = array();
    if((bool)$studyArea) {
      array_push($arrCategories, $studyArea);
      $argsBlog['category__and'] = $studyArea;
    }
    if((bool)$show) {
      array_push($arrCategories, $show);
      $argsBlog['category__and'] = $arrCategories;
    }
    if((bool)$orderBy) {
      if($orderBy === 'recents') {

      } else if($orderBy === 'relevants') {
        $argsBlog['meta_key'] = 'wpb_post_views_count';
        $argsBlog['orderby'] = 'meta_value_num';
      }
    }
    if((bool)$perDate) {
      if($perDate === 'latest-24hours') {
        $argsBlog['date_query'] = array(
          array(
            'after' => '24 hours ago'
          ),
          );
      } else if($perDate === 'latest-week') {
        $argsBlog['date_query'] = array(
          array(
            'after'     => strtotime( 'previous week Monday' ),
            'before'    => strtotime( 'previous week Friday' )
          ),
          );
      } else if($perDate === 'latest-month') {
        $argsBlog['date_query'] = array(
          array(
            'after'   => '-1 month',
          ),
        );
      } else if($perDate === 'latest-year') {
        $argsBlog['date_query'] = array(
          array(
            'before'   => '-1 year',
          ),
        );
      }
    }
    if((bool)$blogSearch) {
      $argsBlog['s'] = $blogSearch;
    }
    if($firstAjax) {
    }
    $hasBlogToLoad = true;
    if($loadMore) {
      $argsBlogWithoutNumberPerPage = $argsBlog;
      $argsBlogWithoutNumberPerPage['posts_per_page'] = -1;
      $queryBlogWithoutNumberPerPage = new WP_Query($argsBlogWithoutNumberPerPage);
      $loadMorePostsCount = $queryBlogWithoutNumberPerPage->post_count - $argsBlog['posts_per_page'];
      $numberPostsToRender = wp_is_mobile() ? 4 : 12;
      $argsBlog['posts_per_page'] = $numberPosts + $numberPostsToRender;
      if($queryBlogWithoutNumberPerPage->post_count <= $argsBlog['posts_per_page']) {
        $hasBlogToLoad = false;
      }
    }
    $queryBlog = new WP_Query($argsBlog);
    $argsBlogWithoutNumberPerPage = $argsBlog;
    $argsBlogWithoutNumberPerPage['posts_per_page'] = -1;
    $queryBlogWithoutNumberPerPage = new WP_Query($argsBlogWithoutNumberPerPage);
    if(!$firstAjax) {
      esc_html(get_template_part('template-part/blog/blog', 'found', array(
        'numberPosts' => $queryBlogWithoutNumberPerPage->post_count,
        'term' => $blogSearch
      )));
      esc_html(get_template_part('template-part/blog/blog', 'no-result', array(
        'numberPosts' => $queryBlogWithoutNumberPerPage->post_count,
        'term' => $blogSearch
      )));
    }
    $blogData = get_posts($argsBlog);
    get_template_part('template-part/blog/blog', 'grid', array('blogData' => $blogData));
    $showPostsInMobileOrDesktop = wp_is_mobile() ? 4 : 12;
    if($queryBlogWithoutNumberPerPage->post_count > 5 && $hasBlogToLoad) :
      esc_html(get_template_part('template-part/blog/blog', 'load-more', array(
        'number-posts-render' => $argsBlog['posts_per_page'], 'firstAjax' => $firstAjax
      )));
    endif;
    exit();
  } else {
    function filter_ajax() {
      $categoryTypeProgram = $_POST['categoryTypeProgram'];
      $categoryCampiPolo = $_POST['categoryCampiPolo'];
      $categoryModality = $_POST['categoryModality'];
      $categoryStudyArea = $_POST['categoryStudyArea'];
      $courseName = $_POST['courseName'];
      $loadMore = $_POST['loadMore'];
      $numberPosts = $_POST['numberPosts'];
      $orderPosts = $_POST['order'];
      $argsCourses = array(
        'post_type' => 'cursos',
        'posts_per_page' => 6,
        'orderby' => 'title',
          'order'   => 'ASC'
      );
      if($orderPosts) {
        $argsCourses = array(
          'post_type' => 'cursos',
          'posts_per_page' => 6,
          'orderby' => 'title',
          'order'   => 'ASC'
        );
      }
      $arrCategories = array();
      $customQuery = array(
        'relation' => 'AND'
      );
    array_push($customQuery, array(
        'key' => 'campos_do_curso_curso_ativo',
        'value' => '1',
        'compare' => '=='
      ));

      $argsCourses['meta_query'] = $customQuery;
      if((bool)$categoryStudyArea) {
        array_push($arrCategories, $categoryStudyArea);
        $argsCourses['category__and'] = $arrCategories;
      }
      if((bool)$categoryTypeProgram) {
        array_push($arrCategories, $categoryTypeProgram);
        $argsCourses['category__and'] = $arrCategories;
      }
      if((bool)$categoryCampiPolo) {
        if ($categoryModality > 0){
          if ($categoryModality == 17) { //Distancia
            array_push($customQuery, array(
              'key' => 'campos_modalidade_ead_campipolo',
              'value' => '"' . $categoryCampiPolo . '"',
              'compare' => 'LIKE'
            ));
          }else if ($categoryModality == 16) { //Presencial
            array_push($customQuery, array(
              'key' => 'campos_modalidade_presencial_campipolo',
              'value' => '"' . $categoryCampiPolo . '"',
              'compare' => 'LIKE'
            ));
          }else if ($categoryModality == 18) { //Semipresencial
            array_push($customQuery, array(
              'key' => 'campos_modalidade_semipresencial_campipolo',
              'value' => '"' . $categoryCampiPolo . '"',
              'compare' => 'LIKE'
            ));
          }
          $argsCourses['meta_query'] = $customQuery;
        }else{
          $campiPoloFilter = array(
            'relation' => 'OR'
          );
          array_push($campiPoloFilter, array(
            'key' => 'campos_modalidade_ead_campipolo',
            'value' => '"' . $categoryCampiPolo . '"',
            'compare' => 'LIKE'
          ));
          array_push($campiPoloFilter, array(
            'key' => 'campos_modalidade_presencial_campipolo',
            'value' => '"' . $categoryCampiPolo . '"',
            'compare' => 'LIKE'
          ));
          array_push($campiPoloFilter, array(
            'key' => 'campos_modalidade_semipresencial_campipolo',
            'value' => '"' . $categoryCampiPolo . '"',
            'compare' => 'LIKE'
          ));
          array_push($customQuery, $campiPoloFilter);
          $argsCourses['meta_query'] = $customQuery;
        }

      }
      if((bool)$categoryModality) {
        array_push($arrCategories, $categoryModality);
        $argsCourses['category__and'] = $arrCategories;
      }

      if((bool)$courseName) {
        $argsCourses['s'] = esc_attr($courseName);
      }
      $hasCoursesToLoad = true;
      if($loadMore) {
        $argsCoursesWithoutNumberPerPage = $argsCourses;
        $argsCoursesWithoutNumberPerPage['posts_per_page'] = -1;
        $queryCoursesWithoutNumberPerPage = new WP_Query($argsCoursesWithoutNumberPerPage);
        $loadMorePostsCount = $queryCoursesWithoutNumberPerPage->post_count - $argsCourses['posts_per_page'];
        $argsCourses['posts_per_page'] = $numberPosts + 6;
        if($queryCoursesWithoutNumberPerPage->post_count <= $argsCourses['posts_per_page']) {
          $hasCoursesToLoad = false;
        }
      }
      $queryCourses = new WP_Query($argsCourses);
      $argsCoursesWithoutNumberPerPage = $argsCourses;
      $argsCoursesWithoutNumberPerPage['posts_per_page'] = -1;
      $queryCoursesWithoutNumberPerPage = new WP_Query($argsCoursesWithoutNumberPerPage);
      esc_html(get_template_part('courses-filter', null, array(
        'categoryTypeProgram' => $categoryTypeProgram,
        'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
        'categoryCampiPolo' => $categoryCampiPolo,
        'categoryModality' => $categoryModality,
        'categoryStudyArea' => $categoryStudyArea
      )));
      while ( $queryCourses->have_posts() ) : $queryCourses->the_post();
        get_template_part('course-card', null, array(
          'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
          'categoryModality' => $categoryModality
        ));
      endwhile; wp_reset_postdata();
      // if($queryCoursesWithoutNumberPerPage->post_count === 0) :
      //   get_template_part('no-courses-found');
      // endif;
      if($queryCoursesWithoutNumberPerPage->post_count > 6 && $hasCoursesToLoad) :
        esc_html(get_template_part('course-load-more', null, array(
          'number-posts-render' => $argsCourses['posts_per_page']
        )));
      endif;
    }
    filter_ajax();
  }
}

add_filter( 'posts_where', 'title_like_posts_where', 10, 2 );
function title_like_posts_where( $where, $wp_query ) {
global $wpdb;
if ( $post_title_like = $wp_query->get( 'post_title_like' ) ) {
$where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'%' . esc_sql( $wpdb->esc_like( $post_title_like ) ) . '%\'';
}
return $where;
}
  add_action('acf/render_field_settings/type=image', 'add_default_value_to_image_field', 20);
  function add_default_value_to_image_field($field) {
    acf_render_field_setting( $field, array(
      'label'      => __('Imagem padrão','acf'),
      'instructions'  => __('Appears when creating a new post','acf'),
      'type'      => 'image',
      'name'      => 'default_value',
    ));
  }

  function wpb_set_post_views($postID) {
    $count_key = 'wpb_post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if($count==''){
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    }else{
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
//To keep the count accurate, lets get rid of prefetching
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

function wpb_track_post_views ($post_id) {
  if ( !is_single() ) return;
  if ( empty ( $post_id) ) {
      global $post;
      $post_id = $post->ID;
  }
  wpb_set_post_views($post_id);
}
add_action( 'wp_head', 'wpb_track_post_views');

function wpb_get_post_views($postID){
  $count_key = 'wpb_post_views_count';
  $count = get_post_meta($postID, $count_key, true);
  if($count==''){
      delete_post_meta($postID, $count_key);
      add_post_meta($postID, $count_key, '0');
      return "0 View";
  }
  return $count.' Views';
}

function set_test_variable() {
  global $isTestEnvironment;
  $isTestEnvironment = (strpos($_SERVER['HTTP_HOST'], "www.uva.br") === 0 || strpos($_SERVER['HTTP_HOST'], "uva.br") === 0) ? false : true;
}
add_action( 'after_setup_theme', 'set_test_variable' );

function add_newsletter() {

  global $wpdb;
  $wpdb->insert( 'newsletter', array(
      'email' => $_POST['email'],
      'name' => $_POST['name'],
      'created_at' => date('Y-m-d H:i:s')),
      array( '%s', '%s' )
  );

  echo $wpdb->rows_affected;

}

add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'addnewsletter', array(
      'methods' => 'POST',
      'callback' => 'add_newsletter',
    ));
} );

function add_cursosincompany() {

  global $wpdb;
  $wpdb->insert( 'cursosincompany', array(
    'programa' => $_POST['programa'],
    'typeCourse' => $_POST['typeCourse'],
    'course' => $_POST['programa'],
    'modality' => $_POST['modality'],
    'campaigncourse' => $_POST['campaigncourse'],
    'namecourse' => $_POST['namecourse'],
    'surnamecourse' => $_POST['surnamecourse'],
    'emailcourse' => $_POST['emailcourse'],
    'cpfcourse' => $_POST['cpfcourse'],
    'phonecourse' => $_POST['phonecourse'],
    'campuscourse' => $_POST['campuscourse'],
    'tipoprograma' => $_POST['tipoprograma'],
      'created_at' => date('Y-m-d H:i:s')),
      array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
  );

  echo $wpdb->rows_affected;

}

add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'addcursosincompany', array(
      'methods' => 'POST',
      'callback' => 'add_cursosincompany',
    ));
} );


function redirect_uva_tool_menu(){
  echo '<script>window.location.href = "/wp-content/themes/uva-theme/tools/index.php"; </script>';
}

add_action('admin_menu', 'uva_tool_menu');

function uva_tool_menu() {
    add_menu_page( 'redirecting', 'Painel Controle UVA', 'read', 'mock', 'redirect_uva_tool_menu');
}

function get_course_cache() {

  global $wpdb;
  $categoryStudyArea = $_POST['categoryStudyArea'];
  $categoryTypeProgram = $_POST['categoryTypeProgram'];
  $categoryCampiPolo = $_POST['categoryCampiPolo'];
  $categoryModality = $_POST['categoryModality'];

  $stat1 = $wpdb->prepare('SELECT DISTINCT TypeProgramCategoryId, TypeProgramCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\') AND (CampiPoloId = %s OR %s = \'\') AND (ModalityCategoryId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea, $categoryCampiPolo, $categoryCampiPolo, $categoryModality, $categoryModality));
  $stat2 = $wpdb->prepare('SELECT DISTINCT CampiPoloId, CampiPolo FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\') AND (TypeProgramCategoryId = %s OR %s = \'\') AND (ModalityCategoryId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea, $categoryTypeProgram, $categoryTypeProgram, $categoryModality, $categoryModality));
  $stat3 = $wpdb->prepare('SELECT DISTINCT ModalityCategoryId, ModalityCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\') AND (TypeProgramCategoryId = %s OR %s = \'\') AND (CampiPoloId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea, $categoryTypeProgram, $categoryTypeProgram, $categoryCampiPolo, $categoryCampiPolo));

  $rows1 = $wpdb->get_results($stat1);
  $typeProgramCategory = array();
  foreach( $rows1 as $row ) {
    array_push($typeProgramCategory, array('TypeProgramCategoryId' => $row->TypeProgramCategoryId, 'TypeProgramCategory' =>  $row->TypeProgramCategory));
  }

  $rows2 = $wpdb->get_results($stat2);
  $typeCampiPolo = array();
  foreach( $rows2 as $row ) {
    array_push($typeCampiPolo, array('CampiPoloId' => $row->CampiPoloId, 'CampiPolo' =>  $row->CampiPolo));
  }

  $rows3 = $wpdb->get_results($stat3);
  $typeModalityCategory = array();
  foreach( $rows3 as $row ) {
    array_push($typeModalityCategory, array('ModalityCategoryId' => $row->ModalityCategoryId, 'ModalityCategory' =>  $row->ModalityCategory));
  }

  if (count($typeProgramCategory) > 0 && count($typeCampiPolo) > 0 && count($typeModalityCategory) > 0){
    $data = array("TypeProgram" => $typeProgramCategory, "CampiPolo" => $typeCampiPolo, "Modality" => $typeModalityCategory);
  }else{
    $stat1 = $wpdb->prepare('SELECT DISTINCT TypeProgramCategoryId, TypeProgramCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea));
    $stat2 = $wpdb->prepare('SELECT DISTINCT CampiPoloId, CampiPolo FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea));
    $stat3 = $wpdb->prepare('SELECT DISTINCT ModalityCategoryId, ModalityCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache WHERE (StudyAreaCategoryId = %s OR %s = \'\')', array( $categoryStudyArea, $categoryStudyArea));

    $rows1 = $wpdb->get_results($stat1);
    $typeProgramCategory = array();
    foreach( $rows1 as $row ) {
      array_push($typeProgramCategory, array('TypeProgramCategoryId' => $row->TypeProgramCategoryId, 'TypeProgramCategory' =>  $row->TypeProgramCategory));
    }

    $rows2 = $wpdb->get_results($stat2);
    $typeCampiPolo = array();
    foreach( $rows2 as $row ) {
      array_push($typeCampiPolo, array('CampiPoloId' => $row->CampiPoloId, 'CampiPolo' =>  $row->CampiPolo));
    }

    $rows3 = $wpdb->get_results($stat3);
    $typeModalityCategory = array();
    foreach( $rows3 as $row ) {
      array_push($typeModalityCategory, array('ModalityCategoryId' => $row->ModalityCategoryId, 'ModalityCategory' =>  $row->ModalityCategory));
    }

    $data = array("TypeProgram" => $typeProgramCategory, "CampiPolo" => $typeCampiPolo, "Modality" => $typeModalityCategory);
  }

  echo json_encode($data);

}


add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'getcoursecache', array(
      'methods' => 'POST',
      'callback' => 'get_course_cache',
    ));
} );


function add_eadpartner() {

  global $wpdb;
  $wpdb->insert( $wpdb->prefix . 'uva_ead_partner', array(
      'name' => strip_tags($_POST['name']),
      'email' => strip_tags($_POST['email']),
      'phone' => strip_tags($_POST['phone']),
      'place' => strip_tags($_POST['place']),
      'place_detail_available' => $_POST['place_detail_available'] == 'Y' ? '1' : 0,
      'place_detail' => strip_tags($_POST['place_detail']),
      'partner_availability' => strip_tags($_POST['partner_availability']),
      'created_at' => date('Y-m-d H:i:s')),
      array( '%s', '%s' )
  );

  echo $wpdb->rows_affected;

}

add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'addeadpartner', array(
      'methods' => 'POST',
      'callback' => 'add_eadpartner',
    ));
} );


function add_eventregistration() {

  global $wpdb;
  $wpdb->insert( $wpdb->prefix . 'uva_event_registration', array(
      'event_id' => strip_tags($_POST['event_id']),
      'event_name' => strip_tags($_POST['event_name']),
      'name' => strip_tags($_POST['name']),
      'email' => strip_tags($_POST['email']),
      'phone' => strip_tags($_POST['phone']),
      'student' => $_POST['student'] == '1' ? 1 : 0,
      'registration_number' => strip_tags($_POST['registration_number']),
      'cpf' => strip_tags($_POST['cpf']),
      'created_at' => date('Y-m-d H:i:s')),
      array( '%s', '%s' )
  );

  echo $wpdb->rows_affected;

  $message =
  '<!DOCTYPE html>'
  .'<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en">'
  .'<head>'
  .'<title></title>'
  .'<meta http-equiv="Content-Type" content="text/html; charset=utf-8">'
  .'<meta name="viewport" content="width=device-width, initial-scale=1.0"><!--[if mso]><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch><o:AllowPNG/></o:OfficeDocumentSettings></xml><![endif]-->'
  .'<style>* {box-sizing: border-box;}body {margin: 0;padding: 0;}a[x-apple-data-detectors] {color: inherit !important;text-decoration: inherit !important;}#MessageViewBody a {color: inherit;text-decoration: none;}p {line-height: inherit}.desktop_hide,.desktop_hide table {mso-hide: all;display: none;max-height: 0px;overflow: hidden;}.image_block img+div {display: none;}@media (max-width:620px) {.row-6 .column-2 .block-1.social_block .alignment table,.social_block.desktop_hide .social-table {display: inline-block !important;}.image_block img.big,.row-content {width: 100% !important;}.mobile_hide {display: none;}.stack .column {width: 100%;display: block;}.mobile_hide {min-height: 0;max-height: 0;max-width: 0;overflow: hidden;font-size: 0px;}.desktop_hide,.desktop_hide table {display: table !important;max-height: none !important;}.row-6 .column-1 .block-1.paragraph_block td.pad>div {text-align: center !important;font-size: 15px !important;}.row-6 .column-1 .block-1.paragraph_block td.pad {padding: 10px 10px 0 !important;}.row-5 .column-1 .block-1.divider_block td.pad {padding: 10px 10px 5px !important;}.row-5 .column-1 .block-1.divider_block .alignment table {display: inline-table;}.row-4 .column-1 .block-1.paragraph_block td.pad>div,.row-4 .column-3 .block-1.paragraph_block td.pad>div {text-align: center !important;}.row-4 .column-3 .block-1.paragraph_block td.pad,.row-6 .column-2 .block-1.social_block td.pad {padding: 0 10px !important;}.row-4 .column-2 .block-1.image_block td.pad {padding: 5px 15px 0 !important;}.row-4 .column-1 .block-1.paragraph_block td.pad {padding: 20px 10px 0 !important;}.row-6 .column-2 .block-1.social_block .alignment {text-align: right !important;}}</style>'
  .'</head>'
  .'<body style="background-color: #f9f9f9; margin: 0; padding: 0; -webkit-text-size-adjust: none; text-size-adjust: none;">'
  .'<table class="nl-container" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #f9f9f9;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row row-1" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 600px;" width="600">'
  .'<tbody>'
  .'<tr>'
  .'<td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="image_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tr>'
  .'<td class="pad" style="width:100%;padding-right:0px;padding-left:0px;">'
  .'<div class="alignment" align="center" style="line-height:10px"><img class="big" src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/editor_images/MAT_Lead_Eventos_OffLine.png" style="display: block; height: auto; border: 0; width: 600px; max-width: 100%;" width="600" alt="Image" title="Image"></div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'<table class="row row-2" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #ffffff; color: #000000; width: 600px;" width="600">'
  .'<tbody>'
  .'<tr>'
  .'<td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="text_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">'
  .'<tr>'
  .'<td class="pad" style="padding-bottom:10px;padding-left:35px;padding-right:35px;padding-top:40px;">'
  .'<div style="font-family: sans-serif">'
  .'<div class style="font-size: 14px; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 16.8px; color: #014c84; line-height: 1.2;">'
  .'<p style="margin: 0; font-size: 14px; text-align: left; mso-line-height-alt: 16.8px;"><span style="font-size:18px;"><strong>Olá, '.$_POST['name'].'. Tudo bem?&nbsp;</strong></span></p>'
  .'</div></div></td></tr></table></td></tr></tbody></table></td></tr></tbody></table>'
  .'<table class="row row-3" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;"><tbody><tr><td><table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #ffffff; color: #000000; border-bottom: 2px solid #DDDDDD; border-radius: 0 0 20px 20px; width: 600px;" width="600"><tbody><tr><td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 20px; padding-top: 20px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;"><table class="text_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;"><tr><td class="pad" style="padding-bottom:10px;padding-left:40px;padding-right:35px;"><div style="font-family: sans-serif"><div class style="font-size: 14px; font-family: Arial, Helvetica Neue, Helvetica, sans-serif; mso-line-height-alt: 21px; color: #014c84; line-height: 1.5;">'
  .'<p style="margin: 0; mso-line-height-alt: 21px;"><strong>Você acaba de se inscrever no evento '.$_POST['event_name'].'.&nbsp;</strong></p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;">Nele será possível ampliar seus conhecimentos na sua área de interesse e seguir atualizado(a) sobre as grandes tendências do mercado.&nbsp;</p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;">&nbsp;</p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;"><strong>Confira as informações:&nbsp;</strong></p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;"><strong>Dia:</strong> '.$_POST['dateEvent'].' |&nbsp;<strong>Horário:</strong> '.$_POST['time'].' | <strong>Local:</strong> '.$_POST['local'].'&nbsp;</p>'
  .'<p style="margin: 0; text-align: left; mso-line-height-alt: 21px;">&nbsp;</p>'
  .'<p style="margin: 0; text-align: left; mso-line-height-alt: 21px;">Caso tenha interesse, você também poderá se inscrever em outros eventos. Confira a programação completa <strong><a href="https://www.uva.br/eventos/" target="_blank" style="text-decoration: underline; color: #da1d44;" rel="noopener">aqui</a></strong> e participe!&nbsp;</p>'
  .'<p style="margin: 0; text-align: left; mso-line-height-alt: 21px;">&nbsp;</p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;">E ainda tem mais! A partir de agora, você poderá ficar por dentro de tudo o que acontece aqui na UVA através da nossa newsletter. Demais, né?&nbsp;</p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;">&nbsp;</p>'
  .'<p style="margin: 0; mso-line-height-alt: 21px;"><strong>Não deixe de acompanhar!&nbsp;</strong></p>'
  .'</div>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'<table class="row row-4" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-radius: 0; color: #000000; width: 600px;" width="600">'
  .'<tbody>'
  .'<tr>'
  .'<td class="column column-1" width="33.333333333333336%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="paragraph_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">'
  .'<tr>'
  .'<td class="pad" style="padding-left:10px;padding-right:10px;padding-top:34px;">'
  .'<div style="color:#da1d44;direction:ltr;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;font-size:16px;font-weight:400;letter-spacing:0px;line-height:120%;text-align:left;mso-line-height-alt:19.2px;">'
  .'<p style="margin: 0;"><strong>Ficou alguma dúvida?</strong></p>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'<td class="column column-2" width="33.333333333333336%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="image_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tr>'
  .'<td class="pad" style="padding-left:15px;padding-right:15px;padding-top:10px;width:100%;">'
  .'<div class="alignment" align="center" style="line-height:10px"><a href="https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=" target="_blank" style="outline:none" tabindex="-1"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/Whatsapp_contato_v6_2.png" style="display: block; height: auto; border: 0; width: 170px; max-width: 100%;" width="170" alt="Image" title="Image"></a></div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'<td class="column column-3" width="33.333333333333336%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="paragraph_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">'
  .'<tr>'
  .'<td class="pad" style="padding-bottom:5px;padding-right:10px;padding-top:20px;">'
  .'<div style="color:#004b78;direction:ltr;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;font-size:12px;font-weight:400;letter-spacing:0px;line-height:120%;text-align:right;mso-line-height-alt:14.399999999999999px;">'
  .'<p style="margin: 0; margin-bottom: 4px;">Rio de Janeiro: <strong>(21) 2574 8888 </strong></p>'
  .'<p style="margin: 0;">Demais regiões: <strong>0800 024 6172</strong></p>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'<table class="row row-5" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row-content stack" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-radius: 0; color: #000000; width: 600px;" width="600">'
  .'<tbody>'
  .'<tr>'
  .'<td class="column column-1" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="divider_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tr>'
  .'<td class="pad" style="padding-bottom:10px;padding-left:10px;padding-right:10px;padding-top:5px;">'
  .'<div class="alignment" align="center">'
  .'<table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tr>'
  .'<td class="divider_inner" style="font-size: 1px; line-height: 1px; border-top: 1px solid #E3E3E3;"><span>&#8202;</span></td>'
  .'</tr>'
  .'</table>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'<table class="row row-6" align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tbody>'
  .'<tr>'
  .'<td>'
  .'<table class="row-content" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-radius: 0; color: #000000; width: 600px;" width="600">'
  .'<tbody>'
  .'<tr>'
  .'<td class="column column-1" width="25%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="paragraph_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">'
  .'<tr>'
  .'<td class="pad" style="padding-left:10px;padding-right:10px;padding-top:8px;">'
  .'<div style="color:#004b78;direction:ltr;font-family:Arial, Helvetica Neue, Helvetica, sans-serif;font-size:16px;font-weight:700;letter-spacing:0px;line-height:120%;text-align:left;mso-line-height-alt:19.2px;">'
  .'<p style="margin: 0;"><a href="https://www.uva.br" target="_blank" style="text-decoration: none; color: #004b78;" rel="noopener"><strong>UVA.BR</strong></a></p>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'<td class="column column-2" width="75%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">'
  .'<table class="social_block block-1" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">'
  .'<tr>'
  .'<td class="pad" style="padding-left:10px;padding-right:10px;text-align:right;">'
  .'<div class="alignment" align="right">'
  .'<table class="social-table" width="185px" border="0" cellpadding="0" cellspacing="0" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; display: inline-block;">'
  .'<tr>'
  .'<td style="padding:0 0 0 5px;"><a href="https://pt-br.facebook.com/veigadealmeida/" target="_blank"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/Face_4_1.png" width="32" height="32" alt="Facebook" title="Facebook" style="display: block; height: auto; border: 0;"></a></td>'
  .'<td style="padding:0 0 0 5px;"><a href="https://www.instagram.com/uva_oficial" target="_blank"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/Insta_4_1.png" width="32" height="32" alt="Instagram" title="Instagram" style="display: block; height: auto; border: 0;"></a></td>'
  .'<td style="padding:0 0 0 5px;"><a href="https://vm.tiktok.com/ZM8Gqvj28/" target="_blank"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/21.2/UVA/Icones/icone-tiktok.png" width="32" height="32" alt="Tik Tok" title="Tik Tok" style="display: block; height: auto; border: 0;"></a></td>'
  .'<td style="padding:0 0 0 5px;"><a href="https://www.youtube.com/channel/UCp3RDYBlWlw9fcgonTcNDFQ" target="_blank"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/Youtube_4_1.png" width="32" height="32" alt="YouTube" title="YouTube" style="display: block; height: auto; border: 0;"></a></td>'
  .'<td style="padding:0 0 0 5px;"><a href="https://pt.linkedin.com/school/universidade-veiga-de-almeida/" target="_blank"><img src="https://d15k2d11r6t6rl.cloudfront.net/public/users/Integrators/BeeProAgency/404306_383891/Linkedin_4_1.png" width="32" height="32" alt="LinkedIn" title="LinkedIn" style="display: block; height: auto; border: 0;"></a></td>'
  .'</tr>'
  .'</table>'
  .'</div>'
  .'</td>'
  .'</tr>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table>'
  .'</td>'
  .'</tr>'
  .'</tbody>'
  .'</table><!-- End -->'
  .'</body>'
  .'</html>'
  ;

  $to = $_POST['email'];
  $subject = utf8_decode($_POST['name']) . " agradecemos seu interesse na UVA.";
  $headers = array('Content-Type: text/html; charset=UTF-8');

  wp_mail($to, $subject, $message, $headers);

}

add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'addeventregistration', array(
      'methods' => 'POST',
      'callback' => 'add_eventregistration',
    ));
} );


function add_lead() {

  global $wpdb;
  $wpdb->insert( $wpdb->prefix . 'uva_lead', array(
      'name' => strip_tags($_POST['name']),
      //'socialname' => strip_tags($_POST['socialname']),
      'socialname' => isset($_POST['socialname']) ? strip_tags($_POST['socialname']) : '',
      'email' => strip_tags($_POST['email']),
      'phone' => strip_tags($_POST['phone']),
      'cpf' => strip_tags($_POST['cpf']),
      'wayform' => strip_tags($_POST['wayform']),
      'modality' => strip_tags($_POST['modality']),
      'campus' => strip_tags($_POST['campus']),
      'course' => strip_tags($_POST['course']),
      'turn' => strip_tags($_POST['turn']),
      'created_at' => date('Y-m-d H:i:s')),
      array( '%s', '%s' )
  );

  echo $wpdb->rows_affected;

}

add_action( 'rest_api_init', function () {
      register_rest_route( 'api', 'addlead', array(
      'methods' => 'POST',
      'callback' => 'add_lead',
    ));
} );
function tornar_posts_privados_visiveis($posts) {
  global $wp_query;

  // Verifique se 'post_type' está definido para evitar erro de acesso ao índice nulo
  if (isset($wp_query->query['post_type']) && $wp_query->query['post_type'] === 'cursos' && !current_user_can('activate_plugins')) {
      foreach ($posts as $post) {
          // Define o post como publicado, mas mantém o status como privado
          if ($post->post_status === 'private') {
            add_action('wp_head', function () {
              echo '<!--curso privado--><meta name="robots" content="noindex, nofollow" />' . "\n";
            });
            $post->post_status = 'publish';
          }
      }
  }

  return $posts;
}
add_filter('posts_results', 'tornar_posts_privados_visiveis');


ini_set('display_errors','Off');
ini_set('error_reporting', E_ALL );


require_once get_theme_file_path('template-part/template/template-pos-graduacao-e-mba.php');


if ( ! function_exists( 'uj_load_financiamento_bolsa_acf' ) ) {
  /**
   * Puxa do template "financiamento-bolsa.php" apenas o bloco de registro dos
   * campos do ACF (que fica no final daquele arquivo).
   *
   * Antes de incluir, define $GLOBALS['financiamento_bolsa_acf_only'] = true,
   * e assim o corpo do template (get_header(), HTML, get_footer()) é ignorado —
   * só a função financiamento_bolsa_acf_fields() é carregada e executada.
   * Logo depois a flag é desligada, porque o WordPress inclui esse mesmo arquivo
   * de novo (para renderizar a página) e aí o corpo precisa rodar.
   */
  function uj_load_financiamento_bolsa_acf() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
      return;
    }

    $candidates = array(
      get_stylesheet_directory() . '/financiamento-bolsa.php',
      get_template_directory() . '/financiamento-bolsa.php',
    );

    foreach ( $candidates as $template ) {
      if ( is_readable( $template ) ) {
        // Avisa o template para NÃO renderizar o corpo, só o bloco ACF do final.
        $GLOBALS['financiamento_bolsa_acf_only'] = true;

        include $template;

        // Libera o template: o WordPress vai incluir este mesmo arquivo de novo
        // para renderizar a página e aí o corpo precisa rodar normalmente.
        $GLOBALS['financiamento_bolsa_acf_only'] = false;
        break;
      }
    }

    if ( function_exists( 'financiamento_bolsa_acf_fields' ) ) {
      financiamento_bolsa_acf_fields();
    }
  }
}

add_action( 'acf/init', 'uj_load_financiamento_bolsa_acf' );

/**
 * Universidade IA UVA
 * Importa o grupo de campos para o plugin ACF (banco do WordPress),
 * para o grupo aparecer em ACF > Grupos de campos e poder ser editado
 * pelos usuários no painel.
 *
 * Inclua este arquivo AQUI, logo abaixo do bloco da página Financiamento e Bolsa.
 */
$uia_acf_loader = get_template_directory() . '/inc/universidade-ia-acf.php';
if ( is_readable( $uia_acf_loader ) ) {
  require_once $uia_acf_loader;
}


/**
 * Ajuste no admin: a barra inferior do editor de blocos
 * (.admin-ui-navigable-region.interface-interface-skeleton__footer) estava
 * se sobrepondo ao conteúdo da página. Limitamos a altura dela a 3px.
 */
add_action( 'admin_head', function () {
  ?>
  <style id="uj-admin-editor-footer-fix">
    .admin-ui-navigable-region.interface-interface-skeleton__footer,
    .interface-interface-skeleton__footer {
      display: none !important;
      height: 30px !important;
      max-height: 30px !important;
      min-height: 30px !important;
      max-block-size: 3px !important;
      padding: 0 !important;
      margin: 0 !important;
      overflow: hidden !important;
      border: 0 !important;
      box-shadow: none !important;
      background: transparent !important;
    }

    /* Qualquer barra interna do footer não deve empurrar/sobrepor o conteúdo */
    .interface-interface-skeleton__footer > * {
      max-height: 3px !important;
      overflow: hidden !important;
    }
  </style>
  <?php
} );


/* Desativando Schema Customizado de Cursos
function get_page_id_by_title($title) {
    $page = get_posts([
        'post_type' => 'page',
        'title' => $title,
        'numberposts' => 1
    ]);
    return $page ? $page[0]->ID : 0;
}


require_once get_template_directory() . '/inc/schema/schema-cursos.php';
*/