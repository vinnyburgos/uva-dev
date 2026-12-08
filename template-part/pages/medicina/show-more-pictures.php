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
                <div class="swiper-slide" data-caption="<?php echo esc_attr($alt); ?>">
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

<script nowprocket id="uva-medicina-gallery-js">
(function () {
    'use strict';

    const TRIGGER_SELECTOR =
        'a.open-gallery-thumbs[href="#modal-gallery-thumbs"][data-gallery-slide]';
    const MODAL_SELECTOR = '#modal-gallery-thumbs';
    const MAX_ATTEMPTS = 120;
    const RETRY_INTERVAL = 50;

    let startIndex = 0;
    let startCaption = '';
    let mainSwiper = null;
    let thumbsSwiper = null;
    let retryTimer = null;

    function isVisible(element) {
        if (!element) {
            return false;
        }

        const style = window.getComputedStyle(element);

        return style.display !== 'none'
            && style.visibility !== 'hidden'
            && element.getClientRects().length > 0;
    }

    function updateCaption(captionElement) {
        if (!captionElement || !mainSwiper) {
            return;
        }

        const activeSlide = mainSwiper.slides[mainSwiper.activeIndex];
        const caption = activeSlide
            ? activeSlide.getAttribute('data-caption') || startCaption
            : startCaption;

        captionElement.textContent = caption || '';
    }

    function initializeGallery() {
        const modal = document.querySelector(MODAL_SELECTOR);

        if (
            !modal
            || !isVisible(modal)
            || typeof window.Swiper !== 'function'
        ) {
            return false;
        }

        const mainElement = modal.querySelector('.js-gallery-main');
        const thumbsElement = modal.querySelector('.js-gallery-thumbs');
        const previousElement = modal.querySelector('.js-gallery-prev');
        const nextElement = modal.querySelector('.js-gallery-next');
        const captionElement = modal.querySelector('.js-gallery-caption');

        if (!mainElement || !thumbsElement) {
            return false;
        }

        if (!thumbsSwiper || thumbsSwiper.destroyed) {
            thumbsSwiper = new window.Swiper(thumbsElement, {
                slidesPerView: 'auto',
                spaceBetween: 10,
                freeMode: true,
                watchSlidesProgress: true,
                observer: true,
                observeParents: true
            });
        }

        if (!mainSwiper || mainSwiper.destroyed) {
            mainSwiper = new window.Swiper(mainElement, {
                spaceBetween: 10,
                loop: false,
                grabCursor: true,
                allowTouchMove: true,
                observer: true,
                observeParents: true,
                navigation: {
                    nextEl: nextElement,
                    prevEl: previousElement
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
                    init: function () {
                        updateCaption(captionElement);
                    },
                    slideChange: function () {
                        updateCaption(captionElement);
                    }
                }
            });
        }

        window.requestAnimationFrame(function () {
            thumbsSwiper.update();
            mainSwiper.update();

            thumbsSwiper.slideTo(startIndex, 0, false);
            mainSwiper.slideTo(startIndex, 0, false);

            updateCaption(captionElement);
        });

        return true;
    }

    function waitForGallery(attempt) {
        window.clearTimeout(retryTimer);

        if (initializeGallery()) {
            return;
        }

        if (attempt >= MAX_ATTEMPTS) {
            console.warn(
                'Galeria Medicina: modal ou Swiper não ficou disponível.'
            );
            return;
        }

        retryTimer = window.setTimeout(function () {
            waitForGallery(attempt + 1);
        }, RETRY_INTERVAL);
    }

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest(TRIGGER_SELECTOR);

        if (!trigger) {
            return;
        }

        startIndex = Number.parseInt(
            trigger.getAttribute('data-gallery-slide'),
            10
        );

        if (Number.isNaN(startIndex)) {
            startIndex = 0;
        }

        startCaption = trigger.getAttribute('data-caption') || '';

        window.setTimeout(function () {
            waitForGallery(0);
        }, 0);
    }, true);
})();
</script>