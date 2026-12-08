<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Home 
?>

<div class="main-slider__wrapper">
  <?php include 'slider.php'; ?>
</div>
<?php include 'stats.php'; ?>
<?php include 'tradition.php'; ?>
<?php include 'campus.php'; ?>
<?php include 'registration.php'; ?>

<?php include 'template-part/depoimentos.php';  ?>

<?php
$idPage = get_post();
$newsList = get_field('noticies', $idPage->ID);
$mainNews = $newsList['main_noticie'][0];
$otherNotices = $newsList['other_noticies'];
?>
<section class="happens-in-uva">
  <div class="happens-in-uva__content-left">
    <h2 class="happens-in-uva__content-left__title title-section" style="position: absolute; z-index: 999; color: #fff; margin-top: -100px; margin-left: 1px; left: 35px;">
      Acontece na Uva
    </h2>
    <article class="happens-in-uva__content-left__last-noticie">
      <?php
      $mainNewsImageDesktop = get_field('noticia_imagem_destaque', $mainNews->ID);
      $mainNewsDescription = get_field('noticia_resumo', $mainNews->ID);
      $mainNewsTitle = $mainNews->post_title;
      $mainNewsLink = get_permalink($mainNews->ID);
      ?>
      <div class="happens-in-uva__content-left__last-noticie__image desktop" overlay-linear style="margin-top: -51px;">
        <img class="lazyload" loading="lazy" src="<?php echo $mainNewsImageDesktop; ?>" alt="Última Notícia Desktop">
      </div>

      <div class="happens-in-uva__content-left__last-noticie__image mobile" overlay-linear>
        <img class="lazyload" loading="lazy" src="<?php echo $mainNewsImageDesktop; ?>" alt="Última Notícia Mobile">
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
                      <span class="happens-in-uva__content-right__event-list__item__date__from">a partir de</span>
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
                <a class="happens-in-uva__content-right__event-list__view-all-events btn btn--pink" style="margin-left: 760px; margin-top: 11px !important; margin-bottom: 96px;"
                  href="<?php echo $linkPageEvents; ?>" target="">
                  Ver todos os eventos</a>
              <?php else: ?>
                <style>
                  .happens-in-uva__content-right__last-noticies-list {
                    left: 61%;
                    top: 38%;
                    scale: 0.85;
                    border: none;
                  }

                  .happens-in-uva__content-right {
                    background-color: rgba(255, 255, 255, 0);
                  }

                  li.happens-in-uva__content-right__event-list__item {
                    border-bottom: none;
                    margin-bottom: -22px;
                  }

                  @media (min-width: 768px) {
                    .happens-in-uva__content-right__last-noticies-list {
                      top: 389px;
                    }

                    .our-network__content-right {
                      top: 300px;
                    }
                  }

                  @media (max-width: 900px) {
                    .happens-in-uva__content-right__last-noticies-list {
                      margin-top: -179px !important;
                      scale: 1.1;
                      border: none;
                    }

                    .sem_evento {
                      font-size: 34px !important;
                      margin-left: -59% !important;
                      margin-top: 329px !important;
                    }

                    .sem_evento_2 {
                      margin-top: -5px !important;
                      margin-left: -158px !important;
                      margin-bottom: -111px !important;
                    }

                    .our-network__content-left__header__title.circle-title--yellow {
                      margin-top: 50px;
                    }

                    .happens-in-uva__content-right__last-noticies-list__view-all-noticies {
                      margin-top: 16px;
                    }
                  }

                  .sem_evento {
                    margin-top: 497px;
                    font-size: 19px;
                    margin-left: -15%;
                    color: #004b78
                  }

                  .sem_evento_2 {
                    margin-top: 536px;
                    font-size: 15px;
                    margin-left: -67px;
                    font-weight: 500;
                  }
                </style>

                <h1 class="sem_evento">Eventos</h1>
                <h2 class="sem_evento_2">Em breve novos eventos disponíveis</h2>

      </ul>
    <?php endif; ?>
    <ul class="happens-in-uva__content-right__last-noticies-list" style="display: inline-flex; width: 270px; height: 176px; margin-left: 44px; width: 344px; ">
      <?php foreach ($otherNotices as $otherNoticeItem) : ?>
        <?php
        $otherNoticeImageDesktop = get_field('noticia_imagem_destaque', $otherNoticeItem->ID);
        $otherNoticeDescription = get_field('noticia_resumo', $otherNoticeItem->ID);
        $otherNoticeTitle = $otherNoticeItem->post_title;
        $otherNoticeLink = get_permalink($otherNoticeItem->ID);
        ?>
        <li class="happens-in-uva__content-right__last-noticies-list__post" style="display: inline-flex;">
          <img class="happens-in-uva__content-right__last-noticies-list__post__image desktop-only lazyload" loading="lazy"
            src="<?php echo $otherNoticeImageDesktop; ?>" alt="Notícia">
          <img class="happens-in-uva__content-right__last-noticies-list__post__image mobile-only lazyload" loading="lazy"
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
      <a target="" class="happens-in-uva__content-right__last-noticies-list__view-all-noticies btn btn--blue" style="margin-left: -821px; margin-top: 195px; margin-right: 136px; white-space: nowrap; transform: translateX(-28px); padding: 20px; background: #E60073;"
        href="<?php echo $linkPageListNotices; ?>">
        Ver todas as notícias</a>
    </ul>
  </div>
</section>

<!-- Redes Sociais -->

<section class="our-network" id="social-media-and-blog">
  <div class="our-network__container">
    <div class="our-network__content-left">
      <header class="our-network__content-left__header">
        <h2 class="our-network__content-left__header__title title-section circle-title circle-title--yellow">
          Faça parte da nossa rede
        </h2>
        <div class="our-network__content-left__header__socials">
          <p class="our-network__content-left__header__socials__text">
            Fique por dentro de todas as novidades, campanhas e anúncios em
            nossas redes sociais.
          </p>
          <ul class="our-network__content-left__header__socials__list">
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.facebook.com/veigadealmeida">
                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                  src="<?php echo $pathToImages . 'facebook-icon-pink.svg'; ?>" alt="Facebook UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://vm.tiktok.com/ZM8Gqvj28/">
                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                  src="<?php echo $pathToImages . 'tiktok-icon-pink.svg'; ?>" alt="TikTok UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.youtube.com/user/UVAveigadealmeida">
                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                  src="<?php echo $pathToImages . 'youtube-icon-pink.svg'; ?>" alt="Youtube UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.linkedin.com/edu/school?id=10734">
                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                  src="<?php echo $pathToImages . 'linkedin-icon-pink.svg'; ?>" alt="Linkedin UVA">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a target="_blank" class="our-network__content-left__header__socials__list__link"
                href="https://www.instagram.com/uva_oficial/">
                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                  src="<?php echo $pathToImages . 'instagram-icon-pink.svg'; ?>" alt="Instagram UVA">
              </a>
            </li>
          </ul>
        </div>
      </header>

    </div>
    <div class="our-network__content-right">
      <h3 class="our-network__content-right__title title-section circle-title circle-title--yellow">
        Blog Uva
      </h3>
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
              <a class="our-network__content-right__posts-list__post__link" href="<?php echo $linkNoticie; ?>">
                <picture>
                  <img class="our-network__content-right__posts-list__post__image lazyload" src="<?php echo $imageNoticieUrl; ?>"
                    alt="<?php echo $imageNoticieAlt; ?>">
                </picture>

                <div class="our-network__content-right__posts-list__post__content">
                  <p class="our-network__content-right__posts-list__post__content__short-description">
                    <?php echo $titleNotice; ?>
                  </p>
                  <a class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent"
                    href="<?php echo $linkNoticie; ?>">
                    Ver conteúdo
                  </a>
                </div>
              </a>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php endif; ?>
      <a target="" class="our-network__content-right__view-all-content btn btn--pink"
        href="/blog/">
        Ver todos os conteúdos
      </a>
    </div>

  </div>
</section>

<style>
  section.our-network {
    margin: 90px auto 60px;
  }

  p.our-network__content-left__header__socials__text {
    font-size: 22px;
    line-height: 26px;
  }

  .our-network__content-left__header__socials {
    margin: 15px 0 0;
  }

  .our-network__content-right {
    margin-top: 50px;
  }

  .our-network__content-right__posts-list {
    margin-top: 30px;
    display: flex;
    flex-direction: column;
  }

  .our-network__content-right__posts-list__post {
    margin-top: 0;
    border: none;
    flex-direction: column;
    gap: 16px;
  }

  li.our-network__content-right__posts-list__post {
    display: flex;
    flex-direction: row;
  }

  a.our-network__content-right__posts-list__post__link picture {
    display: block;
    height: 85px;
    width: 127px;
  }

  .our-network__content-right__posts-list__post__image,
  .our-network__content-right__posts-list__post__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    margin: 0;
  }

  .our-network__content-right__title {
    margin-top: 0;
    font-size: 26px
  }

  a.our-network__content-right__view-all-content.btn.btn--pink {
    font-weight: 700;
    text-transform: uppercase;
    width: 100%;
    max-width: fit-content;
    margin-top: 30px;
    display: flex;
    align-items: center;
    bottom: auto;
    position: relative;
  }

  @media (min-width: 900px) {
    section.our-network {
      max-width: 1320px;
    }

    .our-network__container {
      display: flex;
      flex-direction: row;
      padding: 0;
      width: 100%;
      justify-content: space-between;
    }

    div.our-network__content-left {
      width: 100%;
      max-width: 400px;
    }

    .our-network__content-left__header {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .our-network__content-left__header__title.circle-title--yellow {
      margin-left: 0;
      font-size: 46px;
      text-align: left;
    }

    .our-network__content-right {
      -webkit-box-flex: initial;
      flex: auto;
      position: initial;
      padding: 0;
      width: 100%;
      max-width: 990px;
      margin: 0;
    }

    li.our-network__content-right__posts-list__post {
      flex-direction: column;
    }

    .our-network__content-right__posts-list {
      gap: 30px;
      flex-direction: row;
    }

    a.our-network__content-right__posts-list__post__link picture {
      width: 296px;
      height: 168px;
      margin: 0;
    }
  }

  @media (min-width: 1600px) {
    section.our-network {
      max-width: 1440px;
    }

  }
</style>

<div style="display: block; width: 100%; text-align: center;">
  <?php
  echo $texto_legal = get_field('texto_legal', 18663); //necessario mudar definição para exibição através do ID da página.
  ?>
</div>

<?php include 'doubts.php'; ?>

<?php include 'modais.php'; ?>

<?php get_footer(); ?>