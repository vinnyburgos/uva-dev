<?php include 'header-clean.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Inscricao ?>

<?php
  $idPage = get_post();
?>
<section class="inscricao">
  <div class="inscricao__content">
    <h1>
      FAÇA AQUI SUA INSCRIÇÃO 
    </h1>
    <h2>
      PREENCHA O FORMULÁRIO ABAIXO.
    </h2>
    
    
    <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="<?php echo $lyceymURL; ?>">
    <input type="hidden" id="et" name="et" value="5">
    <input type="hidden" id="codOferta" name="codOferta" value="">

    <div class="modal__input">
      <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome" />
      <input required type="text" name="NOME" placeholder="Nome" />
    </div>

    <div class="modal__input">
      <input required type="text" name="SOBRENOME" placeholder="Sobrenome" />
    </div>

    <div class="modal__input">
      <input required type="email" name="E_MAIL" placeholder="E-mail" />
    </div>

    <div class="modal__input">
      <input required type="hidden" name="DDD_FONE_CELULAR" />
      <input required type="hidden" name="FONE_CELULAR" />
      <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" />
    </div>

    <div class="modal__input">
      <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
    </div>

    <div class="modal__input">
      <select required id="inscri-entrance" name="ingresso">
        <?php include 'get-entrance.php'; ?>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-modality" name="modalidade" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-campus" name="campus" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-course" name="curso" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-turn" name="turno" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__buttons">
      <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
      <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" disabled>Continuar Inscrição</button>
    </div>
  </form>
            
            
    <form name="inscricao">
        <div class="input-wrapper">
          <select required name="inscricao-entrance">
            <option>Forma de ingresso</option>
          </select>
        </div>

        <div class="input-wrapper">
          <select required name="inscricao-modality">
            <option>Modalidade</option>
          </select>
        </div>

        <div class="input-wrapper">
          <select required name="inscricao-campus">
            <option>Campus</option>
          </select>
        </div>

        <div class="input-wrapper">
          <select required name="inscricao-course">
            <option>Curso</option>
          </select>
        </div>

        <div class="input-wrapper">
          <select required name="inscricao-turn">
            <option>Turno</option>
          </select>
        </div>

        <button class="btn" id="inscricao-btn" disabled>CONTINUAR INSCRIÇÃO</button>
      </form>
  </div>
  <div class="inscricao__footer">
    Copyright <?php echo date("Y"); ?>
  </div>
</section>
  
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<?php wp_footer(); ?>