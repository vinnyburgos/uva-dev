// popup-exit.js v2.1
// Produção : exit intent + localStorage (sem alteração de comportamento).
// Preview  : barra de contexto fixa + botão manual + sem restrições de sessão.

document.addEventListener('DOMContentLoaded', function () {
  var overlay = document.getElementById('exit-popup');
  if (!overlay) return;

  var config             = window.PopupConfig || {};
  var IS_PREVIEW         = config.modoPreview === true;
  var EXPIRATION_MINUTES = parseInt(config.intervaloMinutos, 10) || 10;
  var STORAGE_KEY        = 'exitPopupLastShown';
  var hasShownThisPage   = false;
  var closeBtn           = overlay.querySelector('.uvapop__close');
  var COUPON_CODE = 'DOZEDOZE5S';

  // ── Modo preview: barra de contexto ──────────────────────────────────────
  if (IS_PREVIEW) {
      var bar = document.createElement('div');
      bar.style.cssText = [
          'position:fixed', 'top:0', 'left:0', 'right:0',
          'z-index:2147483647',
          'background:#b45309',
          'color:#fff',
          'font-family:Arial,Helvetica,sans-serif',
          'font-size:13px',
          'line-height:1.4',
          'padding:9px 16px',
          'display:flex',
          'align-items:center',
          'justify-content:space-between',
          'gap:16px',
          'box-shadow:0 2px 8px rgba(0,0,0,.3)',
      ].join(';');

      bar.innerHTML =
          '<span>' +
          '👁 <strong>Pré-visualização</strong> — ' +
          'Mova o mouse para fora da janela pelo topo para disparar o popup, ' +
          'ou clique no botão.' +
          '</span>' +
          '<button id="popup-preview-open" style="' +
              'flex-shrink:0;background:#fff;color:#b45309;border:none;' +
              'padding:6px 16px;border-radius:4px;font-size:13px;' +
              'font-weight:700;cursor:pointer;white-space:nowrap;' +
          '">Abrir popup</button>';

      document.body.appendChild(bar);

      document.getElementById('popup-preview-open')
          .addEventListener('click', openPopupPreview);
  }

  // ── Produção: respeita localStorage e hasShownThisPage ───────────────────

  function canShowPopup() {
      var lastShown = localStorage.getItem(STORAGE_KEY);
      if (!lastShown) return true;
      var diff = (Date.now() - parseInt(lastShown, 10)) / 60000;
      return diff >= EXPIRATION_MINUTES;
  }

  function openPopup() {
      if (hasShownThisPage || !canShowPopup()) return;
      showOverlay();
      localStorage.setItem(STORAGE_KEY, String(Date.now()));
      hasShownThisPage = true;
      document.removeEventListener('mouseout', exitIntentHandler);
  }

  // ── Preview: sem restrições, reabre sempre ────────────────────────────────

  function openPopupPreview() {
      showOverlay();
  }

  function showOverlay() {
      overlay.style.display = 'flex';
      overlay.setAttribute('aria-hidden', 'false');
  }

  function closePopup() {
      overlay.style.display = 'none';
      overlay.setAttribute('aria-hidden', 'true');
  }

  // ── Exit intent ───────────────────────────────────────────────────────────

  function exitIntentHandler(e) {
      var leavingTop = (e.clientY <= 0) || (!e.relatedTarget && e.clientY < 10);
      if (!leavingTop) return;
      IS_PREVIEW ? openPopupPreview() : openPopup();
  }

  document.addEventListener('mouseout', exitIntentHandler);

  // ── Fechamento ────────────────────────────────────────────────────────────

  if (closeBtn) closeBtn.addEventListener('click', closePopup);

  overlay.addEventListener('click', function (ev) {
      if (ev.target === overlay) closePopup();
  });

  document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape') closePopup();
  });

  // Gatilho de console para debug em não-prod
  if (window.location.hostname !== 'www.uva.br') {
      window.openExitPopup = IS_PREVIEW ? openPopupPreview : openPopup;
  }
});

// --Popup
  (function() {

    'use strict';


    /* =========================================================
       CONFIGURAÇÃO
    ========================================================= */

    const STORAGE_KEY =
      'uva_exit_popup_99_v4';


    const COUPON_CODE =
      'DOZEDOZE5S';

    /* =========================================================
       ELEMENTOS
    ========================================================= */

    const popup =
      document.getElementById('exit-popup');


    if (!popup) {

      return;

    }


    const dialog =
      popup.querySelector('.uvapop__dialog');


    const couponButton =
      document.getElementById('uva-coupon');


    const ctaButton =
      document.getElementById('uva-cta');


    let popupShown = false;

    /* =========================================================
       LOCAL STORAGE
    ========================================================= */

    function hasSeenPopup() {

      try {

        return (
          localStorage.getItem(STORAGE_KEY) === '1'
        );

      } catch (error) {

        return false;

      }

    }


    function markPopupAsSeen() {

      try {

        localStorage.setItem(
          STORAGE_KEY,
          '1'
        );

      } catch (error) {

      }

    }


    /* =========================================================
       ABRIR
    ========================================================= */

    function openPopup(force = false) {

      if (!force) {

        if (
          popupShown ||
          hasSeenPopup()
        ) {

          return;

        }

      }


      popupShown = true;


      if (!force) {

        markPopupAsSeen();

      }


      popup.classList.add(
        'is-visible'
      );


      popup.setAttribute(
        'aria-hidden',
        'false'
      );


      document.documentElement.style.overflow =
        'hidden';

      document.body.style.overflow =
        'hidden';


      if (dialog) {

        setTimeout(function() {

          try {

            dialog.focus({
              preventScroll: true
            });

          } catch (error) {

            dialog.focus();

          }

        }, 50);

      }

    }


    /* =========================================================
       FECHAR
    ========================================================= */

    function closePopup() {

      popup.classList.remove(
        'is-visible'
      );


      popup.setAttribute(
        'aria-hidden',
        'true'
      );


      document.documentElement.style.overflow =
        '';

      document.body.style.overflow =
        '';

    }


    /* =========================================================
       COPIAR CUPOM
    ========================================================= */

    async function copyCoupon() {

      let copied = false;


      try {

        if (
          navigator.clipboard &&
          window.isSecureContext
        ) {

          await navigator.clipboard.writeText(
            COUPON_CODE
          );

          copied = true;

        }

      } catch (error) {

        copied = false;

      }


      if (!copied) {

        try {

          const textarea =
            document.createElement('textarea');


          textarea.value =
            COUPON_CODE;


          textarea.setAttribute(
            'readonly',
            ''
          );


          textarea.style.position =
            'fixed';

          textarea.style.left =
            '-9999px';

          textarea.style.top =
            '0';

          textarea.style.width =
            '1px';

          textarea.style.height =
            '1px';

          textarea.style.opacity =
            '0';


          document.body.appendChild(
            textarea
          );


          textarea.focus();

          textarea.select();


          textarea.setSelectionRange(
            0,
            textarea.value.length
          );


          copied =
            document.execCommand(
              'copy'
            );


          textarea.remove();

        } catch (error) {

          copied = false;

        }

      }


      if (couponButton) {

        couponButton.classList.add(
          'is-copied'
        );


        setTimeout(function() {

          couponButton.classList.remove(
            'is-copied'
          );

        }, 1800);

      }


      if (!copied) {

        console.warn(
          'Não foi possível copiar automaticamente. Cupom:',
          COUPON_CODE
        );

      }

    }


    /* =========================================================
       CLIQUE CUPOM
    ========================================================= */

    if (couponButton) {

      couponButton.addEventListener(
        'click',
        function(event) {

          event.preventDefault();

          event.stopPropagation();

          copyCoupon();

        }
      );

    }


    /* =========================================================
       CLIQUE FORA
    ========================================================= */

    popup.addEventListener(
      'click',
      function(event) {

        if (
          event.target === popup
        ) {

          closePopup();

        }

      }
    );


    /* =========================================================
       ESC
    ========================================================= */

    document.addEventListener(
      'keydown',
      function(event) {

        if (
          event.key === 'Escape' &&
          popup.classList.contains(
            'is-visible'
          )
        ) {

          closePopup();

        }

      }
    );


    /* =========================================================
       EXIT INTENT
    ========================================================= */

    document.addEventListener(
      'mouseleave',
      function(event) {

        if (
          event.clientY > 0
        ) {

          return;

        }


        if (popupShown) {

          return;

        }


        if (hasSeenPopup()) {

          return;

        }


        openPopup();

      }
    );


    /* =========================================================
       API
    ========================================================= */

    window.UVAPopup99 = {

      open: function() {

        openPopup(true);

      },


      close: function() {

        closePopup();

      },


      reset: function() {

        try {

          localStorage.removeItem(
            STORAGE_KEY
          );

        } catch (error) {

        }


        popupShown = false;

        closePopup();


        console.log(
          'Popup UVA 9.9 liberado novamente.'
        );

      },


      hasSeen: function() {

        return hasSeenPopup();

      },


      copyCoupon: function() {

        return copyCoupon();

      }

    };


  })();