<?php
  $relatedEvents = $args['relatedEvents'];
  $currentPage = get_post();
?>
<?php if($relatedEvents) : ?>
<section class="more-events <?php echo $currentPage->post_title === 'Blog' ? 'mb-3' : 'mb-0';?>">
  <div class="more-events__container">
    <h1 class="more-events__title">Mais Eventos</h1>
    <ul class="more-events__list">
      <?php foreach($relatedEvents as $relatedEventItem) : ?>
      <?php
        $groupSchedule = get_field('cronograma', $relatedEventItem->ID);
        $relatedEventItemId = $relatedEventItem->ID;
        $titleEvent = $relatedEventItem->post_title;
        $dateEvent = $groupSchedule['data_do_evento'];
        $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
        $firstHourFormatted = substr($firstHour, 0, 5);
        $linkEvent = get_the_permalink($relatedEventItemId);
      ?>
      <a href="<?php echo $linkEvent;?>" class="more-events__item">
        <?php
          $typeDateEvent = get_field('tipo_de_data_de_evento', $relatedEventItem->ID);
        ?>
        <?php if($typeDateEvent === 'single') : ?>
        <?php
          $dayEvent = get_field('dia_do_evento', $relatedEventItem->ID);
          $day = substr($dayEvent, 0, 2);
          $month = substr($dayEvent, 3, 2);
          $objectMonth = (object) [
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
          $monthName = $objectMonth->$month;
        ?>
        <div class="more-events__date">
          <span class="more-events__date__day">
            <?php echo $day;?>
          </span>
          <span class="more-events__date__month">
            <?php echo $monthName;?>
          </span>
        </div>
        <?php endif;?>
        <?php if($typeDateEvent === 'many') : ?>
        <?php
          $initialDayEvent = get_field('inicio_do_evento', $relatedEventItem->ID);
          $initialDay = substr($initialDayEvent, 0, 2);
          $initialMonth = substr($initialDayEvent, 3, 2);
          $objectMonth = (object) [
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
          $initialMonthName = $objectMonth->$initialMonth;

          $finalDayEvent = get_field('termino_do_evento', $relatedEventItem->ID);
          $finalDay = substr($finalDayEvent, 0, 2);
          $finalMonth = substr($finalDayEvent, 3, 2);
          $finalMonthName = $objectMonth->$finalMonth;
        ?>
        <div
          class="more-events__date <?php echo $initialDayEvent && $finalDayEvent ? 'more-events__date--two-date more-events__date--two-date-initial' : '';?>">
          <span class="more-events__date__day">
            <?php echo $initialDay;?>
          </span>
          <span class="more-events__date__month">
            <?php echo $initialMonthName;?>
          </span>
        </div>
        <div
          class="more-events__date <?php echo $initialDayEvent && $finalDayEvent ? 'more-events__date--two-date more-events__date--two-date-final' : '';?>">
          <span class="more-events__date__day">
            <?php echo $finalDay;?>
          </span>
          <span class="more-events__date__month">
            <?php echo $finalMonthName;?>
          </span>
        </div>
        <?php endif;?>
        <div class="more-events__content">
          <p class="more-events__item__title">
            <?php echo substr($titleEvent, 0, 50) . '...';?>
          </p>
          <div class="more-events__footer">
            <span class="more-events__hour">
              <?php echo $firstHourFormatted; ?>
            </span>
            <?php
              $typeEvent = get_field('tipo_de_evento', $relatedEventItem->ID);
            ?>
            <?php if($typeEvent === 'presential') : ?>
            <?php
              $listCampus = get_field('local', $relatedEventItem->ID);
              $firstCampusSelected = $listCampus['0']->post_title;
            ?>
            <span class="more-events__local">
              <?php echo $firstCampusSelected; ?>
            </span>
            <?php endif;?>
            <?php if($typeEvent === 'online') : ?>
            <?php
              $transmission = get_field('transmissao', $relatedEventItem->ID);
            ?>
            <span class="more-events__local">
              Transmissão:
              <?php echo $transmission; ?>
            </span>
            <?php endif;?>
          </div>
        </div>
      </a>
      <?php endforeach;?>
    </ul>
    <?php
      $eventsPageData = get_page_by_path('eventos');
      $linkPageEvents = get_permalink($eventsPageData->ID);
    ?>
    <a href="<?php echo $linkPageEvents;?>" class="more-events__link btn btn--pink mobile-only--flex">Ver todos os
      eventos</a>
  </div>
  <a href="<?php echo $linkPageEvents;?>" class="more-events__link btn btn--pink desktop-only--flex">Ver todos os
    eventos</a>
</section>

<?php endif;?>