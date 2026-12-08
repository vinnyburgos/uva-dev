<div class="event-list__grid">
  <?php
  $eventList = $args['eventsData'];

  if (!empty($eventList)) {
        usort($eventList, function($a, $b) {
            // Busca a data inicial
            $dateAraw = get_field('inicio_do_evento', $a->ID) ?: get_field('dia_do_evento', $a->ID);
            $dateBraw = get_field('inicio_do_evento', $b->ID) ?: get_field('dia_do_evento', $b->ID);

            // Converte para timestamp
            $timeA = strtotime(str_replace('/', '-', $dateAraw));
            $timeB = strtotime(str_replace('/', '-', $dateBraw));

            // Se as datas forem iguais, mantém a ordem original
            if ($timeA == $timeB) return 0;

            // Retorna o menor primeiro (Ordem Crescente: Maio antes de Outubro)
            return ($timeA > $timeB) ? -1 : 1;
        });
    }

  // Objeto de meses para tradução global
  $monthObject = (object) [
    '01' => 'JAN', '02' => 'FEV', '03' => 'MAR', '04' => 'ABR',
    '05' => 'MAI', '06' => 'JUN', '07' => 'JUL', '08' => 'AGO',
    '09' => 'SET', '10' => 'OUT', '11' => 'NOV', '12' => 'DEZ'
  ];

  foreach($eventList as $eventItem) : 
    // Definições de variáveis do loop
    $inscricao = get_field('mostrar_formulario_de_inscricao', $eventItem->ID);
    $groupSchedule = get_field('cronograma', $eventItem->ID);
    $dateEvent = $groupSchedule['data_do_evento'];
    
    // Checa se é evento de múltiplos dias
    $inicio = get_field('inicio_do_evento', $eventItem->ID);
    $termino = get_field('termino_do_evento', $eventItem->ID);
    $quantityDaysEvent = ($inicio && $termino) ? 2 : 1;

    $thumbnailEvent = get_field('thumbnail_do_evento', $eventItem->ID);
    $thumbnailEventUrl = $thumbnailEvent['url'] ?? '';
    $titleEvent = $eventItem->post_title;
    
    // Horário e Local
    $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'] ?? '';
    $firstHourFormatted = substr($firstHour, 0, 5);
    $listCampus = get_field('local', $eventItem->ID);
    $firstCampusSelected = '';
    
    if($listCampus) {
        $campusNames = array_map(fn($c) => $c->post_title, $listCampus);
        $firstCampusSelected = implode(', ', $campusNames);
    }

    $eventLink = get_permalink($eventItem->ID);
    $typeEvent = get_field('tipo_de_evento', $eventItem->ID);
  ?>

    <?php if($quantityDaysEvent > 1) : ?>
      <div class="event-list__item event-list__item--two-date">
        <div class="event-list__content-left event-list__content-left--two-date">
          <?php
            $fDay = substr($inicio, 0, 2);
            $fMonth = substr($inicio, 3, 2);
            $fMonthName = $monthObject->$fMonth;
          ?>
          <div class="event-list__date event-list__date--initial">
            <span class="event-list__day"><?php echo $fDay;?></span>
            <span class="event-list__month"><?php echo $fMonthName; ?></span>
          </div>
          <div class="event-list__separator">-</div>
          <?php
            $lDay = substr($termino, 0, 2);
            $lMonth = substr($termino, 3, 2);
            $lMonthName = $monthObject->$lMonth;
          ?>
          <div class="event-list__date event-list__date--final">
            <span class="event-list__day"><?php echo $lDay; ?></span>
            <span class="event-list__month"><?php echo $lMonthName;?></span>
          </div>
          <img class="event-list__image" src="<?php echo $thumbnailEventUrl;?>" alt="<?php echo $titleEvent;?>">
        </div>

        <div class="event-list__content-right">
          <h4 class="event-list__title"><?php echo $titleEvent;?></h4>
          <div class="event-list__hour-local event-list__hour-local--two-date">
            <span class="event-list__hour event-list__hour--two-date"><?php echo $firstHourFormatted; ?></span>
            
            <?php if($typeEvent === 'presential') : ?>
              <span class="event-list__local event-list__local--two-date"><?php echo $firstCampusSelected; ?></span>
            <?php elseif($typeEvent === 'online') : 
              $transmission = get_field('transmissao', $eventItem->ID);
              if($transmission): ?>
                <span class="event-list__local event-list__local--two-date">Transmissão: <?php echo $transmission; ?></span>
              <?php endif; 
            endif; ?>
          </div>
          <a href="<?php echo $eventLink;?>" class="event-list__view-event btn btn--blue">
            <?php echo ($inscricao == 1) ? "Inscreva-se" : "Ver Evento"; ?>
          </a>
        </div>
      </div>

    <?php else : ?>
      <div class="event-list__item">
        <div class="event-list__content-left">
          <div class="event-list__date">
            <?php
              $singleDate = get_field('dia_do_evento', $eventItem->ID);
              $sDay = substr($singleDate, 0, 2);
              $sMonth = substr($singleDate, 3, 2);
              $sMonthName = $monthObject->$sMonth;
            ?>
            <span class="event-list__day"><?php echo $sDay;?></span>
            <span class="event-list__month"><?php echo $sMonthName;?></span>
          </div>
          <img class="event-list__image" src="<?php echo $thumbnailEventUrl;?>" alt="<?php echo $titleEvent;?>">
        </div>

        <div class="events__content-right">
          <h4 class="event-list__title"><?php echo $titleEvent;?></h4>
          <div class="event-list__hour-local">
            <span class="event-list__hour"><?php echo $firstHourFormatted; ?></span>
            
            <?php if($typeEvent === 'presential'): ?>
              <span class="event-list__local"><?php echo $firstCampusSelected; ?></span>
            <?php elseif($typeEvent === 'online'): 
              $transmission = get_field('transmissao', $eventItem->ID);
              if($transmission): ?>
                <span class="event-list__local">Transmissão: <?php echo $transmission; ?></span>
              <?php endif;
            endif; ?>
          </div>
          <a href="<?php echo $eventLink;?>" class="event-list__view-event btn btn--blue">
            <?php echo ($inscricao == 1) ? "Inscreva-se" : "Ver Evento"; ?>
          </a>
        </div>
      </div>
    <?php endif;?>

  <?php endforeach;?>
</div>

<style>
  div.modal .modal__subtitle {
      font-weight: 500;
      font-size: 20px;
      line-height: 26px;
      margin: 0 0 -38px;
      text-transform: none;
  }
  /* Corrigido o seletor que parecia um ID de HubSpot mal formatado */
  .hs-button {
      white-space: pre-wrap;
      margin-top: -45px;
  }
</style>