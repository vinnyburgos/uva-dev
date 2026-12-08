<?php
$idPage = get_post();
$newsList = get_field('noticies', $idPage->ID);
$mainNews = $newsList['main_noticie'][0];
$otherNotices = $newsList['other_noticies'];
?>
<section class="happens-in-uva">
    <div class="happens-in-uva__content">
        <div class="happens-in-uva__content-left">
            <h2 class="happens-in-uva__content-left__title title-section">
                Acontece na Uva
            </h2>
            <aside class="happens-in-uva__content-left__last-noticie">
                <ul class="happens-in-uva__content-right__last-noticies-list">
                    <?php foreach ($otherNotices as $otherNoticeItem) : ?>
                        <?php
                        $otherNoticeImageDesktop = get_field('noticia_imagem_destaque', $otherNoticeItem->ID);
                        $otherNoticeDescription = get_field('noticia_resumo', $otherNoticeItem->ID);
                        $otherNoticeTitle = $otherNoticeItem->post_title;
                        $otherNoticeLink = get_permalink($otherNoticeItem->ID);
                        ?>
                        <li class="happens-in-uva__content-right__last-noticies-list__post">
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

                </ul>
                <?php
                $dataPageListNotices = get_page_by_path('noticias');
                $linkPageListNotices = get_permalink($dataPageListNotices->ID);
                ?>
                <a target="" class="happens-in-uva__content-right__last-noticies-list__view-all-noticies btn btn--blue" href="<?php echo $linkPageListNotices; ?>">
                    Ver todas as notícias</a>
            </aside>
        </div>
        <div class="happens-in-uva__content-right">
            <?php
            $homePageData = get_post();
            $eventsSelecteds = get_field('events', $homePageData->ID);
            ?>
            <?php if ($eventsSelecteds): ?>
                <h2 class="happens-in-uva__content-right__event-list__title">
                    Eventos
                </h2>
                <ul class="happens-in-uva__content-right__event-list">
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
                                        <div class="divisor"></div>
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
                                                <div class="divisor"></div>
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

                                <?php else: ?>

                                    <h1 class="sem_evento">Eventos</h1>
                                    <h2 class="sem_evento_2">Em breve novos eventos disponíveis</h2>

                </ul>
            <?php endif; ?>
            <?php
            $eventsPageData = get_page_by_path('eventos');
            $linkPageEvents = get_permalink($eventsPageData->ID);
            ?>
            <a class="happens-in-uva__content-right__event-list__view-all-events btn btn--pink" href="<?php echo $linkPageEvents; ?>" target="">
                Ver todos os eventos</a>
        </div>
    </div>

</section>

<style>
    section.happens-in-uva {
        margin: 60px auto 0;
        background-color: #fff;
    }

    section.happens-in-uva h2 {
        color: #004378;
        position: initial;
        z-index: 1;
        margin: 0 0 28px !important;
        font-size: 24px;
        line-height: initial;
        text-align: center;
    }

    .happens-in-uva__content {
        position: initial;
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    div.happens-in-uva__content-left,
    div.happens-in-uva__content-right {
        width: 100% !important;
        display: flex;
        flex-direction: column;
        margin: 0 !important;
        padding: 0 !important;
        justify-content: space-between;
    }

    aside.happens-in-uva__content-left__last-noticie {
        position: initial;
        height: 100%;
        display: flex;
        padding: 0;
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        width: 100%;
    }


    ul.happens-in-uva__content-right__last-noticies-list {
        margin: 0 !important;
        z-index: initial;
        position: initial;
        max-width: max-content;
        width: 100%;
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 25px;
        justify-content: space-between;
        left: auto;
        transform: initial;
        scale: none;
    }

    ul.happens-in-uva__content-right__event-list {
        padding: 0;
        width: 100%;
        display: flex;
        gap: 5px;
        flex-direction: column;
    }

    li.happens-in-uva__content-right__last-noticies-list__post {
        width: 100%;
        display: flex;
        flex-direction: row;
        max-width: max-content;
    }

    a.happens-in-uva__content-right__event-list__link {
        margin: 0 !important;
    }


    li.happens-in-uva__content-right__event-list__item {
        padding: 0;
        display: flex;
        flex-direction: row;
        width: 100%;
        max-width: 470px;
    }

    ul.happens-in-uva__content-right__event-list,
    li.happens-in-uva__content-right__event-list__item {
        margin: 0;
        border-bottom: none;
    }

    div.happens-in-uva__content-right__last-noticies-list__post__content {
        max-height: max-content;
        transform: none;
    }

    a.happens-in-uva__content-right__event-list__view-all-events.btn.btn--pink {
        margin: 0;
        display: flex;
    }

    p.happens-in-uva__content-right__last-noticies-list__post__content__title {
        font-size: 16px;
        margin-top: 0;
    }

    .happens-in-uva__content-right__event-list__title {
        width: 100%;
    }

    div.happens-in-uva__content-right__event-list__item__date {
        background-color: #FFD000;
        color: #004B78;
        padding: 12px;
        height: auto;
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;
    }

    .happens-in-uva__content-right__event-list__item__content {
        background: #004B78;
        padding: 14px;
        margin: 0;
        flex: initial;
        width: 100%;
    }

    .happens-in-uva__content-right__event-list__item__date span {
        margin: 0 !important;
        height: fit-content;
    }

    li.happens-in-uva__content-right__event-list__item::after {
        content: none;
    }

    .divisor {
        width: 50px;
        height: 4px;
        background-color: #e60073;
    }

    a.happens-in-uva__content-right__last-noticies-list__view-all-noticies.btn.btn--blue,
    a.happens-in-uva__content-right__event-list__view-all-events.btn.btn--pink {
        text-transform: uppercase;
        font-weight: 700;
        white-space: nowrap;
        margin-top: 28px;
    }

    a.happens-in-uva__content-right__last-noticies-list__view-all-noticies.btn.btn--blue {
        width: 100%;
        max-width: 305px;
    }

    @media (min-width: 900px) {
        .happens-in-uva__content {
            flex-direction: row;
        }

        div.happens-in-uva__content {
            justify-content: space-between;
        }

        div.happens-in-uva__content-left {
            max-width: 910px;
        }

        div.happens-in-uva__content-right {
            max-width: 470px;
            flex-wrap: nowrap;
        }

        section.happens-in-uva h2 {
            text-align: left;
        }

        li.happens-in-uva__content-right__last-noticies-list__post {
            max-width: 440px;
        }
    }

    @media (max-width: 900px) {

        .happens-in-uva__content-right__last-noticies-list__post:nth-child(2),
        .happens-in-uva__content-right__last-noticies-list__post:nth-child(3) {
            display: flex;
        }

        ul.happens-in-uva__content-right__last-noticies-list {
            gap: 8px;
            background-color: #fff;
        }

        ul.happens-in-uva__content-right__last-noticies-list {
            width: 100% !important;
        }

        a.happens-in-uva__content-right__last-noticies-list__view-all-noticies.btn.btn--blue {
            margin: 28px auto auto !important;
            padding: 0;
        }

        aside.happens-in-uva__content-left__last-noticie {
            margin-bottom: 40px;
        }

        .happens-in-uva__content-right__last-noticies-list__post__content__link

        .happens-in-uva__content .btn {
            padding: 14px 30px;
            padding: 15px 0 5px;
        }
    }

    /* Estilos para a seção "Acontece na UVA" */
    .happens-in-uva__content-right__last-noticies-list {
        left: 61%;
        top: 38%;
        scale: 0.85;
        border: none;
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