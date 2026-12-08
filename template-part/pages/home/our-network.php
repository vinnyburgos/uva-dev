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
    .our-network__content-left__header__socials__list{
        margin-top: 0px; 
        margin-left: 0px
    }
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