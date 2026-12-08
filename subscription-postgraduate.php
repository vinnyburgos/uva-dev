<section class="subscription">
  <h1 class="subscription__title">Faça aqui<br /> sua inscrição</h1>

  <div class="loader"></div>

  <div class="subscription__accordion">
    <div class="accordion__item">
      <p class="accordion__title">Escolha a opção de curso</p>

      <div class="accordion__content">
        <form class="accordion__form">
          <div class="form__input" style="display: none;">
            <select class="inpt-formas-de-ingresso">
              <option>Forma de ingresso</option>
            </select>
			<input type="text" placeholder="Forma de entrada" class="inpt-entrance-way">
          </div>

          <div class="form__input">
            <select class="inpt-modalidade">
              <option>Modalidade</option>
            </select>
          </div>

          <div class="form__input">
            <select class="inpt-campus">
              <option>Campus</option>
            </select>
          </div>

          <div class="form__input">
            <select class="inpt-curso">
              <option>Curso</option>
            </select>
          </div>

          <div class="form__input">
            <select class="inpt-turnos">
              <option>Turno</option>
            </select>
          </div>
        </form>

        <div class="accordion__buttons">
           <button class="accordion__button-next btn btn--pink" data-step="1">Seguinte</button>
        </div>
      </div>
    </div>

    <div class="accordion__item">
      <p class="accordion__title">Nova inscrição</p>

      <div class="accordion__content">
        <form class="accordion__form">
          <div class="form__input" data-placeholder="CPF">
            <input type="text" placeholder="CPF" class="inpt-cpf">
          </div>

          <div class="form__input">
            <input type="text" placeholder="Nome" class="inpt-nome">
          </div>

          <div class="form__input">
            <input type="text" placeholder="Sobrenome" class="inpt-sobrenome">
          </div>

          <div class="form__input">
            <input type="text" placeholder="Data de Nascimento" class="inpt-nascimento">
          </div>

          <div class="form__input">
            <input type="text" placeholder="E-mail" class="inpt-email">
          </div>

          <div class="form__input">
            <input type="text" placeholder="Repetir e-mail" class="inpt-email-confirmacao">
          </div>

          <div class="form__input form__input--sm">
            <input type="text" placeholder="DDD" class="inpt-ddd-telefone">
          </div>

          <div class="form__input form__input--md">
            <input type="text" placeholder="Telefone (Opcional)" class="inpt-telefone">
          </div>

          <div class="form__input form__input--sm">
            <input type="text" placeholder="DDD" class="inpt-ddd-celular">
          </div>

          <div class="form__input form__input--md">
            <input type="text" placeholder="Celular" class="inpt-celular">
          </div>
        </form>

        <div class="accordion__flex">
          <div class="accordion__buttons">
            <button class="accordion__button-next btn btn--pink" data-step="2">Seguinte</button>
          </div>

          <div class="accordion__errors">
            <p class="cpf">* CPF inválido. O campo deve ter 11 números e estar no seguinte formato: ***. ***.***-**.</p>
            <p class="email">* Formato inválido de e-mail. Deve conter @ e um dómínio: exemplo@domínio.com</p>
          </div>
        </div>
      </div>
    </div>

    <div class="accordion__item">
      <p class="accordion__title">Dados pessoais</p>

      <div class="accordion__content">
        <form class="accordion__form">
          <div class="form__list">
            <p class="form__text">Sexo</p>

            <div class="area-sexo"></div>
          </div>

          <div class="form__input">
            <input type="text" placeholder="Nome do Pai" class="inpt-pai" />
          </div>

          <div class="form__input">
            <input type="text" placeholder="Nome do Mãe" class="inpt-mae" />
          </div>

          <div class="form__input">
            <input type="text" placeholder="RG" class="inpt-rg" maxlength="11" />
          </div>

          <div class="form__list">
            <p class="form__text">Deficiência</p>

            <div class="area-necessidades-especiais"></div>
          </div>

          <div class="form__input form__input--4">
            <select class="inpt-nacionalidade">
              <option>Nacionalidade</option>
            </select>
          </div>

          <div class="form__input form__input--4">
            <select class="inpt-estado-naturalidade">
              <option>Estado de Naturalidade</option>
            </select>
          </div>

          <div class="form__input form__input--4">
            <select class="inpt-cidade-naturalidade">
              <option>Cidade de Naturalidade</option>
            </select>
          </div>

          <div class="form__input form__input--4">
            <select class="inpt-estado-civil">
              <option>Estado civil</option>
            </select>
          </div>

          <div class="form__list">
            <p class="form__text">Cor/Raça</p>

            <div class="area-cor-raca"></div>
          </div>
        </form>

        <div class="accordion__buttons">
		  <button class="accordion__button-next btn btn--pink" data-step="dados-pessoais">Seguinte</button>
        </div>
      </div>
    </div>

    <div class="accordion__item">
      <p class="accordion__title">Informações complementares</p>

      <div class="accordion__content">
        <form class="accordion__form">
          <div class="form__input">
            <input type="text" placeholder="CEP" class="inpt-cep" />
            <a
              class="form__find-cep"
              target="_blank"
              href="https://buscacepinter.correios.com.br/"
              >Clique aqui e Consulte o CEP</a
            >
          </div>

          <div class="form__input form__input--endereco">
            <input
              type="text"
              placeholder="Endereço"
              class="inpt-endereco"
            />
          </div>

          <div class="form__input form__input--sm">
            <input type="text" placeholder="Número" class="inpt-numero" />
          </div>

          <div class="form__input form__input--md form__input--complemento">
            <input
              type="text"
              placeholder="Complemento"
              class="inpt-complemento"
            />
          </div>

          <div class="form__input">
            <input type="text" placeholder="Bairro" class="inpt-bairro" />
          </div>

          <div class="form__input form__input--sm">
            <select class="inpt-uf">
              <option>UF</option>
            </select>
          </div>

          <div class="form__input form__input--md">
            <select class="inpt-cidade">
              <option>Selecione a cidade</option>
            </select>
          </div>
        </form>

        <div class="accordion__buttons">
		  <button class="accordion__button-next btn btn--pink" data-step="informacoes-complementares">Seguinte</button>
        </div>
      </div>
    </div>

    <div class="accordion__item">
      <p class="accordion__title">Formação acadêmica</p>

      <div class="accordion__content">
        <form class="accordion__form">
          <div class="form__list">
            <p class="form__text">Formado pela UVA</p>

            <input type="radio" name="formado-uva" id="formado-sim">
            <label for="formado-sim">Sim</label>

            <input type="radio" name="formado-uva" id="formado-nao">
            <label for="formado-nao">Não</label>
          </div>

		  <div class="form__input form__input--4">
            <input type="text" placeholder="Instituição" class="inpt-formacao-instituicao">
          </div>

          <div class="form__input form__input--4">
            <input type="text" placeholder="Ano de formação" class="inpt-formacao-ano">
          </div>

          <div class="form__input form__input--4">
            <input type="text" placeholder="Curso" class="inpt-formacao-curso">
          </div>

          <div class="form__input form__input--4">
            <input type="text" placeholder="Empresa onde trabalha" class="inpt-onde-trabalha">
          </div>

          <div class="form__input form__input--4">
            <input type="text" placeholder="Cargo" class="inpt-cargo-onde-trabalha">
          </div>

          <div class="form__input">
            <select class="inpt-como-conheceu">
              <option>Como conheceu a UVA</option>
            </select>
          </div>

          <div class="form__input">
            <select class="inpt-porque">
              <option>Porque escolheu a UVA</option>
            </select>
          </div>
        </form>

        <div class="accordion__buttons">
          <button class="accordion__button-next btn btn--pink" data-step="conclusion-postgraduate">Finalizar</button>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="confirmation" style="display: none">
  <h1 class="confirmation__title">confirmação de dados</h1>
  <p class="confirmation__subtitle">Por favor, revise seus dados</p>

  <div class="confirmation__item">
    <p class="item__title">Escolha a opção de curso</p>

    <div class="item__input">
      <p class="item__text">Forma de ingresso:</p>
      <p class="item__text lbl-formas-de-ingresso"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Modalidade:</p>
      <p class="item__text lbl-modalidade"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Campus:</p>
      <p class="item__text lbl-campus"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Curso:</p>
      <p class="item__text lbl-curso"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Turno:</p>
      <p class="item__text lbl-turnos"></p>
    </div>
  </div>

  <div class="confirmation__item">
    <p class="item__title">Nova inscrição</p>

    <div class="item__input">
      <p class="item__text">CPF:</p>
      <p class="item__text lbl-cpf"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Nome:</p>
      <p class="item__text lbl-nome"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Sobrenome:</p>
      <p class="item__text lbl-sobrenome"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Data de nascimento:</p>
      <p class="item__text lbl-nascimento"></p>
    </div>

    <div class="item__input">
      <p class="item__text">E-mail:</p>
      <p class="item__text lbl-email"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Telefone:</p>
      <p class="item__text lbl-telefone"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Celular:</p>
      <p class="item__text lbl-celular"></p>
    </div>
  </div>

  <div class="confirmation__item">
    <p class="item__title">Dados pessoais</p>

    <div class="item__input">
      <p class="item__text">Sexo:</p>
      <p class="item__text lbl-sexo"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Nome do pai:</p>
      <p class="item__text lbl-pai"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Nome da mãe:</p>
      <p class="item__text lbl-mae"></p>
    </div>

    <div class="item__input">
      <p class="item__text">RG:</p>
      <p class="item__text lbl-rg"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Necessidades especiais:</p>
      <p class="item__text lbl-necessidades-especiais"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Nacionalidade:</p>
      <p class="item__text lbl-nacionalidade"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Estado de naturalidade:</p>
      <p class="item__text lbl-estado-naturalidade"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Cidade de naturalidade:</p>
      <p class="item__text lbl-cidade-naturalidade"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Estado civil:</p>
      <p class="item__text lbl-estado-civil"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Cor/Raça:</p>
      <p class="item__text lbl-cor-raca"></p>
    </div>
  </div>

  <div class="confirmation__item">
    <p class="item__title">Informações complementares</p>

    <div class="item__input">
      <p class="item__text">CEP:</p>
      <p class="item__text lbl-cep"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Endereço:</p>
      <p class="item__text lbl-endereco"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Número:</p>
      <p class="item__text lbl-numero"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Complemento:</p>
      <p class="item__text lbl-complemento"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Bairro:</p>
      <p class="item__text lbl-bairro"></p>
    </div>

    <div class="item__input">
      <p class="item__text">UF:</p>
      <p class="item__text lbl-uf"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Cidade:</p>
      <p class="item__text lbl-cidade"></p>
    </div>
  </div>

  <div class="confirmation__item">
    <p class="item__title">Formação acadêmica</p>

    <div class="item__input">
      <p class="item__text">Instituição:</p>
      <p class="item__text lbl-formacao-instituicao"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Ano:</p>
      <p class="item__text lbl-formacao-ano"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Curso:</p>
      <p class="item__text lbl-formacao-curso"></p>
    </div>

	<div class="item__input">
      <p class="item__text">Onde trabalha:</p>
      <p class="item__text lbl-onde-trabalha"></p>
    </div>

	<div class="item__input">
      <p class="item__text">Cargo:</p>
      <p class="item__text lbl-cargo-onde-trabalha"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Como conheceu a UVA:</p>
      <p class="item__text lbl-como-conheceu"></p>
    </div>

    <div class="item__input">
      <p class="item__text">Porque escolheu a UVA:</p>
      <p class="item__text lbl-porque"></p>
    </div>
  </div>

  <div class="confirmation__check">
    <input type="checkbox" id="confirmation-check">
    <label for="confirmation-check">Li e aceito os <a href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.</label>
  </div>

  <div class="confirmation__buttons">
    <a href="#" class="confirmation__back">Voltar e corrigir</a>
    <button class="accordion__button-next btn btn--pink" data-step="save">Finalizar</button>
  </div>
</div>


