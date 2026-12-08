<div class="event-list__grid">
  <?php
    $eventList = $args['eventsData'];
  ?>
  <?php foreach($eventList as $eventItem) : ?>
  <?php
  $inscricao = get_field('mostrar_formulario_de_inscricao', $eventItem->ID);
  
  $groupSchedule = get_field('cronograma', $eventItem->ID);
  $dateEvent = $groupSchedule['data_do_evento'];
  $quantityDaysEvent = 0;
  if(get_field('inicio_do_evento', $eventItem->ID) && get_field('termino_do_evento', $eventItem->ID)) {
    $quantityDaysEvent = 2;
  } else {
    $quantityDaysEvent = 1;
  }
  $thumbnailEvent = get_field('thumbnail_do_evento', $eventItem->ID);
  $thumbnailEventUrl = $thumbnailEvent['url'];
  $titleEvent = $eventItem->post_title;
  $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
  $firstHourFormatted = substr($firstHour, 0, 5);
  $listCampus = get_field('local', $eventItem->ID);
  $firstCampusSelected = $listCampus[0]->post_title;
  $eventLink = get_permalink($eventItem->ID);
  $dateEventNew = get_field('dia_do_evento', $eventItem->ID);
  $typeEvent = get_field('tipo_de_evento', $eventItem->ID);
?>
  <?php
  $firstDateEvent = $dateEvent[0]['data'];
  $firstDayEvent = substr($firstDateEvent, 0, 2);
  $lastDateEvent = $dateEvent[$quantityDaysEvent - 1]['data'];
  $lastDayEvent = substr($lastDateEvent, 0, 2);
  $firstMonthDateEvent = substr($firstDateEvent, 3, 2);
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
  $firstMonthName = $monthObject->$firstMonthDateEvent;
  $lastMonthDateEvent = substr($lastDateEvent, 4, 2);
  $lastMonthName = $monthObject->$lastMonthDateEvent;
?>
  <?php if($quantityDaysEvent > 1) : ?>
  <div class="event-list__item event-list__item--two-date">
    <div class="event-list__content-left event-list__content-left--two-date">
      <?php
        $firstDateEvent = get_field('inicio_do_evento', $eventItem->ID);
        $firstDayEvent = substr($firstDateEvent, 0, 2);
        $firstMonthEvent = substr($firstDateEvent, 3, 2);
        $firstMonthNameEvent = $monthObject->$firstMonthEvent;
      ?>
      <div class="event-list__date event-list__date--initial">
        <span class="event-list__day">
          <?php echo $firstDayEvent;?>
        </span>
        <span class="event-list__month">
          <?php echo $firstMonthNameEvent; ?>
        </span>
      </div>
      <div class="event-list__separator">
        -
      </div>
      <?php
        $lastDateEvent = get_field('termino_do_evento', $eventItem->ID);
        $lastDayEvent = substr($lastDateEvent, 0, 2);
        $lastMonthEvent = substr($lastDateEvent, 3, 2);
        $lastMonthNameEvent = $monthObject->$lastMonthEvent;
      ?>
      <div class="event-list__date event-list__date--final">
        <span class="event-list__day">
          <?php echo $lastDayEvent; ?>
        </span>
        <span class="event-list__month"><?php echo $lastMonthNameEvent;?></span>
      </div>
      <img class="event-list__image" src="<?php echo $thumbnailEventUrl;?>" alt="<?php echo $titleEvent;?>">
    </div>
    <div class="event-list__content-right ">
      <h4 class="event-list__title"><?php echo $titleEvent;?></h4>
      <div class="event-list__hour-local event-list__hour-local--two-date">
        <span class="event-list__hour event-list__hour--two-date">
          <?php echo $firstHourFormatted; ?>
        </span>
        <?php
          $typeEvent = get_field('tipo_de_evento', $eventItem->ID);
        ?>
        <?php if($typeEvent === 'presential') : ?>
        <span class="event-list__local event-list__local--two-date">
          <?php echo $firstCampusSelected; ?>
        </span>
        <?php endif;?>
        <?php if($typeEvent === 'online') : ?>
        <?php
          $transmission = get_field('transmissao', $eventItem->ID);
          if($transmission):
        ?>
        <span class="event-list__local event-list__local--two-date">
          Transmissão:
          <?php echo $transmission; ?>
        </span>
        <?php
          endif;
          endif;
        ?>
      </div>
      <a href="<?php echo $eventLink;?>" class="event-list__view-event btn btn--blue">
      <?php
        if ($inscricao == 1) {
          echo "Inscreva-se";
        } else {
        echo "Ver Evento";
        }
        ?>
      </a>
    </div>
  </div>
  <?php endif;?>
  <?php if($quantityDaysEvent <= 1) : ?>
  <?php
  $firstDateEvent = $dateEvent[0]['data'];
  $firstDayEvent = substr($firstDateEvent, 0, 2);
  $firstMonthDateEvent = substr($firstDateEvent, 3, 2);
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
  $firstMonthName = $monthObject->$firstMonthDateEvent;
?>
  <div class="event-list__item">
    <div class="event-list__content-left">
      <div class="event-list__date">
        <span class="event-list__day">
          <?php
            $firstDateEvent = get_field('dia_do_evento', $eventItem->ID);
            $firstDayEvent = substr($firstDateEvent, 0, 2);
            $firstMonthEvent = substr($firstDateEvent, 3, 2);
            $firstMonthNameEvent = $monthObject->$firstMonthEvent;
          ?>
          <?php echo $firstDayEvent;?>
        </span>
        <span class="event-list__month">
          <?php echo $firstMonthNameEvent;?>
        </span>
      </div>
      <img class="event-list__image" src="<?php echo $thumbnailEventUrl;?>" alt="<?php echo $titleEvent;?>">
    </div>
    <div class="events__content-right">
      <h4 class="event-list__title"><?php echo $titleEvent;?></h4>
      <div class="event-list__hour-local">
        <span class="event-list__hour">
          <?php echo $firstHourFormatted; ?>
        </span>
        <?php if($typeEvent === 'presential'): ?>
        <span class="event-list__local">
          <?php echo $firstCampusSelected; ?>
        </span>
        <?php endif;?>
        <?php if($typeEvent === 'online'): ?>
        <?php
          $transmission = get_field('transmissao', $eventItem->ID);
          if($transmission):
        ?>
        <span class="event-list__local">
          Transmissão:
          <?php echo $transmission; ?>
        </span>
        <?php
          endif;
          endif;
        ?>
      </div>
      <a href="<?php echo $eventLink;?>" class="event-list__view-event btn btn--blue">
      <?php
        if ($inscricao == 1) {
          echo "Inscreva-se";
        } else {
        echo "Ver Evento";
        }
        ?>
  
      </a>
    </div>
    

  </div>
  <?php endif;?>
  <?php endforeach;?>

</div>

<?php
$eventList = $args['eventsData'];
?>
<?php foreach($eventList as $eventItem) : ?>
<?php
  $groupSchedule = get_field('cronograma', $eventItem->ID);
?>
<?php endforeach;?>