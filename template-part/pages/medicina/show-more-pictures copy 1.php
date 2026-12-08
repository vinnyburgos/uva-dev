<?php

/**
 * Modal Swiper Thumbs Gallery - Medicina (UVA)
 * Espera receber $gallery_images (array ACF gallery)
 */
if (empty($gallery_images) || !is_array($gallery_images)) return;
?>

<section id="modal-gallery-thumbs" class="modal modal-gallery-thumbs" style="display:none;">
<!--     <div class="modal-gallery-thumbs__header">
        <a href="#modal-gallery-thumbs" rel="modal:close" class="modal-gallery-thumbs__close" aria-label="Fechar">×</a>
    </div> -->

    <div class="modal-gallery-thumbs__main swiper js-gallery-main">
        <div class="swiper-wrapper">
            <?php foreach ($gallery_images as $img):
                $url = $img['url'] ?? '';
                $alt = $img['alt'] ?? ($img['title'] ?? '');
            ?>
                <div class="swiper-slide" data-caption="<?php echo esc_attr($alt); ?>">
                    <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
                </div>
            <?php endforeach; ?>
        </div>

        <div class="swiper-button-prev js-gallery-prev"></div>
        <div class="swiper-button-next js-gallery-next"></div>
    </div>
    <div class="js-gallery-caption" style="padding:12px 16px;color:#fff;font-weight:700;text-transform:uppercase;">
    </div>

    <div class="modal-gallery-thumbs__thumbs swiper js-gallery-thumbs">
        <div class="swiper-wrapper">
            <?php foreach ($gallery_images as $img):
                $thumb = $img['sizes']['medium'] ?? ($img['url'] ?? '');
                $alt = $img['alt'] ?? ($img['title'] ?? '');
            ?>
                <div class="swiper-slide"data-caption="<?php echo esc_attr($alt); ?>">
                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($alt); ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
    /* Escopo só do novo modal */
    #modal-gallery-thumbs.modal {
        max-width: 1100px;
        width: min(1100px, 92vw);
        padding: 40px 0 0 0;
        background: #004b78;
    }

    #modal-gallery-thumbs .modal-gallery-thumbs__header {
        height: 44px;
        position: relative;
    }

    #modal-gallery-thumbs .modal-gallery-thumbs__close {
        position: absolute;
        right: 10px;
        top: 6px;
        font-size: 28px;
        color: #fff;
        text-decoration: none;
        z-index: 10;
    }

    #modal-gallery-thumbs .js-gallery-main {
        height: 70vh;
    }

    #modal-gallery-thumbs .js-gallery-main .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #modal-gallery-thumbs .js-gallery-main img {
        max-height: 70vh;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        display: block;
    }

    #modal-gallery-thumbs .js-gallery-thumbs {
        height: 110px;
        padding: 10px 10px 14px;
        box-sizing: border-box;
    }

    #modal-gallery-thumbs .js-gallery-thumbs .swiper-slide {
        width: 140px;
        height: 90px;
        opacity: .55;
        cursor: pointer;
    }

    #modal-gallery-thumbs .js-gallery-thumbs .swiper-slide-thumb-active {
        opacity: 1;
    }

    #modal-gallery-thumbs .js-gallery-thumbs img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 8px;
    }
</style>

<script>
    (function() {
        let startIndex = 0;
        let startCaption = '';
        let mainSwiper = null;
        let thumbsSwiper = null;

        // captura o índice/legenda da imagem clicada no grid
        document.addEventListener('click', function(e) {
            const a = e.target.closest('a.open-gallery-thumbs[href="#modal-gallery-thumbs"][data-slide]');
            if (!a) return;

            startIndex = parseInt(a.getAttribute('data-slide'), 10);
            if (Number.isNaN(startIndex)) startIndex = 0;

            startCaption = a.getAttribute('data-caption') || '';
        }, true);

        function ensureInit() {
            const modal = document.querySelector('#modal-gallery-thumbs');
            if (!modal) return;

            const mainEl = modal.querySelector('.js-gallery-main');
            const thumbsEl = modal.querySelector('.js-gallery-thumbs');
            const prevEl = modal.querySelector('.js-gallery-prev');
            const nextEl = modal.querySelector('.js-gallery-next');
            const captionEl = modal.querySelector('.js-gallery-caption');

            if (typeof Swiper === 'undefined') {
                console.warn('Swiper não encontrado no window.');
                return;
            }

            // init thumbs
            if (!thumbsSwiper) {
                thumbsSwiper = new Swiper(thumbsEl, {
                    slidesPerView: 'auto',
                    spaceBetween: 10,
                    freeMode: true,
                    watchSlidesProgress: true,
                });
            }

            // init main
            if (!mainSwiper) {
                mainSwiper = new Swiper(mainEl, {
                    spaceBetween: 10,
                    loop: false,
                    grabCursor: true,
                    allowTouchMove: true,
                    navigation: {
                        nextEl,
                        prevEl
                    },
                    thumbs: {
                        swiper: thumbsSwiper
                    },
                    keyboard: {
                        enabled: true
                    },
                    a11y: {
                        enabled: true
                    },
                    on: {
                        init: function(sw) {
                            if (captionEl) {
                                const cap = sw.slides[sw.activeIndex]?.getAttribute('data-caption') || startCaption || '';
                                captionEl.textContent = cap;
                            }
                        },
                        slideChange: function(sw) {
                            if (captionEl) {
                                const cap = sw.slides[sw.activeIndex]?.getAttribute('data-caption') || '';
                                captionEl.textContent = cap;
                            }
                        }
                    }
                });
            }

            // importantíssimo: modal acabou de abrir, então recalcula medidas e posiciona no slide certo
            mainSwiper.update();
            thumbsSwiper.update();

            mainSwiper.slideTo(startIndex, 0);
            thumbsSwiper.slideTo(startIndex, 0);

            if (captionEl) {
                const cap = mainSwiper.slides[mainSwiper.activeIndex]?.getAttribute('data-caption') || startCaption || '';
                captionEl.textContent = cap;
            }
        }

        // jquery-modal: mais confiável amarrar no evento do próprio elemento
        if (window.jQuery) {
            jQuery(document).on('modal:open', '#modal-gallery-thumbs', function() {
                setTimeout(ensureInit, 80);
            });
        } else {
            // fallback
            document.addEventListener('modal:open', function() {
                setTimeout(ensureInit, 80);
            });
        }
    })();
</script>