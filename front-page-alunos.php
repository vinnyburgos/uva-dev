<?php include 'header-students.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Home Alunos 
?>

<div class="main-slider__wrapper">
  <?php include 'slider.php'; ?>
</div>
<!-- include 'stats-students.php'; ?> -->
<?php include 'tradition-home-students.php'; ?>
<?php include 'campus-students.php'; ?>
<?php include 'internships.php'; ?>

<?php
$idPage = get_post();
$newsList = get_field('noticies', $idPage->ID);
$mainNews = $newsList['main_noticie'][0];
$otherNotices = $newsList['other_noticies'];
?>
<section class="happens-in-uva">
  <div class="happens-in-uva__content-left">
    <h2 class="happens-in-uva__content-left__title title-section" style="z-index: 999999;
    position: absolute; margin-top: -97px; font-size: 1.875rem; margin-left:0;">
      Acontece na Uva
    </h2>
    <article class="happens-in-uva__content-left__last-noticie">
      <?php
      $mainNewsImageDesktop = get_field('noticia_imagem_destaque', $mainNews->ID);
      $mainNewsDescription = get_field('noticia_resumo', $mainNews->ID);
      $mainNewsTitle = $mainNews->post_title;
      $mainNewsLink = get_permalink($mainNews->ID);
      ?>
      <div class="happens-in-uva__content-left__last-noticie__image desktop" overlay-linear>
        <img src="<?php echo $mainNewsImageDesktop; ?>" alt="">
      </div>

      <div class="happens-in-uva__content-left__last-noticie__image mobile" overlay-linear>
        <img src="<?php echo $mainNewsImageDesktop; ?>" alt="Última Notícia">
      </div>
      <div class="happens-in-uva__content-left__last-noticie__content">
        <h3 class="happens-in-uva__content-left__last-noticie__content__title">
          <?php echo $mainNewsTitle; ?>
        </h3>
        <p class="happens-in-uva__content-left__last-noticie__content__short-description">
          <?php echo $mainNewsDescription; ?>
        </p>
      </div>
      <a target="" class="happens-in-uva__content-left__last-noticie__link btn btn--white-transparent"
        href="<?php echo $mainNewsLink; ?>">
        Ver notícia completa
      </a>
    </article>
  </div>
  <div class="happens-in-uva__content-right">
    <?php
    $homePageData = get_post();
    $eventsSelecteds = get_field('events', $homePageData->ID);
    ?>
    <?php if ($eventsSelecteds): ?>
      <ul class="happens-in-uva__content-right__event-list">
        <h2 class="happens-in-uva__content-right__event-list__title">
          Eventos
        </h2>
        <?php foreach ($eventsSelecteds as $eventItem) : ?>
          <?php
          $titleEvent = $eventItem->post_title;
          $typeDateEvent = get_field('tipo_de_data_de_evento', $eventItem->ID);
          $linkEvent = get_permalink($eventItem->ID);
          ?>
          <?php if ($typeDateEvent === 'single') : ?>
            <a class="happens-in-uva__content-right__event-list__link" href="<?php echo $linkEvent; ?>" target="">
              <li class="happens-in-uva__content-right__event-list__item">
                <div class="happens-in-uva__content-right__event-list__item__date">
                  <?php
                  $dateEvent = get_field('dia_do_evento', $eventItem->ID);
                  $day = substr($dateEvent, 0, 2);
                  $month = substr($dateEvent, 3, 2);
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
                  <span class="happens-in-uva__content-right__event-list__item__date__day">
                    <?php echo $day; ?>
                  </span>
                  <span class="happens-in-uva__content-right__event-list__item__date__month">
                    <?php echo $monthName; ?>
                  </span>
                </div>
                <div class="happens-in-uva__content-right__event-list__item__content">
                  <h3 class="happens-in-uva__content-right__event-list__item__content__title">
                    <?php echo $titleEvent; ?>
                  </h3>
                  <div class="happens-in-uva__content-right__event-list__item__content__info-event">
                    <span class="happens-in-uva__content-right__event-list__item__content__info-event__hour">
                      <?php
                      $groupSchedule = get_field('cronograma', $eventItem->ID);
                      $dateEvent = $groupSchedule['data_do_evento'];
                      $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
                      $firstHourFormatted = substr($firstHour, 0, 5);
                      ?>
                      <?php echo $firstHourFormatted; ?>
                    </span>
                    <span class="happens-in-uva__content-right__event-list__item__content__info-event__local">
                      <?php
                      $typeEvent = get_field('tipo_de_evento', $eventItem->ID);
                      ?>
                      <?php if ($typeEvent === 'presential') : ?>
                        <?php
                        $listCampus = get_field('local', $eventItem->ID);
                        $firstCampusSelected = $listCampus['0']->post_title;
                        ?>
                        <?php echo $firstCampusSelected; ?>
                      <?php endif; ?>
                      <?php if ($typeEvent === 'online') : ?>
                        <?php
                        $transmission = get_field('transmissao', $eventItem->ID);
                        ?>
                        Transmissão:
                        <?php echo $transmission; ?>
                      <?php endif; ?>
                    </span>
                  </div>
                </div>
              </li>
              <a>
              <?php endif; ?>
              <?php if ($typeDateEvent === 'many') : ?>
                <a class="happens-in-uva__content-right__event-list__link" href="<?php echo $linkEvent; ?>" target="">
                  <li class="happens-in-uva__content-right__event-list__item">
                    <div class="happens-in-uva__content-right__event-list__item__date">
                      <span class="happens-in-uva__content-right__event-list__item__date__from">a partir de</span>
                      <?php
                      $dateEvent = get_field('inicio_do_evento', $eventItem->ID);
                      $day = substr($dateEvent, 0, 2);
                      $month = substr($dateEvent, 3, 2);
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
                      <span
                        class="happens-in-uva__content-right__event-list__item__date__day <?php echo $typeDateEvent === 'many' ? 'happens-in-uva__content-right__event-list__item__date__day--multiply' : ''; ?>">
                        <?php echo $day; ?>
                      </span>
                      <span class="happens-in-uva__content-right__event-list__item__date__month">
                        <?php echo $monthName; ?>
                      </span>
                    </div>
                    <div class="happens-in-uva__content-right__event-list__item__content">
                      <h3 class="happens-in-uva__content-right__event-list__item__content__title">
                        <?php echo $titleEvent; ?>
                      </h3>
                      <div class="happens-in-uva__content-right__event-list__item__content__info-event">
                        <span class="happens-in-uva__content-right__event-list__item__content__info-event__hour">
                          <?php
                          $groupSchedule = get_field('cronograma', $eventItem->ID);
                          $dateEvent = $groupSchedule['data_do_evento'];
                          $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
                          $firstHourFormatted = substr($firstHour, 0, 5);
                          ?>
                          <?php echo $firstHourFormatted; ?>
                        </span>
                        <span class="happens-in-uva__content-right__event-list__item__content__info-event__local">
                          <?php
                          $typeEvent = get_field('tipo_de_evento', $eventItem->ID);
                          ?>
                          <?php if ($typeEvent === 'presential') : ?>
                            <?php
                            $listCampus = get_field('local', $eventItem->ID);
                            $firstCampusSelected = $listCampus['0']->post_title;
                            ?>
                            <?php echo $firstCampusSelected; ?>
                          <?php endif; ?>
                          <?php if ($typeEvent === 'online') : ?>
                            <?php
                            $transmission = get_field('transmissao', $eventItem->ID);
                            ?>
                            Transmissão:
                            <?php echo $transmission; ?>
                          <?php endif; ?>
                        </span>
                      </div>
                    </div>
                  </li>
                  <a>
                  <?php endif; ?>
                <?php endforeach; ?>
                <?php
                $eventsPageData = get_page_by_path('eventos');
                $linkPageEvents = get_permalink($eventsPageData->ID);
                ?>
                <a class="happens-in-uva__content-right__event-list__view-all-events btn btn--pink" style="margin-left: 756px;"
                  href="<?php echo $linkPageEvents; ?>" target="">
                  Ver todos os eventos</a>
      </ul>
    <?php else: ?>
      <ul class="happens-in-uva__content-right__event-list">
        <h2 class="happens-in-uva__content-right__event-list__title">
          EVENTOS
        </h2>
        <p>Nenhum evento dispomível.</p>
      </ul>
    <?php endif; ?>
    <ul class="happens-in-uva__content-right__last-noticies-list" style="display: inline-flex; height: 132px; margin-left: 45px!important; width: 349px;">
      <?php foreach (array_slice($otherNotices, 0, 2) as $otherNoticeItem) : ?>
        <?php
        $otherNoticeImageDesktop = get_field('noticia_imagem_destaque', $otherNoticeItem->ID);
        $otherNoticeDescription = get_field('noticia_resumo', $otherNoticeItem->ID);
        $otherNoticeTitle = $otherNoticeItem->post_title;
        $otherNoticeLink = get_permalink($otherNoticeItem->ID);
        ?>
        <li class="happens-in-uva__content-right__last-noticies-list__post">
          <img class="happens-in-uva__content-right__last-noticies-list__post__image desktop-only "
            src="<?php echo $otherNoticeImageDesktop; ?>" alt="Notícia">
          <img class="happens-in-uva__content-right__last-noticies-list__post__image mobile-only"
            src="<?php echo $otherNoticeImageDesktop; ?>" alt="Notícia">
          <div class="happens-in-uva__content-right__last-noticies-list__post__content">
            <p class="happens-in-uva__content-right__last-noticies-list__post__content__title">
              <?php echo $otherNoticeItem->post_title; ?>
            </p>
            <a target=""
              class="happens-in-uva__content-right__last-noticies-list__post__content__link btn btn--white-transparent"
              href="<?php echo $otherNoticeLink; ?>">
              Ver notícia completa
            </a>
          </div>
        </li>
      <?php endforeach; ?>
      <?php
      $dataPageListNotices = get_page_by_path('noticias');
      $linkPageListNotices = get_permalink($dataPageListNotices->ID);
      ?>
      <a target="" class="happens-in-uva__content-right__last-noticies-list__view-all-noticies btn btn--blue" style="margin-left: -821px; margin-top: 191px; margin-right: 136px; white-space: nowrap; transform: translateX(-28px); padding: 20px; background: #E60073;"
        href="<?php echo $linkPageListNotices; ?>">
        Ver todas as notícias</a>
    </ul>
  </div>
</section>

<section class="our-network">
  <div class="our-network__container">
    <div class="our-network__content-left">
      <header class="our-network__content-left__header">
        <h1 class="our-network__content-left__header__title title-section circle-title circle-title--yellow">
          Faça parte da nossa rede
        </h1>
        <div class="our-network__content-left__header__socials">
          <p class="our-network__content-left__header__socials__text">
            Fique por dentro de todas as novidades, campanhas e anúncios em
            nossas redes sociais.
          </p>
          <ul class="our-network__content-left__header__socials__list">
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.facebook.com/veigadealmeida">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'facebook-icon-pink.svg'; ?>" alt="Facebook UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://vm.tiktok.com/ZM8Gqvj28/">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'tiktok-icon-pink.svg'; ?>" alt="TikTok UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.youtube.com/user/UVAveigadealmeida">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'youtube-icon-pink.svg'; ?>" alt="Youtube UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.linkedin.com/edu/school?id=10734">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'linkedin-icon-pink.svg'; ?>" alt="Linkedin UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.instagram.com/uva_oficial/">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'instagram-icon-pink.svg'; ?>" alt="Instagram UVA">
              </a>
            </li>
          </ul>
        </div>
      </header>
      <div class="our-network__content-left__instagram">
        <!--?php echo do_shortcode('[instagram-feed]'); ?-->
      </div>
    </div>
    <div class="our-network__content-right">
      <h2 class="our-network__content-right__title title-section circle-title circle-title--yellow">
        Blog Uva
      </h2>
      <?php if (have_rows('blog_uva')) : ?> <ul class="our-network__content-right__posts-list">
          <?php
          //$blogUvaList = get_field('blog_uva');
          $blogUvaList = new WP_Query(array(
            'post_type' => 'postagens',
            'post_status' => array('publish'),
            'posts_per_page' => 3,
            'orderby' => 'publish_date',
            'order' => 'DESC',
          ));
          ?>
          <?php while ($blogUvaList->have_posts()) : ?>
            <?php
            $blogUvaList->the_post();
            $imageNoticie = get_field('thumbnail_mobile');
            $imageNoticieUrl = $imageNoticie['url'];
            $imageNoticieAlt = $imageNoticie['alt'];
            $descriptionNoticie = get_field('resumo');
            $linkNoticie = get_permalink();
            $titleNotice = get_the_title();
            ?>
            <li class="our-network__content-right__posts-list__post">
              <!-- <img class="our-network__content-right__posts-list__post__image"
            src="<?php echo $pathToImages . 'posts-mock/noticia-imagem-1.png'; ?>" alt="Notícia"> -->
              <img width="170" height="auto" class="our-network__content-right__posts-list__post__image" src="<?php echo $imageNoticieUrl; ?>"
                alt="<?php echo $imageNoticieAlt; ?>">
              <div class="our-network__content-right__posts-list__post__content">
                <p class="our-network__content-right__posts-list__post__content__short-description">
                  <?php echo $titleNotice; ?>
                </p>
                <a class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent"
                  href="<?php echo $linkNoticie; ?>">
                  Ver conteúdo
                </a>
              </div>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php endif; ?>
      <a class="our-network__content-right__view-all-content btn btn--blue"
        href="/blog/">
        Ver todos os conteúdos
      </a>
    </div>
  </div>
</section>

<?php include 'doubts.php'; ?>
<!--<?php include 'common-questions.php'; ?> -->

<?php include 'modais.php'; ?>

<?php get_footer(); ?>

<style>
  .happens-in-uva__content-left__last-noticie__content__short-description {
    margin-bottom: -9px;
  }

  .happens-in-uva__content-right__last-noticies-list {
    max-width: 984px;
    margin-top: 143px !important;
  }

  .happens-in-uva__content-right__last-noticies-list__post__content__title {
    margin-top: -67px;
  }

  .happens-in-uva__content-left__last-noticie__image {
    top: -35px !important;
  }

  .happens-in-uva__content-right__last-noticies-list__post {
    margin-top: -44px;
  }

  .happens-in-uva__content-right {
    padding-bottom: 209px !important;
    margin-bottom: 151px!important;
  }

  .happens-in-uva__content-right__event-list__view-all-events {
    margin-left: 761px
  }
  .happens-in-uva__content-right__event-list__title {
    color: #004b78;
  }

  .our-network__container {
    padding: 0;
  }

  .our-network__content-left__header {
    display: block;
  }

  .our-network__content-left__header__title.circle-title--yellow {
    font-size: 46px;
    text-align: left;
    margin-left: 0;
  }

  p.our-network__content-left__header__socials__text {
    font-size: 22px;
    line-height: 26px;
  }

  .our-network__content-left__header__socials__list {
    margin-top: 0px;
    margin-left: 0px;
  }

  .our-network__content-left__header__socials {
    margin-left: 0;
  }

  .our-network__content-left {
    -webkit-box-flex: 0.35;
    flex: 0.35;
    -ms-flex: 0.35;
  }

  .our-network__content-right {
    top: 8px;
  }

  .our-network__content-right__title {
    margin-top: 0;
  }

  .our-network__content-right__posts-list__post__image {
    width: 100%;
    height: auto;
  }

  .our-network__content-right__posts-list__post {
    padding-bottom: 0;
    border-bottom: none;
    margin-top: 0;
  }

  @media (min-width: 900px) {
    .our-network, .section-duvidas {
      margin-top: 0;
    }

    .our-network__content-right__posts-list {
      gap: 30px;
      flex-direction: row;
      margin-top: 2.15rem;
    }
  }

</style>