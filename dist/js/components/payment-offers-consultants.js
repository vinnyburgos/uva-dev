/**
 * Slider de consultores da página de Convênios.
 *
 * Versão sem bundler: não utiliza import/export.
 * A biblioteca Swiper deve ser carregada antes deste arquivo pelo WordPress.
 */
(function () {
    'use strict';

    const sliderSelector = '[data-consultants-slider]';
    const maximumAttempts = 30;
    const retryInterval = 100;

    let attempts = 0;
    let retryTimer = null;

    function initializeSlider(sliderElement) {
        if (
            sliderElement.swiper ||
            sliderElement.dataset.consultantsInitialized === 'true'
        ) {
            return;
        }

        const nextElement = sliderElement.querySelector(
            '[data-consultants-next]'
        );

        const previousElement = sliderElement.querySelector(
            '[data-consultants-previous]'
        );

        const paginationElement = sliderElement.querySelector(
            '[data-consultants-pagination]'
        );

        new window.Swiper(sliderElement, {
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 20,
            loop: false,
            observer: true,
            observeParents: true,
            watchSlidesProgress: true,

            pagination: {
                el: paginationElement,
                clickable: true,
            },

            navigation: {
                nextEl: nextElement,
                prevEl: previousElement,
            },

            breakpoints: {
                768: {
                    slidesPerView: 2,
                    slidesPerGroup: 1,
                },
                1024: {
                    slidesPerView: 4,
                    slidesPerGroup: 1,
                },
            },
        });

        sliderElement.dataset.consultantsInitialized = 'true';
    }

    function initializeAllSliders() {
        if (typeof window.Swiper !== 'function') {
            return false;
        }

        document
            .querySelectorAll(sliderSelector)
            .forEach(initializeSlider);

        return true;
    }

    function boot() {
        window.clearTimeout(retryTimer);

        if (initializeAllSliders()) {
            return;
        }

        attempts += 1;

        if (attempts >= maximumAttempts) {
            console.warn(
                'Slider de consultores: a biblioteca Swiper não foi carregada.'
            );
            return;
        }

        retryTimer = window.setTimeout(boot, retryInterval);
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            boot,
            { once: true }
        );
    } else {
        boot();
    }

    window.addEventListener(
        'rocket-allScriptsLoaded',
        boot,
        { once: true }
    );
})();