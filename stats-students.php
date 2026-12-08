<section class="stats stats--students">
  <div class="stats__events-slides">
    <div class="swiper swiper3">
      <div class="swiper-wrapper">
        <?php
          $slidesAcademicCalendar = get_field('mini_slide');
        ?>
        <?php if($slidesAcademicCalendar) : ?>
        <?php foreach($slidesAcademicCalendar as $slide) : ?>
        <?php
          $titleCalendar = $slide['title'];
          $dateCalendar = $slide['date'];
          $day = substr($dateCalendar, 0, 2);
          $month = substr($dateCalendar, 3, 2);
          $objectMonth = (object) [
            '01' => 'janeiro',
            '02' => 'fevereiro',
            '03' => 'março',
            '04' => 'abril',
            '05' => 'maio',
            '06' => 'junho',
            '07' => 'julho',
            '08' => 'agosto',
            '09' => 'setembro',
            '10' => 'outubro',
            '11' => 'novembro',
            '12' => 'dezembro'
          ];
          $monthName = $objectMonth->$month;
          $descriptionCalendar = $slide['description'];
          $linkCalendar = $slide['link'];
        ?>
        <div class="stats__events-slides__item swiper-slide">
          <div class="stats__calendar">
            <p class="calendar__title"><?php echo $titleCalendar;?></p>
            <p class="calendar__date"><?php echo $day;?>/<?php echo $monthName;?></p>
            <p class="calendar__text">
              <?php echo $descriptionCalendar;?>
            <p>
          </div>

          <!-- está dentro do slide porque teremos textos de tamanhos diferentes em cada slide -->
          <div class="points">
            <div class="left swiper-button-prev swiper-button-prev2"></div>
            <div class="right swiper-button-next swiper-button-next2"></div>
          </div>

          <a href="<?php echo $linkCalendar;?>" class="stats__link">Ver calendário completo</a>
        </div>
        <?php endforeach;?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>