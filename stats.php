<section class="stats">
  <ul class="stats__list">
    <?php if( have_rows('conquistas') ): ?>
    <?php while( have_rows('conquistas') ): the_row();
        $conquestImage = get_sub_field('conquista_imagem')['url'];
      ?>
    <li class="stats__list__item">
      <img class="stats__list__item__image lazyload" loading="lazy" src="<?php echo $conquestImage; ?>" alt="Destaques da UVA">
    </li>
    <?php endwhile;?>
    <?php endif;?>
  </ul>

  <!-- <div class="swiper-container swiper3"> -->

  <?php
    $miniSlideEventsNewsList = get_field('mini_slide');
  ?>
  <div class="stats__events-slides">
    <div class="swiper swiper3">
      <div class="swiper-wrapper">
        <?php foreach($miniSlideEventsNewsList as $miniSlideEventsNewsItem) : ?>
        <?php
          $typeSlide = $miniSlideEventsNewsItem->post_type;
          $linkEventOrNotice = get_permalink($miniSlideEventsNewsItem->ID);
        ?>
        <?php if($typeSlide === 'evento') : ?>
        <a href="<?php echo $linkEventOrNotice;?>" class="stats__events-slides__item swiper-slide">
          <?php
            $quantityDaysEvent = 0;
            if(get_field('inicio_do_evento', $miniSlideEventsNewsItem->ID) && get_field('termino_do_evento', $miniSlideEventsNewsItem->ID)) {
              $quantityDaysEvent = 2;
            } else {
              $quantityDaysEvent = 1;
            }
          ?>
          <?php if($quantityDaysEvent > 1) : ?>
          <?php
            $monthObject = (object) [
              '01' => 'JAN',
              '02' => 'FEV',
              '03' => 'MAR',
              '04' => 'ABR',
              '05' => 'MAI',
              '06' => 'JUN',
              '07' => 'JUL',
              '08' => 'AGO',
              '09' => 'SET',
              '10' => 'OUT',
              '11' => 'NOV',
              '12' => 'DEZ'
            ];
            $firstDateEvent = get_field('inicio_do_evento', $miniSlideEventsNewsItem->ID);
            $firstDayEvent = substr($firstDateEvent, 0, 2);
            $firstMonthEvent = substr($firstDateEvent, 3, 2);
            $firstMonthNameEvent = $monthObject->$firstMonthEvent;
          ?>
          <div class="stats__events-slides__item__date">
            <span class="stats__events-slides__item__date__from">
              a partir de
            </span>
            <span class="stats__events-slides__item__date__day">
              <?php echo $firstDayEvent;?>
            </span>
            <span class="stats__events-slides__item__date__month">
              <?php echo $firstMonthNameEvent;?>
            </span>
          </div>
          <?php endif; ?>
          <?php if($quantityDaysEvent <= 1) : ?>
          <?php
             $monthObject = (object) [
              '01' => 'JAN',
              '02' => 'FEV',
              '03' => 'MAR',
              '04' => 'ABR',
              '05' => 'MAI',
              '06' => 'JUN',
              '07' => 'JUL',
              '08' => 'AGO',
              '09' => 'SET',
              '10' => 'OUT',
              '11' => 'NOV',
              '12' => 'DEZ'
            ];
            $firstDateEvent = get_field('dia_do_evento', $miniSlideEventsNewsItem->ID);
            $firstDayEvent = substr($firstDateEvent, 0, 2);
            $firstMonthEvent = substr($firstDateEvent, 3, 2);
            $firstMonthNameEvent = $monthObject->$firstMonthEvent;
          ?>
          <div class="stats__events-slides__item__date">
            <span class="stats__events-slides__item__date__day">
              <?php echo $firstDayEvent;?>
            </span>
            <span class="stats__events-slides__item__date__month">
              <?php echo $firstMonthNameEvent;?>
            </span>
          </div>
          <?php endif;?>
          <div class="stats__events-slides__item__content">
            <h3 class="stats__events-slides__item__content__title">
              <?php
                $titleEvent = $miniSlideEventsNewsItem->post_title;
              ?>
              <?php echo substr($titleEvent, 0, 50) . '...';?>
            </h3>
            <div class="stats__events-slides__item__content__info-event">
              <span class="stats__events-slides__item__content__info-event__hour">
                <?php
                  $groupSchedule = get_field('cronograma', $miniSlideEventsNewsItem->ID);
                  $dateEvent = $groupSchedule['data_do_evento'];
                  $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
                  $firstHourFormatted = substr($firstHour, 0, 5);
                ?>
                <?php echo $firstHourFormatted;?>
              </span>
              <span class="stats__events-slides__item__content__info-event__local">
                <?php
                  $typeEvent = get_field('tipo_de_evento', $miniSlideEventsNewsItem->ID);
                ?>
                <?php if($typeEvent === 'presential') : ?>
                <?php
                  $listCampus = get_field('local',  $miniSlideEventsNewsItem->ID);
                  $firstCampusSelected = $listCampus['0']->post_title;
                ?>
                <?php echo $firstCampusSelected; ?>
                <?php endif;?>
                <?php if($typeEvent === 'online') : ?>
                <?php
                  $transmission = get_field('transmissao',  $miniSlideEventsNewsItem->ID);
                ?>
                Transmissão:
                <?php echo $transmission; ?>
                <?php endif;?>
              </span>
            </div>
          </div>
        </a>
        <?php endif; ?>
        <?php if($typeSlide === 'lista-de-noticias') : ?>
        <?php
            $descriptionNotice = $miniSlideEventsNewsItem->post_title;
            $linkNotice = get_permalink($miniSlideEventsNewsItem->ID);
          ?>
        <li class="stats__events-slides__item stats__events-slides__item--notice swiper-slide">
          <p class="stats__events-slides__item__description">
            <?php echo $descriptionNotice;?>
          </p>
          <a target="_blank" class="stats__events-slides__item__link btn btn--white"
            href="<?php echo $linkNotice;?>">Ver notícia completa</a>
        </li>
        <?php endif;?>
        <?php endforeach;?>
      </div>

      <div class="points">
        <div class="left swiper-button-prev swiper-button-prev2"></div>
        <div class="right swiper-button-next swiper-button-next2"></div>
      </div>
    </div>
  </div>


  <!-- </div> -->
</section>

<style>
section.stats {
    margin: 65px auto 75px;
}
</style>