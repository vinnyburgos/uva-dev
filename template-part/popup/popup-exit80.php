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
    width: min(94vw, 860px);
    max-height: 88vh;
    overflow: hidden;
    background:
      radial-gradient(circle at 50% 38%, rgba(255, 255, 255, 0.08), transparent 46%),
      linear-gradient(180deg, #0b376a 0%, var(--uva-blue) 46%, #052b57 100%);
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
    padding: 32px 72px 34px;
    text-align: center;
    color: var(--uva-white);
    font-family: Arial, Helvetica, sans-serif;
  }

  .uvapop__logo {
    display: block;
    width: min(34vw, 186px);
    height: auto;
    margin: 0 0 -18px;
    margin-top: -68px;
  }

  .uvapop__headline {
    margin: -12px;
    color: var(--uva-white);
    font-size: clamp(26px, 4vw, 36px);
    font-weight: 800;
    line-height: 1.04;
    letter-spacing: 1.5px;
    word-spacing: 4px;
    text-transform: uppercase;
    text-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
    transform: scaleX(1.06);
    transform-origin: center;
  }

  .uvapop__modalidades {
    margin: -20px 0 -26px;
    color: var(--uva-white);
    font-size: clamp(15px, 2.3vw, 17px);
    font-weight: 500;
    line-height: 1.1;
    letter-spacing: 1.2px;
    word-spacing: 3px;
    text-transform: uppercase;
    transform: scaleX(1.06);
    transform-origin: center;
  }

  .uvapop__offer-label {
    margin: -5px 0 -30px;
    color: var(--uva-yellow);
    font-size: clamp(18px, 2.7vw, 17px);
    font-weight: 500;
    line-height: 1.05;
    letter-spacing: 1.3px;
    word-spacing: 3px;
    text-transform: uppercase;
    transform: scaleX(1.06);
    transform-origin: center;
  }

  .uvapop__price {
    margin: -10px 0 -22px;
    color: var(--uva-yellow);
    font-size: clamp(72px, 11vw, 90px);
    font-weight: 700;
    line-height: 0.8;
    letter-spacing: -6px;
    text-transform: uppercase;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.18);
    font-family: 'futura-pt';
  }

  .uvapop__price span {
    letter-spacing: -10px;
  }

  .uvapop__cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: min(100%, 460px);
    min-height: 58px;
    padding: 14px 32px;
    border-radius: 8px;
    background: var(--uva-green);
    color: #ffffff;
    font-size: clamp(21px, 3vw, 21px);
    font-weight: 900;
    line-height: 1;
    letter-spacing: 1px;
    word-spacing: 3px;
    text-decoration: none;
    text-transform: uppercase;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: transform 0.2s ease, filter 0.2s ease;
  }

  .uvapop__cta:hover {
    transform: translateY(-2px);
    filter: brightness(1.05);
  }

  @media (max-width: 600px) {
    .uvapop__dialog {
      width: 94vw;
      max-height: 90vh;
    }

    .uvapop__body {
      padding: 32px 22px 30px;
    }

    .uvapop__logo {
      width: min(56vw, 210px);
      margin-bottom: 28px;
    }

    .uvapop__headline {
      font-size: clamp(24px, 7vw, 34px);
      letter-spacing: 0.8px;
      word-spacing: 2px;
      transform: scaleX(1.02);
    }

    .uvapop__modalidades {
      margin: 16px 0 26px;
      font-size: clamp(14px, 4vw, 20px);
      transform: scaleX(1.02);
    }

    .uvapop__offer-label {
      font-size: clamp(17px, 4.6vw, 22px);
      transform: scaleX(1.02);
    }

    .uvapop__price {
      margin-bottom: 24px;
      font-size: clamp(68px, 19vw, 96px);
    }

    .uvapop__cta {
      width: min(100%, 390px);
      min-height: 56px;
      font-size: clamp(20px, 5vw, 28px);
    }
  }

  .uvapop__small{
    margin-top: -30px;
  }
</style>

<div id="exit-popup" class="uvapop__overlay" aria-hidden="true">
  <div class="uvapop__dialog" role="dialog" aria-modal="true" aria-labelledby="uvapop-title">
    <button class="uvapop__close" aria-label="Fechar popup">&times;</button>

    <div class="uvapop__body">
      <img
        src=https://www.uva.br/conteudo/LOGO-BRANCA-e1725469178691.webp"
        alt="UVA"
        class="uvapop__logo"
      >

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
        R$ 99<span></span>
      </div>

      <a
        href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA+%7C+Site+%7C+Botao+Garanta-sua-vaga+%7C+Popup"
        class="uvapop__cta"
      >
        GARANTA SUA VAGA
      </a>
     <span class="uvapop__small">*Confira as condições e exceções em <a href="http://uva.br/regulamentos" style="color: #fff; text-decoration: underline;">uva.br/regulamentos</a></span>

    </div>
  </div>
</div>

<script>
  (function () {
    const popup = document.getElementById('exit-popup');

    if (!popup) return;

    const closeButton = popup.querySelector('.uvapop__close');
    let popupShown = false;

    function openPopup() {
      popup.classList.add('is-visible');
      popup.setAttribute('aria-hidden', 'false');
    }

    function closePopup() {
      popup.classList.remove('is-visible');
      popup.setAttribute('aria-hidden', 'true');
    }

    if (closeButton) {
      closeButton.addEventListener('click', closePopup);
    }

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

    document.addEventListener('mouseleave', function (event) {
      if (event.clientY <= 0 && !popupShown) {
        popupShown = true;
        openPopup();
      }
    });
  })();
</script>
<!-- FIM POPUP SAÍDA – UVA -->