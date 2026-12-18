<!-- POPUP SAÍDA – UVA -->
<style>
  :root {
    --uva-blue: #10447D;
    --uva-yellow: #FAC700;
    --uva-green: #A8D300;
    --uva-white: #ffffff;
    --uva-font: "futura-pt", sans-serif;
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
    padding: 40px 100px;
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
    font-family: var(--uva-font);
  }

  .uvapop__logo {
    display: block;
    width: min(34vw, 186px);
    height: auto;
    margin: 0 0 -18px;
    margin-top: -68px;
  }

  .uvapop__headline {
    margin: -18px;
    margin-top: -62px;
    color: var(--uva-white);
    font-size: clamp(20px, 4vw, 12px);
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
    margin: -41px 0 -26px;
    color: var(--uva-white);
    font-size: clamp(13px, 2.3vw, 9px);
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
    font-size: clamp(55px, 11vw, 53px);
    font-weight: 900;
    line-height: 0.8;
    letter-spacing: -6px;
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
    width: min(100%, 460px);
    min-height: 58px;
    padding: 14px 32px;
    border-radius: 8px;
    background: var(--uva-green);
    color: #004b78;
    font-size: clamp(21px, 3vw, 21px);
    font-weight: 900;
    line-height: 1;
    letter-spacing: 1px;
    word-spacing: 3px;
    text-decoration: none;
    text-transform: uppercase;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: transform 0.2s ease, filter 0.2s ease;
    margin-top: -30px;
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
      font-size: clamp (58px, 11vw, 51px);
    }

    .uvapop__cta {
      width: min(100%, 390px);
      min-height: 56px;
      font-size: clamp(20px, 5vw, 28px);
    }
  }

  .uvapop__small {
    margin-top: -30px;
  }

  * {
    box-sizing: border-box;
  }


  .semana-badge {
    width: 660px;
    height: 87px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 2px solid #ffc400;
    border-radius: 14px;
    margin-bottom: 20px;
  }

  .semana-badge__numero {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-top: 2px;
    padding-right: 3px;
    color: #ffc400;
    font-family: var(--uva-font);
    font-size: 45px;
    font-weight: 900;
    line-height: 0.9;
    letter-spacing: -1.5px;
    white-space: nowrap;
  }

  .semana-badge__texto {
    width: 100%;
    height: 18px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-bottom: 1px;
    font-size: 14px;
    font-weight: 900;
    line-height: 1;
    letter-spacing: 1.2px;
    white-space: nowrap;
  }

  .coupon {
    position: relative;
    width: min(100%, 430px);
    min-height: 92px;
    padding: 12px 24px 14px;
    overflow: visible;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: transparent;
    border: 1.5px dashed rgba(255, 255, 255, 0.85);
    border-radius: 12px;
  }

  /* Detalhes laterais do formato de cupom */
  .coupon::before,
  .coupon::after {
    content: "";
    position: absolute;
    top: 50%;
    width: 13px;
    height: 25px;
    transform: translateY(-50%);
    background: transparent;
  }

  .coupon::before {
    left: -2px;
    border-right: 1.5px solid rgba(255, 255, 255, 0.85);
    border-radius: 0 15px 15px 0;
  }

  .coupon::after {
    right: -2px;
    border-left: 1.5px solid rgba(255, 255, 255, 0.85);
    border-radius: 15px 0 0 15px;
  }

  .coupon__title {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;

    color: #ffffff;
    font-family: var(--uva-font);
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 2px;
    line-height: 1;
    text-align: center;
    white-space: nowrap;
  }

  .coupon__title::before,
  .coupon__title::after {
    content: "";
    width: 82px;
    height: 1px;
    background-color: #ffc400;
  }

  .coupon__code {
    margin-top: 8px;

    color: #ffc400;
    font-family: var(--uva-font);
    font-size: clamp(27px, 8vw, 39px);
    font-weight: 900;
    line-height: 1;
    letter-spacing: 1.5px;
    text-align: center;
    white-space: nowrap;
  }

  @media (max-width: 480px) {
    .coupon {
      padding-right: 15px;
      padding-left: 15px;
    }

    .coupon__title {
      gap: 8px;
      font-size: 13px;
      letter-spacing: 1.5px;
    }

    .coupon__title::before,
    .coupon__title::after {
      width: 54px;
    }

    .coupon__code {
      letter-spacing: 0;
    }
  }
</style>

<div id="exit-popup" class="uvapop__overlay" aria-hidden="true">
  <div class="uvapop__dialog" role="dialog" aria-modal="true" aria-labelledby="uvapop-title">
    <button class="uvapop__close" aria-label="Fechar popup">&times;</button>

    <div class="uvapop__body">
      <div class="semana-badge">
        <div class="semana-badge__numero">SEMANA DO ESTUDANTE UVA</div>
      </div>
      <h2 id="uvapop-title" class="uvapop__headline">
        <br>
        Graduação a partir de<br><br>

      </h2>
      <h3 id="uvapop-title" class="uvapop_preco" style="font-size: 63px; margin-top: -37px; font-family: var(--uva-font);">
        R$ 99/mês
      </h3>

      <p class="uvapop__modalidades">
        Garanta mais 5% de desconto na 1ª mensalidade

      </p>

      <div class="coupon">
        <div class="coupon__title">USE O CUPOM</div>

        <div class="coupon__code">ESTUDANTES5%</div>

        <span class="coupon__detail"></span>
      </div>

      <a
        href="https://www7.uva.br/inscricao/Home/IndexLab"
        class="uvapop__cta">
        Inscreva-se
      </a>
      <span class="uvapop__small">*Confira as condições e exceções em <a href="http://uva.br/regulamentos" style="color: #fff; text-decoration: underline;">uva.br/regulamentos</a>
        <br>*O cupom não é válido para candidatos que já possuem inscrição nem para o curso de Medicina.
      </span>

      <span class="uvapop__small texto-legal">Cupom válido de 10/08 a 25/08. Desconto de 5% aplicado exclusivamente à primeira parcela.</span>
    </div>
  </div>
</div>

<script>
  (function() {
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

    popup.addEventListener('click', function(event) {
      if (event.target === popup) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closePopup();
      }
    });

    document.addEventListener('mouseleave', function(event) {
      if (event.clientY <= 0 && !popupShown) {
        popupShown = true;
        openPopup();
      }
    });
  })();
</script>
<!-- FIM POPUP SAÍDA – UVA -->