// popup-exit.js — Popup de saída controlado por intervalo de tempo
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('exit-popup');
    if (!overlay) {
        console.warn('Popup de saída não encontrado (#exit-popup).');
        return;
    }

    // === CONFIGURAÇÕES ===
    const STORAGE_KEY = 'exitPopupLastShown';
    const EXPIRATION_MINUTES = 10; // tempo mínimo entre exibições
    let hasShownThisPage = false;

    const closeBtn = overlay.querySelector('.uvapop__close');
    const couponBtn = overlay.querySelector('#uva-coupon');
    const couponCode = couponBtn ? (couponBtn.getAttribute('data-coupon') || '').trim() : '';

    // === Verifica se já passou o tempo mínimo ===
    function canShowPopup() {
        const lastShown = localStorage.getItem(STORAGE_KEY);
        if (!lastShown) return true; // nunca exibido
        const diffMinutes = (Date.now() - parseInt(lastShown, 10)) / 60000;
        return diffMinutes >= EXPIRATION_MINUTES;
    }

    // === Exibe o popup ===
    function openPopup() {
        if (hasShownThisPage) return; // evita múltiplas aberturas na mesma página
        if (!canShowPopup()) return;  // respeita o intervalo configurado

        overlay.style.display = 'flex';
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        
        localStorage.setItem(STORAGE_KEY, Date.now().toString());
        hasShownThisPage = true;

        document.removeEventListener('mouseout', exitIntentHandler);
        console.log('[Popup Saída] Exibido.');
    }

    // === Fecha o popup ===
    function closePopup() {
        overlay.style.display = 'none';
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        console.log('[Popup Saída] Fechado.');
    }

    // === Detecta saída do mouse pelo topo ===
    function exitIntentHandler(e) {
        const leavingTop = (e.clientY <= 0) || (!e.relatedTarget && e.clientY < 10);
        if (leavingTop) openPopup();
    }

    // === Liga o detector de saída ===
    document.addEventListener('mouseout', exitIntentHandler);

    // === Eventos de fechamento ===
    function copyCoupon() {
        if (!couponCode || !couponBtn) return;

        function markCopied() {
            couponBtn.classList.add('is-copied');
            window.setTimeout(function() {
                couponBtn.classList.remove('is-copied');
            }, 1800);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(couponCode).then(markCopied).catch(function() {
                fallbackCopy();
            });
            return;
        }

        fallbackCopy();

        function fallbackCopy() {
            var field = document.createElement('textarea');
            field.value = couponCode;
            field.setAttribute('readonly', '');
            field.style.position = 'fixed';
            field.style.left = '-9999px';
            document.body.appendChild(field);
            field.select();
            try {
                if (document.execCommand('copy')) markCopied();
            } catch (error) {
                console.warn('Não foi possível copiar o cupom.');
            }
            field.remove();
        }
    }

    if (closeBtn) closeBtn.addEventListener('click', closePopup);
    if (couponBtn) couponBtn.addEventListener('click', copyCoupon);
    overlay.addEventListener('click', function(ev) {
        if (ev.target === overlay) closePopup();
    });
    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape') closePopup();
    });

    // === Gatilho manual para debug ===
    window.openExitPopup = openPopup;
    console.log('[Popup Saída] Script ativo. Intervalo mínimo:', EXPIRATION_MINUTES, 'minutos');
});