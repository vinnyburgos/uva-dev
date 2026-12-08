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
            foreach($campusList as $index=>$key){
              if( $index > 0 ){
                $firstCampusSelected .= ', '.$key->post_title;
                $firstCampusItemName .= ', '.$key->post_title;
              }    
            }
            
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
      $showRegForm = get_field('mostrar_formulario_de_inscricao', $eventDataId);
      if($showRegForm || $linkSubscriptionEvent):
    ?>
    <div class="event__inscricao">
      <h2 class="event__subtitle">Quero Participar:</h2>
      <div>
        <?php if($linkSubscriptionEvent): ?>
          <a href="<?php echo $linkSubscriptionEvent;?>" class="btn btn--pink">Já sou aluno</a>
        <?php endif;?>

        <?php //if($showRegForm && !$linkSubscriptionEvent): ?>
          <!-- a href="#inscricaoEvento" id="inscricaoaluno1" rel="modal:open" class="btn btn--pink">Já sou aluno</a -->
        <?php //endif;?>

        <?php if($showRegForm): ?>
        <a href="#inscricaoEvento" id="inscricaoaluno0" rel="modal:open" class="btn btn--pink" onclick="naosouAluno()">Não sou aluno</a>
        <?php endif; ?>

      </div>
    </div>
    <?php endif; ?>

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
    ?>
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
          <p class="schedule__time"><?php echo $initialHourFormatted;?> às <?php echo $finalHourFormatted;?></p>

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

<div id="inscricaoEvento" class="inscricaoevento modal modal--pink event">
  <a href="#inscricaoEvento" rel="modal:close" class="modal__close desktop-only">&times;</a>
  <p class="modal__subtitle desktop-only">Faça sua inscrição no evento</p>
  <p class="modal__subtitle mobile-only">Inscreva-se <br>no evento</p>

  <div class="event__form">
        <div class="wide">
          <div class="inner">
            <form id="event-form-registration" class="modal__form">
              <input type="hidden" id="event-form-event-days" value="<?php if($quantityDaysEvent > 1) { echo '2'; } else { echo '1'; } ?>" />
              <input type="hidden" id="event-form-event-date-init" value="<?php echo $firstDateEvent; ?>" />
              <input type="hidden" id="event-form-event-date-end" value="<?php echo $lastDateEvent; ?>" />
              <input type="hidden" id="event-form-event-time" value="<?php echo $initialHourFormatted;?>h as <?php echo $finalHourFormatted;?>h" />
              <input type="hidden" id="event-form-event-local" value="<?php if ($firstCampusItemName) { echo $firstCampusItemName; } else { echo 'Evento On-line';} ?>" />
              <input type="hidden" id="event-form-event-id" value="<?php echo $eventDataId; ?>" />
              <input type="hidden" id="event-form-event-name" value="<?php echo str_replace('"', '\'', $eventName); ?>" />
              <input type="checkbox" id="event-form-tc" tabindex="6" checked style="display: none;"/>

              
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Vestibular">

        <div class="form__input modal__input">
          <input id="nomeCompletoEvento" required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input id="nomeEvento" required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input modal__input">
          <input id="sobrenomeEvento" required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input modal__input">
          <input id="emailEvento" required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input modal__input">
          <input id="cpfEvento" required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input modal__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input  id="telefoneEvento" required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>
        <div class="form__input modal__input">
        <select required="" id="fdiEvento" name="ingresso" tabindex="-1" class="select2-hidden-accessible" aria-hidden="true">
<option></option><option value="Portador Diploma">Portador de Diploma</option><option value="Transferencia">Transferencia</option><option value="ENEM">ENEM</option><option value="Vestibular">Vestibular</option><option value="Reingresso">Reingresso</option></select>
        </div>
        <div class="form__input modal__input">
          <select id="modalidadeEvento" required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input modal__input">
          <select id="campusEvento" required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input modal__input">
          <select id="cursoEvento" required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input modal__input">
          <select id="turnoEvento" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="disparo_evento_hub()" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--blue">Continuar</button>
                </div>
              
              <!--div class="modal__buttons">
                <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
                
                <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>

              </div-->
            </form>
          </div>
        </div>
      </div>
</div>


<script>
            
function naosouAluno() {
  $('#event-form-registration > div:nth-child(17) > span').css('width', '100%');
  $('#event-form-registration > button').css('height', '50px');
  $('#event-form-registration > button').css('border', 'none');
  $('.event__form').css('margin-bottom', '0');
}

function disparo_evento_hub(){

//REUNE DADOS
var url_string = window.location.href;
var url = new URL(url_string);

var origemEvento = 'UVA | Site | Evento | ' + $('#event-form-event-name').val()

var modal = $('#modalidadeEvento').html();
var tipo = 'grad';

var campusV = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').val();
var campus = 
  $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function () { return $(this).html() == campusV; }).val() +
  '#' +
  campusV
;

var nomeCursoV = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').val();
var curso = 
  $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function () { return $(this).html() == nomeCursoV; }).val() +
  '#' +
  nomeCursoV
;

var turno = $('#turnoEvento').html();
var forma = $('#fdiEvento').html();

var sobrenome = $('#sobrenomeEvento').val();
var nome = 
    $('#nomeEvento').val()  + ' ' + $('#sobrenomeEvento').val();
var cpf = $('#cpfEvento').val();
var email = $('#emailEvento').val();
var cel = $('#telefoneEvento').val();

var landingSource = url.searchParams.get("utm_source");
var landingMedium = url.searchParams.get("utm_medium");
var landingTerm = url.searchParams.get("utm_term");
var landingContent = url.searchParams.get("utm_content");
var landingIP = url.searchParams.get("utm_campaign");

//NAO UTILIZADAS
//var forma = '';

//DISPAROS

if( modal != '' && modal != 'Modalidade'  && cel != ''){
                              //META
                              var userIP = $('#userIP').val();
var sha256 = function sha256(ascii) {
function rightRotate(value, amount) {
  return (value>>>amount) | (value<<(32 - amount));
};

var mathPow = Math.pow;
var maxWord = mathPow(2, 32);
var lengthProperty = 'length'
var i, j; // Used as a counter across the whole file
var result = ''

var words = [];
var asciiBitLength = ascii[lengthProperty]*8;

//* caching results is optional - remove/add slash from front of this line to toggle
// Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
// (we actually calculate the first 64, but extra values are just ignored)
var hash = sha256.h = sha256.h || [];
// Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
var k = sha256.k = sha256.k || [];
var primeCounter = k[lengthProperty];
/*/
var hash = [], k = [];
var primeCounter = 0;
//*/

var isComposite = {};
for (var candidate = 2; primeCounter < 64; candidate++) {
  if (!isComposite[candidate]) {
      for (i = 0; i < 313; i += candidate) {
          isComposite[i] = candidate;
      }
      hash[primeCounter] = (mathPow(candidate, .5)*maxWord)|0;
      k[primeCounter++] = (mathPow(candidate, 1/3)*maxWord)|0;
  }
}

ascii += '\x80' // Append Ƈ' bit (plus zero padding)
while (ascii[lengthProperty]%64 - 56) ascii += '\x00' // More zero padding
for (i = 0; i < ascii[lengthProperty]; i++) {
  j = ascii.charCodeAt(i);
  if (j>>8) return; // ASCII check: only accept characters in range 0-255
  words[i>>2] |= j << ((3 - i)%4)*8;
}
words[words[lengthProperty]] = ((asciiBitLength/maxWord)|0);
words[words[lengthProperty]] = (asciiBitLength)

// process each chunk
for (j = 0; j < words[lengthProperty];) {
  var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
  var oldHash = hash;
  // This is now the undefinedworking hash", often labelled as variables a...g
  // (we have to truncate as well, otherwise extra entries at the end accumulate
  hash = hash.slice(0, 8);
  
  for (i = 0; i < 64; i++) {
      var i2 = i + j;
      // Expand the message into 64 words
      // Used below if 
      var w15 = w[i - 15], w2 = w[i - 2];

      // Iterate
      var a = hash[0], e = hash[4];
      var temp1 = hash[7]
          + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
          + ((e&hash[5])^((~e)&hash[6])) // ch
          + k[i]
          // Expand the message schedule if needed
          + (w[i] = (i < 16) ? w[i] : (
                  w[i - 16]
                  + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15>>>3)) // s0
                  + w[i - 7]
                  + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2>>>10)) // s1
              )|0
          );
      // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
      var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
          + ((a&hash[1])^(a&hash[2])^(hash[1]&hash[2])); // maj
      
      hash = [(temp1 + temp2)|0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
      hash[4] = (hash[4] + temp1)|0;
  }
  
  for (i = 0; i < 8; i++) {
      hash[i] = (hash[i] + oldHash[i])|0;
  }
}

for (i = 0; i < 8; i++) {
  for (j = 3; j + 1; j--) {
      var b = (hash[i]>>(j*8))&255;
      result += ((b < 16) ? 0 : '') + b.toString(16);
  }
}
return result;
};

email_hash = sha256(email);
ph_hash = sha256(cel);
name_hash = sha256(nome);
lastname_hash = sha256(sobrenome);

var utcTimestamp = new Date().getTime();
var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

clientUserAgent = navigator.userAgent;

var data_json_meta = '';
data_json_meta += '{';
data_json_meta += '    "data": [{';
data_json_meta += '        "event_name": "Lead",';
data_json_meta += '        "event_id": "lead_01",';
data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
data_json_meta += '        "action_source": "website",';
data_json_meta += '        "user_data": {';
data_json_meta += '            "em": "' + email_hash + '",';
data_json_meta += '            "ph": "' + ph_hash + '",';
data_json_meta += '            "fn": "' + name_hash + '",';
data_json_meta += '            "ln": "' + lastname_hash + '",';
data_json_meta += '            "client_ip_address": "' + userIP + '",'; 
data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"'; 
data_json_meta += '        }'; 
data_json_meta += '    }]';
data_json_meta += '}'; 


fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
method: 'POST',
headers: {
  'Accept': 'application/json',
  'Content-Type': 'application/json'
},
body: data_json_meta
})
.then(response => response.json())
.then(response => console.log(JSON.stringify(response)))
console.log(data_json_meta);

    var cookies = document.cookie.split(';');
var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
hutk = hutkStr.split('=')[1];

    var dadosHub =
        + '999=' + "999"
        + '&landing=' + 'teste prueba prueba' 
        + '&ies=' + "UVA"
        + '&utmSource=' + landingSource
        + '&utmMedium=' + landingMedium
        + '&utmTerm=' + landingTerm
        + '&utmContent=' + landingContent
        + '&utmIP=' + landingIP
        + '&tipo=' + tipo
        + '&modal=' + modal
        + '&turno=' + turno
        + '&campus=' + campus
        + '&curso=' + curso
        + '&forma=' + forma
        + '&nome=' + 'Prueba '
        + '&sobrenome=' + 'Prueba'
        + '&email=' + email
        + '&cpf=' + cpf
        + '&celular=' + cel
        + '&empresa=' + "."
        + '&hutk=' + hutk
        + '&url_request=' + encodeURIComponent(window.location.href)
    +'';

    console.log(dadosHub);

    // SALVANDO DADOS HUBSPOT
    $.ajax({
        type: "POST",
    async: false,
        url: "https://recursoslab.com/API/Hubspot/contact.php",
        data: dadosHub
    });

    // BANCO INTERNO
    var dadosInternos =
        + '999=' + "999"
        + '&landing=' + origemEvento
        + '&ies=' + "UVA"
        + '&utmSource=' + landingSource
        + '&utmMedium=' + landingMedium
        + '&utmTerm=' + landingTerm
        + '&utmContent=' + landingContent
        + '&utmIP=' + landingIP
        + '&tipo=' + tipo
        + '&modal=' + modal 
        + '&turno=' + turno
        + '&campus=' + campus
        + '&curso=' + curso
        + '&forma=' + forma
        + '&nome=' + nome
        + '&email=' + email
        + '&cpf=' + cpf
        + '&celular=' + cel
        + '&hutk=' + hutk
        + '&url=' + encodeURIComponent(window.location.href)
    +'';

    $.ajax({
        type: "POST",
    	async: false,
        url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
        data: dadosInternos,
        success: function(data) {
        console.log(data);
        //alert(data);

        }
    });


}
}
</script>