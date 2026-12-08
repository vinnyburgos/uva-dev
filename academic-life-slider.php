<div class="course-suggestions course-suggestions--slider-only">
  <div class="course-suggestions__slider">
    <div class="swiper <?php echo wp_is_mobile() ? '' : 'academic-life-slider';?>">
      <div class="swiper-wrapper">
        <?php
        $args = array(
            'post_type' => 'vida-academica',
            'order' => 'ASC'
        );

        $loop = new WP_Query($args);
		
        while ( $loop->have_posts() ) { 

		    $loop->the_post();
          $vida_academica_thumbnail = get_field('vida-academica-thumbnail');
			    $vida_academica_link = get_field('vida-academica-link');
            
          $titulo = the_title("","",false);
            
          if( $titulo == "Reabertura de Matrícula" ){
            $vida_academica_thumbnail['url'] = "https://i.imgur.com/5g87hPs.jpg";
          }
		  
        ?>
          <div class="swiper-slide">
            <a href="<?php echo $vida_academica_link ?>" class="course-suggestions__course">
              <div class="course__image">
                <img src="<?php echo $vida_academica_thumbnail['url'] ?>" alt="<?php echo $vida_academica_thumbnail['alt'] ?>">
              </div>

              <p class="course__name"><?php the_title();?></p>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>

    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>
</div>