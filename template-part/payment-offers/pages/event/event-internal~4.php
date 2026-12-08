<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $eventData = get_post();
  $eventName = $eventData->post_title;
  $eventDataId = $eventData->ID;
  $bannerEventDesktop = get_field('banner_do_evento_desktop', $eventDataId);
  $bannerEventDesktopUrl = $bannerEventDesktop['url'];
  $bannerEventMobile = get_field('banner_do_evento_mobile');
  $bannerEventMobileUrl = $bannerEventMobile['url'];
?>
<section class="event">
  <div class="event__banner banner">
    <picture>
      <source srcset="<?php echo $bannerEventDesktopUrl;?>" media="(min-width: 900px)">
      <source srcset="<?php echo $bannerEventMobileUrl;?>" media="(max-width: 900px)">
      <img src="<?php echo $bannerEventDesktopUrl;?>" alt="<?php echo $eventName;?>">
    </picture>
  </div>

  <div class="event__body">
    <h1 class="event__title">
      <?php echo $eventName;?>
    </h1>

    <div class="event__share">
      <p>Compartilhe</p>
      <?php
        $currentUrlPost = get_permalink();
      ?>
      <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
        target="_blank" rel="noopener" aria-label="Share on Facebook"><img
          src="<?php echo $pathToImages . '/event-mock/facebook.svg'?>" alt=""></a>
      <a href=""><img src="<?php echo $pathToImages . '/event-mock/instagram.svg'?>" alt=""></a>
      <a href="https://twitter.com/intent/tweet/?text=<?php echo strtoupper(urlencode($eventName));?>&amp;url=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
        target="_blank" rel="noopener" aria-label="Share on Twitter"><img
          src="<?php echo $pathToImages . '/event-mock/twitter.svg'?>" alt=""></a>
      <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(utf8_encode($currentUrlPost));?>&title=<?php echo strtoupper(urlencode($eventName));?>&summary=<?php echo strtoupper(urlencode($eventName));?>&source=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
        target="_blank" rel="noopener" aria-label="Share on LinkedIn">
        <img src="<?php echo $pathToImages . '/event-mock/linkedin.svg'?>" alt=""></a>
    </div>

    <div class="event__top">
      <div class="event__infos">
        <?php
          $groupSchedule = get_field('cronograma', $eventDataId);
          $dateEvent = $groupSchedule['data_do_evento'];
          $quantityDaysEvent = count($dateEvent);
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
        $lastMonthDateEvent = substr($lastDateEvent, 3, 2);
        $lastMonthName = $monthObject->$lastMonthDateEvent;
      ?>
        <?php
      if(get_field('inicio_do_evento', $eventItem->ID) && get_field('termino_do_evento', $eventItem->ID)) {
        $quantityDaysEvent = 2;
      } else {
        $quantityDaysEvent = 1;
      }
      ?>

        <?php if($quantityDaysEvent > 1) : ?>
        <?php
          $firstDateEvent = get_field('inicio_do_evento', $eventItem->ID);
          $firstDayEvent = substr($firstDateEvent, 0, 2);
          $firstMonthEvent = substr($firstDateEvent, 3, 2);
          $firstMonthNameEvent = $monthObject->$firstMonthEvent;
        ?>
        <div class="event__date event__date--range">
          <div class="date__item">
            <p class="date__day">
              <?php echo $firstDayEvent;?>
            </p>
            <p class="date__month">
              <?php echo $firstMonthNameEvent; ?>
            </p>
          </div>
          <?php
            $lastDateEvent = get_field('termino_do_evento', $eventItem->ID);
            $lastDayEvent = substr($lastDateEvent, 0, 2);
            $lastMonthEvent = substr($lastDateEvent, 3, 2);
            $lastMonthNameEvent = $monthObject->$lastMonthEvent;
          ?>
          <div class="date__item">
            <p class="date__day">
              <?php echo $lastDayEvent;?>
            </p>
            <p class="date__month">
              <?php echo $lastMonthNameEvent;?>
            </p>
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
        <?php
          $firstDateEvent = get_field('dia_do_evento', $eventItem->ID);
          $firstDayEvent = substr($firstDateEvent, 0, 2);
          $firstMonthEvent = substr($firstDateEvent, 3, 2);
          $firstMonthNameEvent = $monthObject->$firstMonthEvent;
        ?>
        <div class="event__date">
          <div class="date__item">
            <p class="date__day">
              <?php echo $firstDayEvent;?>
            </p>
            <p class="date__month">
              <?php echo $firstMonthNameEvent;?>
            </p>
          </div>
        </div>
        <?php endif;?>

        <div class="event__additional-infos">
          <?php
            $categoriesEvent = get_the_category();
            function filterCategoryFormat($category) {
              $categoryFormat = get_category_by_slug('tipo-de-evento');
              $categoryFormatId = $categoryFormat->term_id;
              return $category->category_parent === $categoryFormatId;
            }
            $formatCategoryEvent = array_shift(array_filter($categoriesEvent, "filterCategoryFormat"));
            $formatCategoryEventName = $formatCategoryEvent->name;
          ?>
          <p class="event__info">
            <span>Tipo:</span>
            <?php echo $formatCategoryEventName;?>
          </p>
          <?php
            $contactEvent = get_field('contato', $eventDataId);
          ?>
          <p class="event__info">
            <span>Contato:</span>
            <?php echo $contactEvent;?>
          </p>
          <?php
            $categoriesEvent = get_the_category();
            function filterCategoryTheme($category) {
              $categoryTheme = get_category_by_slug('tema');
              $categoryThemeId = $categoryTheme->term_id;
              return $category->category_parent === $categoryThemeId;
            }
            $themeCategoryEvent = array_shift(array_filter($categoriesEvent, "filterCategoryTheme"));
            $themeCategoryEventName = $themeCategoryEvent->name;
          ?>
          <p class="event__info">
            <span>Tema:</span>
            <?php echo $themeCategoryEventName;?>
          </p>
          <?php
            $typeEvent = get_field('tipo_de_evento', $eventDataId);
          ?>
          <?php if($typeEvent === 'presential') : ?>
          <?php
            $campusList = get_field('local', $eventDataId);
            $firstCampusItem = $campusList[0];
            $firstCampusItemName = $firstCampusItem->post_title;
          ?>
          <p class="event__info">
            <span>Onde:</span>
            <?php echo $firstCampusItemName;?>
          </p>
          <?php endif; ?>

          <?php if($typeEvent === 'online') : ?>
          <p class="event__info">
            <span>Onde:</span>
            Evento On-line
          </p>
          <?php
            $transmission = get_field('transmissao', $eventDataId);
          ?>
          <p class="event__info">
            <span>Transmissão:</span>
            <?php echo $transmission;?>
          </p>
          <?php endif; ?>

        </div>
      </div>
	  

      <?php if($typeEvent == 'presential'):?>
	  
	  
	  <?php 
	    $linkMapa = get_field('link_do_mapa', $eventDataId);
		if( $linkMapa && $linkMapa != "" ){ 
	  ?>
		  <div class="event__map">

			<iframe
			  src="<?= $linkMapa ?>"
			  width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
		  </div>
	  <?php } ?>
	  
	  
      <?php endif;?>
      <?php
        $linkSubscriptionEvent = get_field('link_faca_sua_inscricao', $eventDataId);
        if($linkSubscriptionEvent):
      ?>
      <a href="<?php echo $linkSubscriptionEvent;?>" class="btn btn--pink">Faça a sua Inscrição</a>
      <?php endif;?>

      

      <div class="event__image">
        <?php
          $thumbnailEvent = get_field('thumbnail_do_evento');
          $thumbnailEventUrl = $thumbnailEvent['url'];
          $thumbnailEventAltText = $thumbnailEvent['alt'];
        ?>
        <img src="<?php echo $thumbnailEventUrl;?>" alt="<?php echo $thumbnailEventAltText;?>">
      </div>
    </div>
    <?php
      $descriptionEvent = get_field('descricao_do_evento', $eventDataId);
      $showRegForm = get_field('mostrar_formulario_de_inscricao', $eventDataId);
    ?>

    <?php if ($showRegForm == 1) : ?>
      <div class="event__form">
        <div class="wide">
          <div class="inner">
            <h3>PARTICIPE DESTE EVENTO.</h3>
            <p>PREENCHA OS CAMPOS ABAIXO PARA REALIZAR A SUA INSCRIÇÃO.</p>
            <form id="event-form-registration">
              <input type="hidden" id="event-form-event-id" value="<?php echo $eventDataId; ?>" />
              <input type="hidden" id="event-form-event-name" value="<?php echo str_replace('"', '\'', $eventName); ?>" />
              <div class="line-wrapper">
                <div class="form-item">
                  <input type="text" placeholder="NOME COMPLETO" id="event-form-name" maxlength="100" tabindex="1"/>
                </div>
                <div class="form-item">
                  <input type="email" placeholder="E-MAIL" id="event-form-email" maxlength="100" tabindex="2"/>
                </div>
              </div>
              <div class="line-wrapper">
                <div class="form-item">
                  <input type="text" placeholder="CELULAR" id="event-form-phone" maxlength="20" class="info-phone-full" tabindex="3" />
                </div>
                <div class="form-item dual">
                  <select id="event-form-student" tabindex="4">
                    <option value="">ALUNO DA UVA?</option>
                    <option value="1">SIM</option>
                    <option value="0">NÃO</option>
                  </select>
                  <input type="text" placeholder="MATRÍCULA" id="event-form-registration-number" maxlength="11" tabindex="15" class="reg-number"/>
                  <input type="text" placeholder="CPF" id="event-form-cpf" maxlength="50" tabindex="15" class="mask-cpf"/>
                </div>
              </div>
              <div class="checkbox-line">
                <label>
                  <input type="checkbox" id="event-form-tc" tabindex="6" />
                  Li e aceito os <a href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.
                </label>
              </div>
              <div class="button-line">
                <button type="button" id="event-form-submit" tabindex="7">Quero participar!</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div class="event__box">
      <h2 class="event__subtitle">descrição</h2>
      <p class="event__paragraph"><?php echo $descriptionEvent;?></p>
    </div>
    <?php
      $groupSchedule = get_field('cronograma', $eventDataId);
      $scheduleList = $groupSchedule['data_do_evento'];
    ?>
    <?php if($scheduleList) : ?>
    <div class="event__box">
      <h2 class="event__subtitle">Programação</h2>
      <?php
        $groupSchedule = get_field('cronograma', $eventDataId);
        $scheduleList = $groupSchedule['data_do_evento'];
      ?>
      <div class="event__date event__date--schedule" data-active-tab="event-schedule-1">
        <?php $count = 0; ?>
        <?php foreach($scheduleList as $scheduleItem) : ?>
          <?php
            $count++;
            $dateEvent = $scheduleItem['data'];
            $dayEvent = substr($dateEvent, 0, 2);
            $monthDateEvent = substr($dateEvent, 3, 2);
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
            $monthName = $monthObject->$firstMonthDateEvent;
          ?>
          <input type="radio" name="event-schedule" id="event-schedule-<?php echo $count;?>"
            <?php echo $count === 1 ? 'checked' : '';?>>
          <label for="event-schedule-<?php echo $count;?>" class="date__item">
            <p class="date__day"><?php echo $dayEvent;?></p>
            <p class="date__month"><?php echo $monthName;?></p>
          </label>
        <?php endforeach; ?>
      </div>
      <?php
        $groupSchedule = get_field('cronograma', $eventDataId);
        $scheduleList = $groupSchedule['data_do_evento'];
      ?>
      <?php $count = 0; ?>
      <?php foreach($scheduleList as $scheduleItem) : ?>
      <div class="event__schedule" data-tab-content="event-schedule-<?php echo ++$count;?>">
        <?php
          $scheduleEventsDay = $scheduleItem['eventos_do_dia'];
        ?>
        <?php foreach($scheduleEventsDay as $scheduleEventsItem) : ?>
        <?php
          $initialHour = $scheduleEventsItem['horario_de_inicio'];
          $initialHourFormatted = substr($initialHour, 0, 5);
          $finalHour = $scheduleEventsItem['horario_de_termino'];
          $finalHourFormatted = substr($finalHour, 0, 5);
          $description = $scheduleEventsItem['descricao'];
          $participants = $scheduleEventsItem['participantes'];
        ?>
        <div class="schedule__item">
          <p class="schedule__time"><?php echo $initialHourFormatted;?>h as <?php echo $finalHourFormatted;?>h</p>

          <p class="event__paragraph">
            <?php echo $description;?>
            <br /><br />
            <?php if($participants) : ?>
            <span>Participantes:</span>
            <?php
              $numberParticipants = count($participants);
              $countPart = 0;
            ?>
            <?php foreach($participants as $participant) : ?>
            <?php
              $separator = ',';
              if($countPart === $numberParticipants - 1) {
                $separator = '.';
              }
            ?>
            <?php echo $participant['participante'] . $separator;?>
            <?php $countPart++;?>
            <?php endforeach;?>
            <?php endif;?>
          </p>
        </div>
        <?php endforeach;?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php
      $participants = get_field('participantes', $eventDataId);
      if($participants):
    ?>
    <div class="event__box event__box--participants">
      <p class="event__subtitle">Participantes</p>

      <div class="event__participants swiper">
        <div class="swiper-wrapper">
          <?php foreach($participants as $participant) : ?>
          <?php
            $photoParticipant = $participant['foto_do_participante'];
            $photoParticipantUrl = $photoParticipant['url'];
            $photoParticipantAlt = $photoParticipant['alt'];
            $nameParticipant = $participant['nome_do_participante'];
            $aboutParticipant = $participant['sobre_o_participante'];
          ?>
          <div class="participants__item swiper-slide">
            <img class="participants__image" src="<?php echo $photoParticipantUrl; ?>"
              alt="<?php echo $photoParticipantAlt;?>">

            <p class="participants__name"><?php echo $nameParticipant;?></p>

            <p class="event__paragraph"><?php echo $aboutParticipant;?></p>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="swiper-pagination"></div>
      </div>

      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
    <?php
      endif;
      $groupCertificate = get_field('certificado', $eventDataId);
      $aboutCertificate = $groupCertificate['sobre_o_certificado'];
      $linkDownloadCertificate = $groupCertificate['link_para_download'];

      if($aboutCertificate && $linkDownloadCertificate):
    ?>
    <div class="event__box">
      <p class="event__subtitle">Certificado</p>
      <p class="event__paragraph"><?php echo $aboutCertificate;?></p>

      <a href="<?php echo $linkDownloadCertificate;?>" target="_blank" class="btn btn--pink">Download do certificado</a>
    </div>
    <?php endif;?>
  </div>
</section>
