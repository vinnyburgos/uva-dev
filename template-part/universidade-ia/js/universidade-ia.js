(function () {
  'use strict';

  function visibleBottom(element) {
    if (!element) {
      return 0;
    }
    var style = window.getComputedStyle(element);
    if (style.position !== 'fixed' && style.position !== 'sticky') {
      return 0;
    }
    var rect = element.getBoundingClientRect();
    if (rect.bottom <= 0 || rect.top > 120) {
      return 0;
    }
    return Math.max(0, Math.round(rect.bottom));
  }

  function headerBar() {
    var header = document.querySelector('.header') || document.querySelector('header');
    if (!header) {
      return { offset: 0, pad: 0 };
    }

    var headerStyle = window.getComputedStyle(header);
    var wrapper = header.querySelector('.header__wrapper');
    var offset = Math.max(visibleBottom(header), visibleBottom(wrapper));
    var pad = 0;

    if (wrapper) {
      var wrapperStyle = window.getComputedStyle(wrapper);
      var wrapperRect = wrapper.getBoundingClientRect();
      if (wrapperStyle.position === 'fixed' && header.classList.contains('show') && wrapperRect.height > 0) {
        offset = Math.max(offset, Math.round(wrapperRect.height + Math.max(wrapperRect.top, 0)));
      }
    }

    if (headerStyle.position === 'fixed' || headerStyle.position === 'sticky') {
      pad = Math.round(header.getBoundingClientRect().height);
      if (header.classList.contains('active')) {
        pad = Math.min(pad, 60);
        offset = Math.min(offset || 60, 60);
      }
    }

    var maxHeight = parseFloat(headerStyle.maxHeight);
    var compactLimit = headerStyle.position === 'fixed' && maxHeight > 0 && maxHeight <= 80
      ? Math.round(maxHeight)
      : 80;
    if (offset > compactLimit) {
      offset = compactLimit;
    }
    if (pad > compactLimit) {
      pad = compactLimit;
    }
    if ((headerStyle.position === 'fixed' || headerStyle.position === 'sticky') && pad <= 0) {
      pad = compactLimit;
    }

    return { offset: offset, pad: pad };
  }

  function headerOffset() {
    return headerBar().offset;
  }

  function applyOffset() {
    var page = document.querySelector('.uia-page');
    if (!page) {
      return;
    }
    var bar = headerBar();
    page.style.setProperty('--uia-header-offset', bar.offset + 'px');
    page.style.setProperty('--uia-header-pad', bar.pad + 'px');
  }

  function navHeight() {
    var nav = document.querySelector('.uia-nav');
    return nav ? Math.round(nav.getBoundingClientRect().height) : 0;
  }

  function applyNavMetrics() {
    var page = document.querySelector('.uia-page');
    if (!page) {
      return;
    }
    page.style.setProperty('--uia-nav-height', navHeight() + 'px');
  }

  function setupNav() {
    var nav = document.querySelector('.uia-nav');
    var links = Array.prototype.slice.call(document.querySelectorAll('.uia-nav__link'));
    if (!nav || !links.length) {
      return;
    }

    var sections = links
      .map(function (link) {
        var id = (link.getAttribute('href') || '').replace('#', '');
        return document.getElementById(id);
      })
      .filter(Boolean)
      .sort(function (a, b) {
        return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
      });
    var lockActive = false;
    var lockTimer = null;
    var headerSyncTimer = null;

    function revealActive(activeLink) {
      var list = nav.querySelector('.uia-nav__list');
      if (!list || !activeLink) {
        return;
      }
      var left = activeLink.offsetLeft - 16;
      var right = activeLink.offsetLeft + activeLink.offsetWidth + 16;
      if (left < list.scrollLeft) {
        list.scrollTo({ left: Math.max(0, left), behavior: 'smooth' });
      } else if (right > list.scrollLeft + list.clientWidth) {
        list.scrollTo({ left: right - list.clientWidth, behavior: 'smooth' });
      }
    }

    function setActiveLink(activeLink) {
      links.forEach(function (link) {
        link.classList.toggle('is-active', link === activeLink);
      });
      revealActive(activeLink);
    }

    function setActive() {
      if (lockActive) {
        return;
      }
      var line = Math.round(nav.getBoundingClientRect().bottom) + 8;
      var current = sections[0];
      sections.forEach(function (section) {
        if (Math.round(section.getBoundingClientRect().top) <= line) {
          current = section;
        }
      });
      var activeLink = null;
      links.forEach(function (link) {
        var match = current && link.getAttribute('href') === '#' + current.id;
        link.classList.toggle('is-active', Boolean(match));
        if (match) {
          activeLink = link;
        }
      });
      revealActive(activeLink);
    }

    function updateStuck() {
      var stuck = Math.round(nav.getBoundingClientRect().top) <= headerOffset() + 1;
      nav.classList.toggle('is-stuck', stuck && window.scrollY > 0);
    }

    function syncNavChrome() {
      applyOffset();
      applyNavMetrics();
      updateStuck();
      if (!lockActive) {
        setActive();
      }
    }

    function scheduleHeaderSync() {
      syncNavChrome();
      window.clearTimeout(headerSyncTimer);
      headerSyncTimer = window.setTimeout(syncNavChrome, 700);
    }

    function holdActiveUntilScrollStops() {
      window.clearTimeout(lockTimer);
      lockTimer = window.setTimeout(function () {
        lockActive = false;
        setActive();
      }, 180);
    }

    function activateFromAnchor(id) {
      var activeLink = null;
      links.forEach(function (link) {
        if (link.getAttribute('href') === '#' + id) {
          activeLink = link;
        }
      });
      if (!activeLink) {
        return;
      }
      setActiveLink(activeLink);
      lockActive = true;
      holdActiveUntilScrollStops();
    }

    links.forEach(function (link) {
      link.addEventListener('click', function (event) {
        var id = (link.getAttribute('href') || '').replace('#', '');
        var target = document.getElementById(id);
        if (!target) {
          return;
        }
        event.preventDefault();
        activateFromAnchor(id);
        scrollToId(id);
      });
    });

    document.addEventListener('uia:activate-section', function (event) {
      var id = event.detail && event.detail.id;
      if (id) {
        activateFromAnchor(id);
      }
    });

    window.addEventListener('scroll', function () {
      scheduleHeaderSync();
      if (lockActive) {
        holdActiveUntilScrollStops();
      }
    }, { passive: true });
    window.addEventListener('resize', function () {
      scheduleHeaderSync();
    });

    var header = document.querySelector('.header');
    var wrapper = header ? header.querySelector('.header__wrapper') : null;
    if (wrapper) {
      wrapper.addEventListener('transitionend', scheduleHeaderSync);
    }
    if (header) {
      header.addEventListener('transitionend', scheduleHeaderSync);
    }

    applyNavMetrics();
    updateStuck();
    setActive();
  }

  function setupFaq() {
    var items = document.querySelectorAll('.uia-faq__item');
    items.forEach(function (item) {
      var button = item.querySelector('.uia-faq__button');
      var panel = item.querySelector('.uia-faq__panel');
      if (!button || !panel) {
        return;
      }
      button.addEventListener('click', function () {
        var open = item.classList.contains('is-open');
        items.forEach(function (other) {
          other.classList.remove('is-open');
          var otherBtn = other.querySelector('.uia-faq__button');
          var otherPanel = other.querySelector('.uia-faq__panel');
          if (otherBtn) {
            otherBtn.setAttribute('aria-expanded', 'false');
          }
          if (otherPanel) {
            otherPanel.hidden = true;
          }
        });
        if (!open) {
          item.classList.add('is-open');
          button.setAttribute('aria-expanded', 'true');
          panel.hidden = false;
        }
      });
    });
  }

  function scrollToId(id) {
    var target = document.getElementById(id);
    if (!target) {
      return false;
    }
    var top = Math.round(target.getBoundingClientRect().top + window.scrollY - headerOffset() - navHeight() - 8);
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    if (history.replaceState) {
      history.replaceState(null, '', '#' + id);
    }
    return true;
  }

  function setupAnchors() {
    document.addEventListener('click', function (event) {
      var link = event.target.closest('a[href^="#"]');
      if (!link || link.classList.contains('uia-nav__link')) {
        return;
      }
      if (!link.closest('.uia-page') && !link.closest('#informacoes-cursos')) {
        return;
      }
      var href = link.getAttribute('href') || '';
      if (href === '#informacoes') {
        href = '#informacoes-cursos';
      }
      var id = href.replace('#', '');
      if (!id || !scrollToId(id)) {
        return;
      }
      event.preventDefault();
      document.dispatchEvent(new CustomEvent('uia:activate-section', { detail: { id: id } }));
    });

    if (window.location.hash) {
      var initialId = window.location.hash.replace('#', '');
      if (initialId === 'informacoes') {
        initialId = 'informacoes-cursos';
      }
      window.setTimeout(function () {
        scrollToId(initialId);
        document.dispatchEvent(new CustomEvent('uia:activate-section', { detail: { id: initialId } }));
      }, 80);
    }
  }

  function visibleCourseCount() {
    if (window.innerWidth <= 720) {
      return 1;
    }
    if (window.innerWidth <= 1024) {
      return 2;
    }
    return 3;
  }

  function setupCourseSwiper() {
    var root = document.querySelector('[data-uia-courses-slider]');
    if (!root) {
      return;
    }

    var swiperEl = root.querySelector('.swiper');
    var instance = null;
    var resizeTimer = null;

    function cardCount() {
      return root.querySelectorAll('.swiper-slide').length;
    }

    function shouldEnable() {
      return cardCount() > visibleCourseCount();
    }

    function destroySwiper() {
      root.classList.remove('is-swiper');
      if (instance) {
        instance.destroy(true, true);
        instance = null;
      }
    }

    function mountSwiper() {
      if (!shouldEnable()) {
        destroySwiper();
        return;
      }

      root.classList.add('is-swiper');
      if (instance || typeof Swiper === 'undefined' || !swiperEl) {
        return;
      }

      instance = new Swiper(swiperEl, {
        slidesPerView: 1,
        slidesPerGroup: 1,
        spaceBetween: 16,
        speed: 450,
        grabCursor: true,
        watchOverflow: true,
        navigation: {
          nextEl: root.querySelector('.uia-courses-nav--next'),
          prevEl: root.querySelector('.uia-courses-nav--prev')
        },
        breakpoints: {
          721: { slidesPerView: 2, spaceBetween: 18 },
          1025: { slidesPerView: 3, spaceBetween: 22 }
        }
      });

      var prevBtn = root.querySelector('.uia-courses-nav--prev');
      var nextBtn = root.querySelector('.uia-courses-nav--next');
      if (prevBtn) {
        prevBtn.setAttribute('aria-label', 'Cursos anteriores');
      }
      if (nextBtn) {
        nextBtn.setAttribute('aria-label', 'Próximos cursos');
      }
    }

    mountSwiper();
    window.addEventListener('resize', function () {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(mountSwiper, 120);
    });
  }

  function trackCtas() {
    document.querySelectorAll('[data-uia-cta]').forEach(function (el) {
      el.addEventListener('click', function () {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          event: 'uia_cta_click',
          cta_id: el.getAttribute('data-uia-cta') || '',
          cta_text: (el.textContent || '').trim(),
          cta_url: el.getAttribute('href') || ''
        });
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    applyOffset();
    applyNavMetrics();
    setupNav();
    setupFaq();
    setupAnchors();
    setupCourseSwiper();
    trackCtas();
  });

  window.addEventListener('resize', applyOffset);
  window.addEventListener('scroll', applyOffset, { passive: true });
})();
