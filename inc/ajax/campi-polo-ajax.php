<?php
  function filter_ajax_campi() {
    $orderCampi = $_POST['orderCampi'];
    $cityName = $_POST['cityName'];
    $argsCourses = array(
      'post_type' => 'campi-polos',
      'posts_per_page' => 5,
    );
    if($cityName) {
      $argsCourses['s'] = esc_attr($courseName);
    }
    $queryCampiPolos = new WP_Query($argsCourses);
    while ( $queryCampiPolos->have_posts() ) : $queryCampiPolos->the_post();
      get_template_part('template-part/pages/campi/campi', 'campi-polo-card', null);
    endwhile; wp_reset_postdata();
  }
?>