<!-- POPUP SAÍDA – UVA -->
<style>
  :root {
    --uva-blue: #10447D;
    --uva-yellow: #FAC700;
    --uva-green: #A8D300;
    --uva-white: #ffffff;
  }

  .uvapop__overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(0, 0, 0, 0.65);
  }

  .uvapop__overlay.is-visible {
    display: flex;
  }

  .uvapop__dialog {
    position: relative;
    width: min(92vw, 520px);
    min-height: 620px;
    overflow: hidden;
    background:
      radial-gradient(circle at 50% 40%, rgba(255, 255, 255, 0.08), transparent 45%),
      linear-gradient(180deg, #0b376a 0%, var(--uva-blue) 45%, #052b57 100%);
    box-shadow: 0 22px 70px rgba(0, 0, 0, 0.45);
  }

  .uvapop__close {
    position: absolute;
    top: 14px;
    right: 16px;
    z-index: 2;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.16);
    color: var(--uva-white);
    font-size: 28px;
    line-height: 30px;
    cursor: pointer;
  }

  .uvapop__body {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 58px 42px 46px;
    text-align: center;
    color: var(--uva-white);
    font-family: Arial, Helvetica, sans-serif;
  }

  .uvapop__brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 58px;
  }

  .uvapop__brand span {
    color: var(--uva-white);
    font-size: clamp(58px, 12vw, 92px);
    font-weight: 900;
    line-height: 0.85;
    letter-spacing: -4px;
  }

  .uvapop__brand i {
    display: block;
    width: clamp(62px, 11vw, 90px);
    height: clamp(62px, 11vw, 90px);
    border-radius: 50%;
    background: var(--uva-yellow);
  }

  .uvapop__headline {
    margin: 0;
    color: var(--uva-white);
    font-size: clamp(34px, 7vw, 54px);
    font-weight: 900;
    line-height: 1.12;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    text-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
  }

  .uvapop__modalidades {
    margin: 28px 0 54px;
    color: var(--uva-white);
    font-size: clamp(18px, 3.8vw, 28px);
    font-weight: 900;
    line-height: 1.15;
    text-transform: uppercase;
  }

  .uvapop__offer-label {
    margin: 0 0 8px;
    color: var(--uva-yellow);
    font-size: clamp(22px, 4.5vw, 34px);
    font-weight: 900;
    line-height: 1.1;
    text-transform: uppercase;
  }

  .uvapop__price {
    margin: 0 0 38px;
    color: var(--uva-yellow);
    font-size: clamp(86px, 19vw, 142px);
    font-weight: 900;
    line-height: 0.85;
    letter-spacing: -7px;
    text-transform: uppercase;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.18);
  }

  .uvapop__price span {
    letter-spacing: -10px;
  }

  .uvapop__cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: min(100%, 360px);
    min-height: 72px;
    padding: 18px 28px;
    border-radius: 8px;
    background: var(--uva-green);
    color: var(--uva-blue);
    font-size: clamp(24px, 5vw, 38px);
    font-weight: 900;
    line-height: 1;
    text-decoration: none;
    text-transform: uppercase;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: transform 0.2s ease, filter 0.2s ease;
  }

  .uvapop__cta:hover {
    transform: translateY(-2px);
    filter: brightness(1.05);
  }

  @media (max-width: 480px) {
    .uvapop__dialog {
      width: 100%;
      min-height: auto;
    }

    .uvapop__body {
      padding: 48px 22px 36px;
    }

    .uvapop__brand {
      margin-bottom: 44px;
    }

    .uvapop__modalidades {
      margin-bottom: 42px;
    }

    .uvapop__price {
      margin-bottom: 30px;
    }

    .uvapop__cta {
      min-height: 64px;
    }
  }
</style>

<div id="exit-popup" class="uvapop__overlay" aria-hidden="true">
  <div class="uvapop__dialog" role="dialog" aria-modal="true" aria-labelledby="uvapop-title">
    <button class="uvapop__close" aria-label="Fechar popup">&times;</button>

    <div class="uvapop__body">
      <div class="uvapop__brand" aria-label="UVA">
        <span>UVA</span>
        <i></i>
      </div>

      <h2 id="uvapop-title" class="uvapop__headline">
        ENTRE PARA O TIME<br>
        QUE PREPARA VOCÊ<br>
        PARA O MERCADO.
      </h2>

      <p class="uvapop__modalidades">
        PRESENCIAL, SEMIPRESENCIAL E EAD.
      </p>

      <p class="uvapop__offer-label">
        MENSALIDADES A PARTIR DE
      </p>

      <div class="uvapop__price">
        R$99<span>.</span>
      </div>

      <a
        href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA+%7C+Site+%7C+Botao+Garanta-sua-vaga+%7C+Popup"
        class="uvapop__cta"
      >
        GARANTA SUA VAGA
      </a>
    </div>
  </div>
</div>

<script>
  (function () {
    const popup = document.getElementById('exit-popup');
    const closeButton = popup.querySelector('.uvapop__close');

    function openPopup() {
      popup.classList.add('is-visible');
      popup.setAttribute('aria-hidden', 'false');
    }

    function closePopup() {
      popup.classList.remove('is-visible');
      popup.setAttribute('aria-hidden', 'true');
    }

    closeButton.addEventListener('click', closePopup);

    popup.addEventListener('click', function (event) {
      if (event.target === popup) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closePopup();
      }
    });

    let popupShown = false;

    document.addEventListener('mouseleave', function (event) {
      if (event.clientY <= 0 && !popupShown) {
        popupShown = true;
        openPopup();
      }
    });
  })();
</script>
<!-- FIM POPUP SAÍDA – UVA -->