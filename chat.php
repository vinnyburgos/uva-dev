<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<div class="chat">
  <div class="chat__modal">
    <div class="modal__close"></div>
    <div class="modal__top">
      <p>Assistente</p>
      <img src="<?php echo $pathToImages . 'uva-logo-chat.svg'?>" alt="UVA">
    </div>

    <p class="modal__text">Fale conosco. Para começar com o<br /> seu atendimento, insira seus dados:</p>

    <form class="modal__form">
      <div class="modal__input">
        <input type="text" name="nome" placeholder="Nome" />
      </div>

      <div class="modal__input">
        <input type="text" name="email" placeholder="E-mail" />
      </div>

      <div class="modal__input">
        <select>
          <option>É nosso aluno?</option>
        </select>
      </div>

      <div class="modal__input">
        <input type="text" name="tel" placeholder="Telefone" />
      </div>
    </form>

    <div class="modal__buttons">
      <a href="#" class="modal__back">Voltar</a>
      <a href="#" class="btn btn--pink">Enviar</a>
    </div>
  </div>

  <a href="#" class="chat__button"></a>

  <div class="buttons">
    <a href="#inscricao" rel="modal:open">Faça aqui sua inscrição</a>
    <a href="#informacoes" rel="modal:open">Solicitar informação</a>
  </div>
</div>
