<?php
$id = 17;
$idPageHome = get_page($id);

$doubts_js_relative = '/dist/js/components/doubts.js';
$doubts_js_path     = get_template_directory() . $doubts_js_relative;
$doubts_js_version  = file_exists($doubts_js_path)
  ? (string) filemtime($doubts_js_path)
  : '1.0.0';
?>
<section class="section-duvidas <?php echo $idPageHome !== get_the_ID() ? 'mt-0' : ''; ?>">
  <div class="wrapper section-duvidas__wrapper">
    <div class="section-duvidas__title">
      <h2 class="title title--duvidas circle-title circle-title--pink">
        Solicite informações sobre os cursos.
      </h2>
    </div>

    <div class="section-duvidas__form">
      <form
        id="form-duvidas-footer"
        class="form-duvidas"
        method="post"
        data-form="info-doubt-crm"
        data-doubts-handler="custom"
        data-landing="UVA | Site | Rodape"
        data-hubspot-endpoint="https://recursoslab.com/API/Hubspot/prod/contact.php"
        data-internal-endpoint="https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php"
        data-track-endpoint="<?php echo esc_url(get_template_directory_uri() . '/track.php'); ?>"
        aria-busy="false"
      >
        <div class="select">
          <select required name="info-type-course-crm">
            <option selected value="" disabled>Tipo de Curso</option>
          </select>
        </div>

        <div class="select">
          <select required name="info-modality-crm">
            <option selected value="" disabled>Modalidade</option>
          </select>
        </div>

        <div class="select">
          <select required name="info-campus-crm">
            <option selected value="" disabled>Campus</option>
          </select>
        </div>

        <div class="select">
          <select required name="info-courses-crm">
            <option selected value="" disabled>Curso</option>
          </select>
        </div>

        <div class="select">
          <select required id="info-contact-crm" name="info-contact-crm" aria-label="Preferencia de contato">
            <option value="default" disabled selected hidden>Preferência de contato</option>
            <option value="whatsapp">WhatsApp</option>
            <option value="email">E-mail</option>
            <option value="telefone">Telefone</option>
            <option value="qualquer">Qualquer</option>
          </select>
        </div>

        <input required type="text" name="name" placeholder="Nome" autocomplete="given-name">
        <input required type="text" name="surname" placeholder="Sobrenome" autocomplete="family-name">
        <input required type="text" id="doubt-cpf" minlength="14" name="cpf" placeholder="CPF" inputmode="numeric">
        <input required type="email" name="email" placeholder="E-mail" autocomplete="email">
        <input
          required
          type="text"
          class="tel"
          id="doubt-phone"
          name="phone"
          placeholder="Telefone Celular"
          autocomplete="tel"
          inputmode="tel"
        >

        <div class="modal__checkbox" id="modal_checkbox_out_f" style="display: inline-flex;">
          <input
            class="termos-checkbox"
            name="terms"
            required
            type="checkbox"
            id="termos-checkbox-footer"
            style="margin-right: 5px; height: auto; width: 14px;"
            checked
          >
          <label style="color: #fff;" for="termos-checkbox-footer" class="text-checkbox">
            Li e aceito os
            <a class="text-checkbox__link" href="/politica-de-privacidade/" target="_blank" rel="noopener">
              termos de uso e política de dados
            </a>
            da UVA.
          </label>
        </div>
      </form>

      <button
        type="submit"
        form="form-duvidas-footer"
        class="btn btn--pink"
        data-doubts-submit
        aria-controls="message-doubts"
        aria-busy="false"
      >
        Solicitar informação
      </button>

      <p
        id="message-doubts"
        class="section-duvidas__message"
        data-doubts-message
        role="status"
        aria-live="polite"
      >
        Perfeito! Em breve entraremos em contato com você!
      </p>
    </div>
  </div>
</section>

<style>
  @media (max-width: 900px) {
    #modal_checkbox_out_f {
      margin-top: 15px;
    }
  }
</style>

<script
  nowprocket
  defer
  src="<?php
    echo esc_url(
      get_template_directory_uri()
      . $doubts_js_relative
      . '?ver='
      . rawurlencode($doubts_js_version)
    );
  ?>"
></script>