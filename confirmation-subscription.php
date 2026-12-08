<div class="header__logo header__logo--printer">
  <a href="/">
    <img src="<?php echo $pathToImages . 'header_logo.svg'?>" alt="Logo">
  </a>
</div>

<section class="confirmation-subscription">
  <div class="wrapper">
    <div class="container">
      <div class="header-subscription">
        <p class="header-subscription__title">Confirmação de Inscrição</p>
        <a class="header-subscription__link" onClick="window.print()" href="#">
          <img src="<?php echo $pathToImages . 'printer.svg'?>" alt="Imprimir"/>
        </a>
      </div>

      <div class="content-subscription content-subscription--list">
        <p class="content-subscription__subtitle">
          Sua inscrição foi confirmada! Em breve, você receberá uma cópia no e-mail <span class="lbl-email"></span>
        </p>

        <div class="content-subscription__item">
          <h2 class="content-subscription__title">Escolha a opção de curso</h2>

          <ul class="list-subscription">
            <li class="list-subscription__item"><b>Modalidade:</b> <span class="lbl-modalidade"></span></li>
            <li class="list-subscription__item"><b>Curso de Origem:</b> <span class="lbl-curso"></span></li>
            <li class="list-subscription__item"><b>Campus:</b> <span class="lbl-campus"></span></li>
            <li class="list-subscription__item"><b>Turno:</b> <span class="lbl-turno"></span></li>
          </ul>
        </div>

        <div class="content-subscription__item">
          <h2 class="content-subscription__title">Nova Inscrição</h2>

          <ul class="list-subscription">
            <li class="list-subscription__item"><b>CPF:</b> <span class="lbl-cpf"></span></li>
            <li class="list-subscription__item"><b>Nome:</b> <span class="lbl-nome"></span></li>
            <li class="list-subscription__item"><b>Sobrenome:</b> <span class="lbl-sobrenome"></span></li>
            <li class="list-subscription__item"><b>Data de Nascimento:</b> <span class="lbl-data-nascimento"></span></li>
            <li class="list-subscription__item"><b>E-mail:</b> <span class="lbl-email"></span></li>
            <li class="list-subscription__item"><b>Telefone:</b> <span class="lbl-telefone"></span></li>
            <li class="list-subscription__item"><b>Celular:</b> <span class="lbl-celular"></span></li>
          </ul>
        </div>

        <div class="content-subscription__item">
          <h2 class="content-subscription__title">Dados Pessoais</h2>

          <ul class="list-subscription">
            <li class="list-subscription__item"><b>Sexo:</b> <span class="lbl-sexo"></span></li>
            <li class="list-subscription__item"><b>RG:</b> <span class="lbl-rg"></span></li>
            <li class="list-subscription__item"><b>Necessidades especiais:</b> <span class="lbl-necessidades-especiais"></span></li>
          </ul>
        </div>

        <div class="content-subscription__item">
          <h2 class="content-subscription__title">Informações Complementares</h2>

          <ul class="list-subscription">
            <li class="list-subscription__item"><b>CEP:</b> <span class="lbl-cep"></span></li>
            <li class="list-subscription__item"><b>Endereço:</b> <span class="lbl-endereco"></span></li>
            <li class="list-subscription__item"><b>Número:</b> <span class="lbl-numero"></span></li>
            <li class="list-subscription__item"><b>Complemento:</b> <span class="lbl-complemento"></span></li>
            <li class="list-subscription__item"><b>Bairro:</b> <span class="lbl-bairro"></span></li>
            <li class="list-subscription__item"><b>UF:</b> <span class="lbl-uf"></span></li>
            <li class="list-subscription__item"><b>Cidade:</b> <span class="lbl-cidade"></span></li>
          </ul>
        </div>

        <div class="content-subscription__item item-escolha-prova">
          <h2 class="content-subscription__title ttl-prova" style="display: none;">Escolha sua Prova</h2>
          <h2 class="content-subscription__title ttl-apresentacao" style="display: none;">Carta de Apresentação</h2>

          <ul class="list-subscription">
          <li class="list-subscription__item ttl-apresentacao" style="display: none;"><b>Carta de apresentação:</b> <span class="lbl-carta"></span></li>
            <li class="list-subscription__item ttl-apresentacao" style="display: none;"><b>Declaro que as infomações que constam nesta carta são de minha responsabilidade:</b> Sim</li>
            <li class="list-subscription__item ttl-prova" style="display: none;"><b>Forma de ingresso:</b> <span class="lbl-forma">Concurso Vestibular</span></li>
            <li class="list-subscription__item ttl-prova" style="display: none;"><b>Local da prova:</b> <span class="lbl-local-prova"></span></li>
            <li class="list-subscription__item ttl-prova" style="display: none;"><b>Data da prova:</b> <span class="lbl-data-prova"></span></li>
            <li class="list-subscription__item"><b>Como conheceu a UVA:</b> <span class="lbl-como-conheceu"></span></li>
            <li class="list-subscription__item"><b>Por que escolheu a UVA:</b> <span class="lbl-por-que-uva"></span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
