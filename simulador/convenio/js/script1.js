$(document).ready(function () {
  // BASES
  var json_base = WPURLS.urlTheme + "/simulador/convenio/base/tabela.php";
  var json_consulta = WPURLS.urlTheme + "/simulador/convenio/base/consulta.php";
  console.log(json_base);
  // JAVASCRIPT DE CONTEÚDO
  $("#turno").change(function () {
    var modal = $('#modal').val();
    var tipo = $('#tipo').val();
    var turno = $('#turno').val();
    var campus = $('#campus').val();
    // console.log(modal + " " + tipo + " " + turno + " " + campus);
    if (tipo == tipo) {
      $.getJSON(json_base, {
        turno: turno,
        modal: modal,
        tipo: tipo,
        campus: campus
      }, function (j) {
        //console.log(objCurso);
        var objCurso = j;
        var options = "<option value=''>" + $('#curso').children('option:first-child').text() + "</option>";
        $.each(objCurso, function (i, e) {
          options += '<option value="' + e.idsistema + ";" + e.curso + ";" + e.tipoOp + ";" + e.id + '">' + e.curso + '</option>';
        });
        $('#curso').html(options);
      });
    }
  });
  // DESCUBRA
  $("#descubra").click(function () {
          if( $('#campus option:selected').val() == 'Campus' || $('#campus option:selected').val() == '' || $('#campus option:selected').val() == 'undefined' || $('#curso option:selected').val() == 'Curso' || $('#curso option:selected').val() == '' || $('#curso option:selected').val() == 'undefined' ||  $('#modal option:selected').val() == '' || $('#modal option:selected').val() == 'undefined' || $('#forma option:selected').val() == '' || $('#forma option:selected').val() == 'undefined' || $('#tipo option:selected').val() == '' || $('#tipo option:selected').val() == 'undefined' || $('#turno option:selected').val() == '' || $('#turno option:selected').val() == 'undefined'){ 
      alert("Por favor preencha os dados corretamente!");
    }else {

    //HERE 09/12/2021
    data = new Date();
    dias = 10;
    data.setDate(data.getDate() + dias);

    //var opcoes = { year: 'numeric', month: 'long', day: 'numeric' };
    dataExtenso = data.toLocaleDateString("pt-BR");

    var larguraTela = window.innerWidth;
    //console.log(e);
    // mudando banner
    if (larguraTela <= 768) {
      $(".banner").css("background-image", "url(img/banner_mobile.jpg)");
    } else {
      // $(".banner").css("background-image", "url(img/banner2.jpg)");
    }
    // validadores
    var cpfvalido = $("#cpf").hasClass('valid');
    var celvalido = $("#celular").hasClass('valid');
    var emailvalido = $("#email").hasClass('valid');
    var nomeValido = $("#nome").hasClass('valid');

    if (!$('#termos_aceite').is(":checked")) {
      alert('Aceite os termos de uso para prosseguir.');
    }

    //empresa marcada
    empresaVal = $('#empresa').val();

    if (empresaVal && cpfvalido == true && celvalido == true && emailvalido == true && nomeValido == true && $('#termos_aceite').is(":checked")) {
      // DADOS VESTIBULAR
      var curso = $('#curso').val();
      var modal = $('#modal').val();
      var tipo = $('#tipo').val();

      var splitCurso = curso.split(";");
      var idCRM = splitCurso[0];
      idCRM = idCRM.replace('_', '.');

      var nomeCurso = splitCurso[1];
      var tipoOp = splitCurso[2];
      var idCurso = splitCurso[3];

      /*

                  if (tipo == "grad") {
                      if (modal == "presencial") {
                          idCRM = "01." + idCRM;
                      } else if (modal == "virtual") {
                          idCRM = "03." + idCRM;
                      } else if (modal == "Semipresencial") {
                          idCRM = "01." + idCRM;
                      }
                  } else if (tipo == "pos") {
                      if (modal == "presencial") {
                          idCRM = "02." + idCRM;
                      } else if (modal == "virtual") {
                          idCRM = "07." + idCRM;
                      }
                  }
      */



      console.log("idCRM: " + idCRM + " Nome: " + nomeCurso + " Tipo: " + tipoOp + " IdCurso: " + idCurso);


      var campus = $('#campus').val();
      var forma = $('#forma').val();
      var campanha = $('#campanha').val();
      var tipoCampanha = $('#tipoCampanha').val();
      var turno = $('#turno').val();
      var origem = $('#origem').val();
      // DADOS LEADS
      var nome = $('#nome').val();
      // O campo contem o nome completo. Nao depender da variavel global
      // "sobrenome", criada indiretamente pelo plugin de validacao.
      var sobrenomeParaHash = String(nome || '').trim().split(/\s+/).slice(1).join(' ');
      var cpf = $('#cpf').val();
      var email = $("#email").val();
      var cel = $('#celular').val();
      var empresa = $('#empresa').val();
      // dados analitycs
      var landingSource = $('#landingSource').val();
      var landingMedium = $('#landingMedium').val();
      var landingTerm = $('#landingTerm').val();
      var landingContent = $('#landingContent').val();
      var landingIP = $('#landingIP').val();
      var forma_contato = $('#info-contact-crm-b2b').val();

      //alert(forma);

      if (forma === 'RI') {
          $('#novoLegal2').html('<p id="novoLegal2" class="simulador-texto-2"><b>Lembre-se: o concurso de reingresso é destinado a quem deseja reingressar no mesmo curso que saiu. Para ingressar em um novo curso, opte por uma das outras opções: vestibular, ENEM, transferência ou portador de diploma.</b></p>');
      }

      //INFO DE enem
      if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {

        //fraseEnem = "<p>A graduação é paga em 6 parcelas com vencimentos de julho a dezembro. Para evitar o acúmulo de mensalidades vencidas você pode optar pelo plano de pagamento em 4 parcelas, com vencimentos de setembro a dezembro. A alteração do plano de pagamento não altera o valor total do período letivo. Solicite pelo chat do nosso site, pelo <a target='_blank' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a>, pelo telefone (21) 2574-8888, ou compareça à Central de Admissão do Campus. Atenção: o desconto será válido apenas para o campus, o curso, o turno e a forma de ingresso selecionados no simulador. Para manter o desconto ao longo do curso o CR (Coeficiente de Rendimento Acadêmico) deverá ser igual ou superior a 6.</p>";
        //FRASE ANTES 04/03 fraseEnem = "<p><strong>Atenção:</strong> *Isenção concedida após o pagamento da primeira mensalidade do plano de pagamento da semestralidade em 6 mensalidades. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.</p>";
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6 e comprove semestralmente vínculo com a empresa conveniada. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

        if (campus == "298") {
          fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";
          fraseEnem = fraseEnem + "<p style='margin-top: -10px;color: #E60073; font-weight: bold; text-decoration: underline;'>As aulas de graduação presencial do campus Botafogo começam no segundo semestre.</p>";
        }


        //cabo frio
        if (campus == "4") {

          var str = curso;
          var ast = "DIREITO";
          var ast2 = "ENFERMAGEM";
          var ast3 = "FISIOTERAPIA";
          var ast4 = "PSICOLOGIA";
          var ast5 = "ENGENHARIA CIVIL";

          //console.log(forma);

          if (str.indexOf(ast) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast2) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast3) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast4) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }
        }
      } else if (modal == "virtual" && forma == "EN") {
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante to <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
      } else if (modal == "virtual" && tipo == "pos") {
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, ligue para 21 2018-1231. <b>Desconto válido somente para novos alunos.</b></p>";
      } else if (tipo == "grad" && (forma == "TE" || forma == "PD") && modal == "presencial") {
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Se preferir, você poderá pagar o valor total do semestre letivo em 4 parcelas de março a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";

        if (campus == "298") {
          fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus.</p>";
          fraseEnem = fraseEnem + "<p style='margin-top: -10px;color: #E60073; font-weight: bold; text-decoration: underline;'>As aulas de graduação presencial do campus Botafogo começam no segundo semestre.</p>";
        }

        //cabo frio
        if (campus == "4") {
          fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Se preferir, você poderá pagar o valor total do semestre letivo em 4 parcelas de março a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";

        }

        //cabo frio
        if (campus == "4") {

          var str = curso;
          var ast = "DIREITO";
          var ast2 = "ENFERMAGEM";
          var ast3 = "FISIOTERAPIA";
          var ast4 = "PSICOLOGIA";
          var ast5 = "ENGENHARIA CIVIL";

          //console.log(forma);

          if (str.indexOf(ast) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast2) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast3) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast4) > -1) {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

          if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
            //console.log('foi regra hahaha');
            fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + ". Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

          }

        }

      } else {
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
      }

      //REGRA GEAD GERAL ----------------------------- here2
      if (modal == "virtual" && tipo == "grad") {
        fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, unidade e a forma de ingresso selecionados no simulador. Desconto da 3ª mensalidade em diante será renovado semestralmente até o final de curso para o aluno que mantiver o Coeficiente de Rendimento (CR) igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
      }



      // if (tipo == "grad" && forma == "UOV" && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {
      //     fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até "+dataExtenso+" (até "+dias+" dias depois do cadastro). Isenção total da segunda cota da semestralidade; válida apenas para matrículas nesta semana. Consulte as datas de vencimento das parcelas do semestre pelo chat do nosso site ou por um destes e-mails:admissaocabofrio@uva.br,admissaotijuca@uva.br,  admissaobarra@uva.br. Atenção: o desconto será válido apenas para o curso, o campus e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6.</p>";
      // }else if(modal == "virtual" && forma=="EN"){
      //   fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até "+dataExtenso+" (até "+dias+" dias depois do cadastro). Desconto válido somente para CR igual ou superior a 6, curso, campus,turno e forma de ingresso escolhidos, e para matrículas realizadas até a próxima semana.</p><p class='bold'>* Nota do ENEM mínima de 350 pts.</p>";
      // } else {
      //   fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até "+dataExtenso+" (até "+dias+" dias depois do cadastro). Desconto válido somente para CR igual ou superior a 6, curso, campus, turno e forma de ingresso escolhidos, e para matrículas realizadas até a próxima semana. Consulte as datas de vencimento das parcelas do semestre pelo chat do nosso site ou por um destes e-mails: admissaocabofrio@uva.br, admissaotijuca@uva.br, admissaobarra@uva.br</p>";
      // }
      // CONDIÇÃO QUE VERIFICA SE OS CAMPOS ESTÃO VAZIOS

      /* HERE 02/08/2021 */
      if (nome != "" && cpf != "" && email != "" & cel != "" && idCurso && forma != "" && campus) {

        $("#simulador-simule").hide(5);
        $("#resultado").show(5);
        console.info('[Simulador convenio] Etapa: tela de resultado aberta', { idCurso: idCurso });


        // condicion para cambio de estilos segun pregrado y presencial
        $("section.banner").removeClass('grado-presencial grado-distancia posgrado');
        if (tipo == "grad" && modal == "presencial") {

          $("section.banner").addClass('grado-presencial');
          $("img.image_dynamic").hide();
          $("img#campanhaBanner-grad-pres").show();
          //$("img.campanhaLogo").attr("src", "img/logoUVA-grad-pres.png");

        }

        // condicion para cambio de estilos segun pregrado y distancia
        if (tipo == "grad" && modal == "virtual") {

          $("section.banner").addClass('grado-distancia');
          $("img.image_dynamic").hide();
          $("img#campanhaBanner-grad-virtual").show();
          $("img.campanhaLogo").attr("src", "img/logoUVA-grad-dist.png");

        }


        // condicion para cambio de estilos segun pregrado y distancia
        if (tipo == "pos") {

          $("section.banner").addClass('posgrado');
          $("img.image_dynamic").hide();
          $("img.campanhaLogo").hide();
          // $("img#campanhaBanner-pos").show();

        }

        // ENVIAR DATA-SEND
        enviarAnalytics(modal, nomeCurso, tipo, forma);


        function enviarAnalytics(modal, idCurso, tipo, forma) {

          switch (forma) {
            case "UOV":
              forma = "Vestibular";
              break;
            case "UOV_O":
              forma = "Vestibular_online";
              break;
            case "TE":
              forma = "Transferencia";
              break;
            case "PD":
              forma = "Portador-diploma";
              break;
            case "EN":
              forma = "ENEM";
              break;
            case "PA":
              forma = "Vestibular Agendado";
              break;
            default:
          }

          console.log("modalidade: " + modal);
          console.log("nomeCurso: " + idCurso);
          console.log("formacao: " + tipo);
          console.log("ingresso: " + forma + "-simulador");

          var guid = new Date().getUTCMilliseconds();

          // Falhas no monitoramento nao devem interromper o calculo do desconto.
          if (window.dataLayer && typeof window.dataLayer.push === 'function') {
            window.dataLayer.push({
              "event": "DATA_SEND",
              "modalidad": modal,
              "programa": idCurso,
              "type": tipo,
              "ingresso": forma + "-simulador"
            });
          }

          // alert(msg);
        }


        nomeEmpresa = $('#form-desconto > div.simulator__form-flex > div:nth-child(7) > span > span.selection > span > span.select2-selection__rendered').html();
        empresa = '';
        empresa = nomeEmpresa;


        // SALVANDO DADOS VIA POST COM AJAX
        //var dados = 'campanha=' + campanha + '&landingSource=' + landingSource + '&landingMedium=' + landingMedium + '&landingTerm=' + landingTerm + '&landingContent=' + landingContent + '&landingIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&tipoOp=' + tipoOp + '&turno=' + turno + '&campus=' + campus + '&curso=' + idCRM + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '';
        var dados = 'campanha=' + campanha + '&landingSource=' + landingSource + '&landingMedium=' + landingMedium + '&landingTerm=' + landingTerm + '&landingContent=' + landingContent + '&landingIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&tipoOp=' + tipoOp + '&turno=' + turno + '&campus=' + campus + '&curso=' + idCRM + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '&empresa='+ empresa +'';
        console.log(dados);
        // SALVANDO DADOS VIA AJAX
        $.ajax({
          type: "POST",
          url: WPURLS.urlTheme + "/simulador/convenio/control/controlLeads.php",
          data: dados
        });


        function getCookie(name) {
          var value = `; ${document.cookie}`;
          var parts = value.split(`; ${name}=`);
          if (parts.length === 2) return parts.pop().split(";").shift();
      }
      // O cookie HubSpot pode nao existir (consentimento, navegador novo ou DEV).
      var hutk = getCookie('hubspotutk') || '';

      var nomeCursoV = curso;
      var curso = 
        $('#curso option').filter(function () { return $(this).html() == nomeCursoV; }).val() +
        '#' +
        nomeCursoV
      ;


      url_string = window.location.href;
      url = new URL(url_string);

      // A consulta de cupom e opcional; nao interromper lead ou desconto se o script nao estiver carregado.
      if (typeof window.buscaCupom === 'function') {
        window.buscaCupom();
      } else {
        console.warn('[Simulador convenio] Cupom indisponivel; prosseguindo com a simulacao.');
      }
      
      var dadosHub =
          + '999=' + "999"
          + '&landing=' + "UVA | Site | Simulador B2B"
          + '&ies=' + "UVA"
          + '&campanha=' + campanha
          + '&utmSource=' + url.searchParams.get("utm_source")
          + '&utmMedium=' + url.searchParams.get("utm_medium")
          + '&utmTerm=' + url.searchParams.get("utm_term")
          + '&utmContent=' + url.searchParams.get("utm_content")
          + '&utmIP=' + url.searchParams.get("utm_campaign")
          + '&tipo=' + tipo
          + '&modal=' + modal
          + '&turno=' + $('#turno option:selected').html()
          + '&campus=' + $('#campus option:selected').val() +'#'+ $('#campus option:selected').html()
          + '&curso=' + idCRM  + "#" + $('#curso option:selected').html()
          + '&origem=' + origem
          + '&forma=' + forma
          + '&nome=' + nome
          + '&email=' + email
          + '&cpf=' + cpf
          + '&celular=' + cel
          + '&empresa=' + empresa
          + '&hutk=' + hutk
          + '&url_request=' + encodeURIComponent(window.location.href)
  + '&forma_contato=' + forma_contato
      +'';
      
      // SALVANDO DADOS HUBSPOT
      $.ajax({
          type: "POST",
          async: false,
          url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
          data: dadosHub
      });

          //META
          var userIP = $('#userIP').val();
var sha256 = function sha256(ascii) {
function rightRotate(value, amount) {
    return (value>>>amount) | (value<<(32 - amount));
};

var mathPow = Math.pow;
var maxWord = mathPow(2, 32);
var lengthProperty = 'length'
var i, j; // Used as a counter across the whole file
var result = ''

var words = [];
var asciiBitLength = ascii[lengthProperty]*8;

//* caching results is optional - remove/add slash from front of this line to toggle
// Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
// (we actually calculate the first 64, but extra values are just ignored)
var hash = sha256.h = sha256.h || [];
// Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
var k = sha256.k = sha256.k || [];
var primeCounter = k[lengthProperty];
/*/
var hash = [], k = [];
var primeCounter = 0;
//*/

var isComposite = {};
for (var candidate = 2; primeCounter < 64; candidate++) {
    if (!isComposite[candidate]) {
        for (i = 0; i < 313; i += candidate) {
            isComposite[i] = candidate;
        }
        hash[primeCounter] = (mathPow(candidate, .5)*maxWord)|0;
        k[primeCounter++] = (mathPow(candidate, 1/3)*maxWord)|0;
    }
}

ascii += '\x80' // Append Ƈ' bit (plus zero padding)
while (ascii[lengthProperty]%64 - 56) ascii += '\x00' // More zero padding
for (i = 0; i < ascii[lengthProperty]; i++) {
    j = ascii.charCodeAt(i);
    if (j>>8) return; // ASCII check: only accept characters in range 0-255
    words[i>>2] |= j << ((3 - i)%4)*8;
}
words[words[lengthProperty]] = ((asciiBitLength/maxWord)|0);
words[words[lengthProperty]] = (asciiBitLength)

// process each chunk
for (j = 0; j < words[lengthProperty];) {
    var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
    var oldHash = hash;
    // This is now the undefinedworking hash", often labelled as variables a...g
    // (we have to truncate as well, otherwise extra entries at the end accumulate
    hash = hash.slice(0, 8);
    
    for (i = 0; i < 64; i++) {
        var i2 = i + j;
        // Expand the message into 64 words
        // Used below if 
        var w15 = w[i - 15], w2 = w[i - 2];

        // Iterate
        var a = hash[0], e = hash[4];
        var temp1 = hash[7]
            + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
            + ((e&hash[5])^((~e)&hash[6])) // ch
            + k[i]
            // Expand the message schedule if needed
            + (w[i] = (i < 16) ? w[i] : (
                    w[i - 16]
                    + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15>>>3)) // s0
                    + w[i - 7]
                    + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2>>>10)) // s1
                )|0
            );
        // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
        var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
            + ((a&hash[1])^(a&hash[2])^(hash[1]&hash[2])); // maj
        
        hash = [(temp1 + temp2)|0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
        hash[4] = (hash[4] + temp1)|0;
    }
    
    for (i = 0; i < 8; i++) {
        hash[i] = (hash[i] + oldHash[i])|0;
    }
}

for (i = 0; i < 8; i++) {
    for (j = 3; j + 1; j--) {
        var b = (hash[i]>>(j*8))&255;
        result += ((b < 16) ? 0 : '') + b.toString(16);
    }
}
return result;
};

email_hash = sha256(email);
ph_hash = sha256(cel);
name_hash = sha256(nome);
lastname_hash = sha256(sobrenomeParaHash);

var utcTimestamp = new Date().getTime();
var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

clientUserAgent = navigator.userAgent;

var data_json_meta = '';
data_json_meta += '{';
data_json_meta += '    "data": [{';
data_json_meta += '        "event_name": "Lead",';
data_json_meta += '        "event_id": "lead_01",';
data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
data_json_meta += '        "action_source": "website",';
data_json_meta += '        "user_data": {';
data_json_meta += '            "em": "' + email_hash + '",';
data_json_meta += '            "ph": "' + ph_hash + '",';
data_json_meta += '            "fn": "' + name_hash + '",';
data_json_meta += '            "ln": "' + lastname_hash + '",';
data_json_meta += '            "client_ip_address": "' + userIP + '",'; 
data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"'; 
data_json_meta += '        }'; 
data_json_meta += '    }]';
data_json_meta += '}'; 


fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
method: 'POST',
headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json'
},
body: data_json_meta
})
.then(response => response.json())
.then(response => console.log(JSON.stringify(response)))
console.log(data_json_meta);

      // BANCO INTERNO
    var dadosInternos =
    + '999=' + "999"
    + '&landing=' + "UVA | Site | Simulador B2B"
    + '&ies=' + "UVA"
    + '&utmSource=' + url.searchParams.get("utm_source")
    + '&utmMedium=' + url.searchParams.get("utm_medium")
    + '&utmTerm=' + url.searchParams.get("utm_term")
    + '&utmContent=' + url.searchParams.get("utm_content")
    + '&utmIP=' + url.searchParams.get("utm_campaign")
    + '&tipo=' + tipo
    + '&modal=' + modal 
    + '&turno=' + $('#turno option:selected').html()
    + '&campus=' + $('#campus option:selected').val() +'#'+ $('#campus option:selected').html()
    + '&curso=' + idCRM  + "#" + $('#curso option:selected').html()
    + '&forma=' + forma
    + '&nome=' + nome
    + '&email=' + email
    + '&cpf=' + cpf
    + '&celular=' + cel
    + '&empresa=' + empresa
    + '&hutk=' + hutk
                                  + '&url=' + encodeURIComponent(window.location.href)
  + '&forma_contato=' + forma_contato
+'';

$.ajax({
    type: "POST",
async: false,
    url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
    data: dadosInternos,
    success: function(data) {
    console.log(data);
    //alert(data);

    }
});



if(forma === 'CI') {
  forma = 'EN'
}


      } else {
        alert("Favor preencher todos os campos corretamente.");
      }
      // LINK PARA O FORMULÁRIO PEDRO
      // var formpath = "http://www5.uva.br/Captacao/";
      // homologacao
      // var formpath = "http://dsrvwww4/captacao/";
      // var path;
      // var path2 = "";
      // var semestre;
      // var codFaculdade;
      // if (tipo == "grad") {
      //   if (modal == "presencial") {
      //     semestre = "2018/2";
      //     codFaculdade = "18";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "Inscricao/";
      //     } else if (forma == "TE") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "Enem/";
      //     }
      //   } else if (modal == "virtual") {
      //     semestre = "2018/2";
      //     codFaculdade = "0";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "InscricaoEad/";
      //     } else if (forma == "TE") {
      //       path = "TransferenciaEAD/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "TransferenciaEAD/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "EnemEad/";
      //     }
      //   } else if (modal == "Semipresencial") {
      //     semestre = "2018/1";
      //     codFaculdade = "19";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "Inscricao/";
      //     } else if (forma == "TE") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "Enem/";
      //     }
      //   }
      // } else if (tipo == "pos") {
      //   semestre = "2018/0";
      //   if (modal == "presencial") {
      //     path = "posgraduacao/";
      //   } else if (modal == "virtual") {
      //     path = "posgraduacaoead/";
      //     path2 = "&tipoPos=Nacional";
      //   }
      // }
      // Nuevo link para formulario
      var formpath = "https://www.uva.br/formas-de-ingresso/?type=";
      var pathComplemento;
      var link2;
      if (tipo == "grad") {
        if (forma == "UOV") {
          pathComplemento = "admission-online";
        } if (forma == "UOV_O") {
          pathComplemento = "admission-traditional";
        } else if (forma == "TE") {
          pathComplemento = "admission-transfer";
        } else if (forma == "PD") {
          pathComplemento = "admission-graduate";
        } else if (forma == "EN") {
          pathComplemento = "admission-enem";
        }
      } else if (tipo == "pos") {
        pathComplemento = "admission-graduate";
      }




      if (modal == modal) {
        console.info('[Simulador convenio] Etapa: consultando valores do desconto', {
          idCurso: idCurso,
          endpoint: json_consulta
        });
        $.getJSON(json_consulta, {
          idCurso: idCurso
        }, function (j) {
          // A tela de resultado e aberta antes desta consulta; nao deixar vazia se
          // a API nao encontrar um registro para a combinacao selecionada.
          if (!Array.isArray(j) || j.length === 0) {
            console.error('[Simulador convenios] Consulta de desconto sem registro', { idCurso: idCurso, retorno: j });
            $('#desconto').attr('role', 'alert').text('Não foi possível carregar os valores da simulação. Tente novamente mais tarde.');
            return;
          }
          var objConsulta = j;
          var formaIngresso = $("#forma").val();
          formaIngresso = nomeForma(formaIngresso);
          // console.log(formaIngresso);
          var valoresDesconto = "valor" + formaIngresso;
          var resultado = "<div'>" + $('#desconto').children('option:first-child').text() + "</div>";
          if(formaIngresso === 'CI') {
            var valoresDesconto = "valorenem"
          }
          var link;
          $.each(objConsulta, function (i, e) {
            // PEGANDO O ID UNIVERSUS NA BASE
            var idCurso = e['idsistema'];
            var tempo_parcelas = e['total_parcelas'];
            //console.log(tempo_parcelas);
            // definindo frases
            var frase1

            if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
              frase1 = '<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Com a sua aprovação no vestibular, você pode estudar';
            } else if (forma == "TE") {
              frase1 = '<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Você pode fazer sua transferência para a UVA e estudar';
            } else if (forma == "EN") {
              frase1 = '<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Você pode usar sua nota do Enem* e estudar ';
            } else if (forma == "CI") {
              frase1 = '<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Você pode usar sua nota do Enem* e estudar ';
            } else if (forma == "PD") {
              frase1 = '<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Você pode fazer sua segunda graduação em';
            }

            if (tipo == "pos") {
              frase1 = "<h3>Parabéns!</h3><p>Veja a oferta imperdível que temos para você em parceria com a sua empresa. Você pode fazer sua pós-graduação em ";
            }
            // NOMEANDO DADOS DE ACORDO COM AS IDS DO SISTEMA
            var nomeCampus = nomeCampus(modal, tipo, e['campus']);
            var nomeTurno = nomeTurno(modal, tipo, e['turno']);
            var forma1 = nomeForma(forma);
            //var formaMail = nomeFormaEmail(forma);
            //var dadosMail;

            function nomeTurno(modal, tipo, turno) {
              if (tipo == "grad") {
                if (modal == "presencial") {
                  switch (turno) {
                    case 'M':
                      turno = 'manhã';
                      break;
                    case 'N':
                      turno = "noite";
                      break;
                    case 'I':
                      turno = "integral";
                    default:
                  }
                } else if (modal == "virtual") {
                  switch (turno) {
                    case 'V':
                      turno = "virtual";
                      break;
                    default:
                  }
                } else if (modal == "MIX") {
                  switch (turno) {
                    case 'V':
                      turno = "virtual";
                      break;
                    default:
                  }
                }
              } else if (tipo == "pos") {
                if (modal == "presencial" || modal == "virtual") {
                  switch (turno) {
                    case 'I':
                      turno = "integral";
                      break;
                    case 'V':
                      turno = "virtual";
                      break;
                    case 'N':
                      turno = "noite";
                      break;
                    default:
                  }
                }
              }
              return turno;
            }

            function nomeCampus(modal, tipo, campus) {
                if (tipo == 'grad') {
                  if (modal == 'presencial') {
  
                    switch (campus) {
                      case '1':
                        campus = "<i>campus</i> Tijuca";
                        break;
                      case '2':
                        campus = "<i>campus</i> Barra";
                        break;
                      case '4':
                        campus = "<i>campus</i> Cabo Frio";
                        break;
                      case '17':
                        campus = "<i>campus</i> Centro";
                        break;
  
  
                      case '320':
                        campus = "<i>campus</i> Tijuca";
                        break;
                      case '323':
                        campus = "<i>campus</i> Barra";
                        break;
                      case '322':
                        campus = "<i>campus</i> Cabo Frio";
                        break;
                      case '321':
                        campus = "<i>campus</i> Botafogo";
                        break;

                        case '2': campus = 'Campus Barra'; break;
case '298': campus = 'Campus Botafogo'; break;
case '4': campus = 'Campus Cabo Frio'; break;
case '1': campus = 'Campus Tijuca'; break;
case '320': campus = 'Campus Tijuca'; break;
case '321': campus = 'Campus Botafogo'; break;
case '322': campus = 'Campus Cabo Frio'; break;
case '323': campus = 'Campus Barra'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '319': campus = 'Unidade Alcântara'; break;
case '307': campus = 'Unidade Angra dos Reis II'; break;
case '254': campus = 'Unidade Austin'; break;
case '262': campus = 'Unidade Bangu'; break;
case '308': campus = 'Unidade Barra Mansa'; break;
case '237': campus = 'Unidade Bay Market'; break;
case '304': campus = 'Unidade Belford Roxo II'; break;
case '261': campus = 'Unidade Bonsucesso'; break;
case '331': campus = 'Unidade Cachambi - Norte Shopping'; break;
case '239': campus = 'Unidade Campo Grande'; break;
case '305': campus = 'Unidade Campos dos Goytacazes II'; break;
case '325': campus = 'Unidade Center Shopping'; break;
case '286': campus = 'Unidade Centro II'; break;
case '234': campus = 'Unidade Duque de Caxias'; break;
case '258': campus = 'Unidade Freguesia/Jacarepaguá'; break;
case '245': campus = 'Unidade Ilha do Governador'; break;
case '240': campus = 'Unidade Itaboraí'; break;
case '312': campus = 'Unidade Itaboraí II'; break;
case '329': campus = 'Unidade Itaguaí II'; break;
case '306': campus = 'Unidade Macaé II'; break;
case '260': campus = 'Unidade Madureira'; break;
case '313': campus = 'Unidade Magé'; break;
case '243': campus = 'Unidade Maricá'; break;
case '326': campus = 'Unidade Méier'; break;
//case '310': campus = 'Unidade Mesquita'; break;
case '10059': campus = 'Unidade Mesquita'; break;
case '314': campus = 'Unidade Nilópolis'; break;
case '264': campus = 'Unidade Niterói - Região Oceânica'; break;
case '315': campus = 'Unidade Niterói II'; break;
case '253': campus = 'Unidade Nova Friburgo'; break;
case '330': campus = 'Unidade Nova Friburgo II'; break;
case '235': campus = 'Unidade Nova Iguaçu'; break;
case '10083': campus = 'Unidade Nova Iguaçu - Via Light'; break;
case '290': campus = 'Unidade Petrópolis'; break;
case '10082': campus = 'Unidade Queimados'; break;
case '263': campus = 'Unidade Realengo'; break;
case '303': campus = 'Unidade Realengo II'; break;
case '318': campus = 'Unidade Recreio'; break;
case '10080': campus = 'Unidade Rio Bonito'; break;
case '311': campus = 'Unidade Rio das Ostras'; break;
case '302': campus = 'Unidade Santa Cruz'; break;
case '292': campus = 'Unidade São Gonçalo II'; break;
case '252': campus = 'Unidade São João de Meriti'; break;
case '316': campus = 'Unidade São João de Meriti II'; break;
case '10081': campus = 'Unidade São João de Meriti – Vilar dos Teles'; break;
case '287': campus = 'Unidade Taquara'; break;
case '309': campus = 'Unidade Teresópolis'; break;
case '324': campus = 'Unidade Vilar dos Teles'; break;
case '317': campus = 'Unidade Volta Redonda II'; break;
case '6': campus = 'Campus Barra'; break;
case '7': campus = 'Campus Cabo Frio'; break;
case '5': campus = 'Campus Tijuca'; break;
case '85': campus = 'Campus Barra'; break;
case '63': campus = 'Campus Cabo Frio'; break;
case '15': campus = 'Campus Tijuca'; break;
case '10070': campus = 'Campus Botafogo'; break;

case '10079': campus = 'UNIDADE CACHAMBI - NORTE SHOPPING'; break;
case '10081': campus = 'UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES'; break;
case '10080': campus = 'UNIDADE RIO BONITO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10082': campus = 'UNIDADE QUEIMADOS'; break;
case '10083': campus = 'UNIDADE NOVA IGUAÇU - VIA LIGHT'; break;
case '10070': campus = 'CAMPUS BOTAFOGO'; break;
case '10054': campus = 'UNIDADE CAMPOS DOS GOYTACAZES II -RJ'; break;
case '10029': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
case '10013': campus = 'VIRTUAL'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10074': campus = 'UNIDADE JACAREPAGUÁ - CENTER SHOPPING'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10038': campus = 'UNIDADE REALENGO'; break;
case '10030': campus = 'UNIDADE PARACAMBI'; break;
case '10053': campus = 'UNIDADE BELFORD ROXOII'; break;
case '10061': campus = 'UNIDADE ITABORAI II'; break;
case '10042': campus = 'UNIDADE SÃO CONRADO'; break;
case '10018': campus = 'UNIDADE CAMPO GRANDE'; break;
case '10046': campus = 'UNIDADE SÃO GONÇALOII'; break;
case '10021': campus = 'UNIDADE MACAÉ'; break;
case '10039': campus = 'UNIDADE NITERÓI - REGIÃO OCEÂNICA'; break;
case '10022': campus = 'UNIDADE MARICÁ'; break;
case '10026': campus = 'UNIDADE ANGRA DOS REIS'; break;
case '10052': campus = 'UNIDADE REALENGO II'; break;
case '10064': campus = 'UNIDADE NITERÓI - CENTRO'; break;
case '10037': campus = 'UNIDADE BANGU'; break;
case '10065': campus = 'UNIDADE SÃO JOÃO DE MERITI - CENTRO'; break;
case '10071': campus = 'CAMPUS CABO FRIO'; break;
case '10017': campus = 'UNIDADE BAY MARKET'; break;
case '10077': campus = 'UNIDADE ITAGUAI II'; break;
case '10001': campus = 'TIJUCA'; break;
case '10078': campus = 'UNIDADE NOVA FRIBURGO II'; break;
case '10033': campus = 'UNIDADE JACAREPAGUÁ - FREGUESIA'; break;
case '10062': campus = 'UNIDADE MAGÉ'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10059': campus = 'UNIDADE MESQUITA'; break;
case '10005': campus = 'CENTRO'; break;
case '10036': campus = 'UNIDADE BONSUCESSO'; break;
case '10023': campus = 'UNIDADE CAMPOS DOS GOYTACAZES'; break;
case '10035': campus = 'UNIDADE MADUREIRA'; break;
case '10002': campus = 'BARRA DA TIJUCA'; break;
case '10051': campus = 'UNIDADE SANTA CRUZ'; break;
case '10045': campus = 'UNIDADE PETRÓPOLIS'; break;
case '10028': campus = 'UNIDADE NOVA FRIBURGO'; break;
case '10063': campus = 'UNIDADE NILÓPOLIS'; break;
case '10066': campus = 'UNIDADE VOLTA REDONDAII'; break;
case '10024': campus = 'UNIDADE ILHA DO GOVERNADOR'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10019': campus = 'UNIDADE ITABORAÍ'; break;
case '10003': campus = 'CABO FRIO'; break;
case '10040': campus = 'UNIDADE VOLTA REDONDA'; break;
case '10069': campus = 'CAMPUS TIJUCA'; break;
case '10058': campus = 'UNIDADE TERESÓPOLIS'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10067': campus = 'UNIDADE RECREIO'; break;
case '10034': campus = 'UNIDADE BOTAFOGO'; break;
case '10032': campus = 'UNIDADE RESENDE'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10047': campus = 'BOTAFOGO'; break;
case '10015': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10050': campus = 'UNIDADE ONLINE'; break;
case '10056': campus = 'UNIDADE ANGRA DOS REISII'; break;
case '10025': campus = 'UNIDADE BELFORD ROXO'; break;
case '10027': campus = 'UNIDADE SÃO JOÃO DE MERITI'; break;
case '10031': campus = 'UNIDADE ITAGUAÍ'; break;
case '10055': campus = 'UNIDADE MACAÉ II'; break;
case '10044': campus = 'UNIDADE TAQUARA'; break;
case '10014': campus = 'UNIDADE DUQUE DE CAXIAS'; break;
case '10043': campus = 'UNIDADE CENTRO II'; break;
case '10068': campus = 'UNIDADE ALCÂNTARA'; break;
case '10060': campus = 'UNIDADE RIO DAS OSTRAS'; break;
case '10075': campus = 'UNIDADE MÉIER'; break;
case '10073': campus = 'UNIDADE VILAR DOS TELES'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10057': campus = 'UNIDADE BARRA MANSA'; break;
case '10072': campus = 'CAMPUS BARRA MARAPENDI'; break;
case '10006': campus = 'DOWNTOWN'; break;
case '10016': campus = 'UNIDADE SÃO GONÇALO (ZÉ GAROTO)'; break;
case '10041': campus = 'UNIDADE CENTRO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10095': campus = 'UNIDADE SÃO CONRADO'; break;
case '10096': campus = 'UNIDADE CASIMIRO DE ABREU'; break;
                            case '10097': campus = 'UNIDADE MARIA DA GRAÇA - RJ'; break;
                            case '10098': campus = 'UNIDADE BARRA DO PIRAI - RJ'; break;
case '10099': campus = 'UNIDADE TERESÓPOLIS - RJ'; break;
                            case '10100': campus = 'UNIDADE VILA ISABEL - RJ'; break;
case '10101': campus = 'UNIDADE CAMPO GRANDE - CACHAMORRA - RJ'; break;
                            case '10102': campus = 'UNIDADE ROCHA MIRANDA - RJ'; break;
                            case '10105': campus = 'UNIDADE DUQUE DE CAXIAS - XEREM - RJ'; break;
                            case '10106': campus = 'UNIDADE DUQUE DE CAXIAS - SANTA CRUZ DA SERRA - RJ'; break;
                            case '10107': campus = 'UNIDADE JUIZ DE FORA - MG'; break;
                            case '10108': campus = 'UNIDADE SAQUAREMA - RJ'; break;
                            case '10109': campus = 'UNIDADE SÃO PEDRO DA ALDEIA - RJ'; break;
                            case '30004': campus = 'UNIDADE VESPASIANO - MG'; break;
                            case '30003': campus = 'UNIDADE TEÓFILO OTONI - RJ'; break;
case '30005': campus = 'UNIDADE CONSELHEIRO LAFAIETE - MG'; break;
case '30006': campus = 'UNIDADE RIBEIRÃO DAS NEVES - MG'; break;
case '10111': campus = 'UNIDADE BELO HORIZONTE - CASTELO - MG'; break;
case '10112': campus = 'UNIDADE CABO FRIO - TAMOIOS - RJ'; break;
case '10113': campus = 'UNIDADE JAPERI - RJ'; break;
case '10114': campus = 'UNIDADE NITERÓI - FONSECA - RJ'; break;
                        case '30009': campus = 'UNIDADE BENFICA - JUÍZ DE FORA - MG'; break;
  
                      default:
                    }
                  } else if (modal == 'virtual') {
                    switch (campus) {
                      case '78':
                        campus = "Campus Tijuca";
                        break;
                      case '79':
                        campus = "Campus Cabo Frio";
                        break;
                      case '152':
                        campus = "Campus Barra";
                        break;
                      case '150':
                        campus = "UNIDADE Centro";
                        break;
                      case '234':
                        campus = "UNIDADE Duque de Caxias";
                        break;
                      case '235': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
                      case '236':
                        campus = "UNIDADE Alcântara/São Gonçalo";
                        break;
                      case '237':
                        campus = "UNIDADE Niterói";
                        break;
                      case '239':
                        campus = "UNIDADE Campo Grande";
                        break;
                      case '240':
                        campus = "UNIDADE Itaboraí";
                        break;
                      case '241':
                        campus = "UNIDADE Santo Antônio de Pádua";
                        break;
                      case '242':
                        campus = "UNIDADE Macaé";
                        break;
                      case '243':
                        campus = "UNIDADE Maricá";
                        break;
                      case '245':
                        campus = "UNIDADE Ilha do Governador";
                        break;
                      case '250':
                        campus = "UNIDADE Belford Roxo";
                        break;
                      case '251':
                        campus = "UNIDADE Angra dos Reis";
                        break;
                      case '252':
                        campus = "UNIDADE São João de Meriti";
                        break;
                      case '253':
                        campus = "UNIDADE Nova Friburgo";
                        break;
                      case '254': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
                      case '14':
                        campus = "UVA-Universidade Veiga de Almeida";
                        break;
                      case '78':
                        campus = "CAMPUS UVA TIJUCA";
                        break;
                      case '79':
                        campus = "CAMPUS UVA CABO FRIO";
                        break;
                      case '80':
                        campus = "CAMPUS UVA SÃO PAULO - SP";
                        break;
                      case '150':
                        campus = "CAMPUS UVA CENTRO";
                        break;
                      case '151':
                        campus = "CAMPUS UVA BARRA DOWTOWN";
                        break;
                      case '152':
                        campus = "CAMPUS BARRA";
                        break;
                      case '234':
                        campus = "UNIDADE DUQUE DE CAXIAS";
                        break;
                      case '235': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
                      case '236':
                        campus = "UNIDADE SÃO GONÇALO (ZÉ GAROTO)";
                        break;
                      case '237':
                        campus = "UNIDADE BAY MARKET-RJ";
                        break;
                      case '239':
                        campus = "UNIDADE CAMPO GRANDE";
                        break;
                      case '240':
                        campus = "UNIDADE ITABORAÍ";
                        break;
                      case '241':
                        campus = "UNIDADE SANTO ANTÔNIO DE PÁDUA";
                        break;
                      case '242':
                        campus = "UNIDADE MACAÉ";
                        break;
                      case '243':
                        campus = "UNIDADE MARICÁ";
                        break;
                      case '244':
                        campus = "UNIDADE CAMPOS DOS GOYTACAZES";
                        break;
                      case '245':
                        campus = "UNIDADE ILHA DO GOVERNADOR";
                        break;
                      case '250':
                        campus = "UNIDADE BELFORD ROXO";
                        break;
                      case '251':
                        campus = "UNIDADE ANGRA DOS REIS";
                        break;
                      case '252':
                        campus = "UNIDADE SÃO JOÃO DE MERITI";
                        break;
                      case '253':
                        campus = "UNIDADE NOVA FRIBURGO";
                        break;
                      case '254': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
                      case '255':
                        campus = "UNIDADE PARACAMBI";
                        break;
                      case '256':
                        campus = "UNIDADE ITAGUAÍ";
                        break;
                      case '257':
                        campus = "UNIDADE RESENDE";
                        break;
                      case '258':
                        campus = "UNIDADE FREGUESIA/JACAREPAGUÁ";
                        break;
                      case '259':
                        campus = "UNIDADE BOTAFOGO";
                        break;
                      case '260':
                        campus = "UNIDADE MADUREIRA";
                        break;
                      case '261':
                        campus = "UNIDADE BONSUCESSO";
                        break;
                      case '262':
                        campus = "UNIDADE BANGU";
                        break;
                      case '263':
                        campus = "UNIDADE REALENGO";
                        break;
                      case '264':
                        campus = "UNIDADE NITERÓI - REGIÃO OCEÂNICA";
                        break;
                      case '265':
                        campus = "UNIDADE VOLTA REDONDA";
                        break;
                      case '278':
                        campus = "UNIDADE CENTRO";
                        break;
                      case '281':
                        campus = "UNIDADE SÃO CONRADO";
                        break;
                      case '286':
                        campus = "UNIDADE CENTRO II";
                        break;
                      case '287':
                        campus = "UNIDADE TAQUARA";
                        break;
                      case '290':
                        campus = "UNIDADE PETRÓPOLIS";
                        break;
                      case '292':
                        campus = "UNIDADE SÃO GONÇALO II";
                        break;
  
                      case '302':
                        campus = "UNIDADE SANTA CRUZ";
                        break;
  
                      case '303':
                        campus = "UNIDADE REALENGO II";
                        break;
  
                      case '304':
                        campus = "UNIDADE BELFORD ROXO II";
                        break;
  
                      case '305':
                        campus = "UNIDADE CAMPOS DOS GOYTACAZES II";
                        break;
  
                      case '306':
                        campus = "UNIDADE MACAÉ II";
                        break;
  
                      case '307':
                        campus = "UNIDADE ANGRA DOS REIS II";
                        break;
  
                      case '308':
                        campus = "UNIDADE BARRA MANSA";
                        break;
  
                      case '309':
                        campus = "UNIDADE TERESÓPOLIS";
                        break;
  
                      case '310':
                        campus = "UNIDADE MESQUITA";
                        break;
  
                      case '311':
                        campus = "UNIDADE RIO DAS OSTRAS";
                        break;
  
                      case '85':
                        campus = "UNIDADE BARRA";
                        break;
  
                      case '312': campus = 'UNIDADE ITABORAÍ II'; break;
                      case '313': campus = 'UNIDADE MAGÉ'; break;
                      case '314': campus = 'UNIDADE NILÓPOLIS'; break;
                      case '315': campus = 'UNIDADE NITERÓI II'; break;
                      case '316': campus = 'UNIDADE SÃO JOÃO DE MERITI II'; break;
                      case '317': campus = 'UNIDADE VOLTA REDONDA II'; break;
  
                      case '318': campus = 'UNIDADE RECREIO'; break;
                      case '319': campus = 'UNIDADE ALCÂNTARA'; break;
  
                      case '324': campus = 'UNIDADE VILAR DOS TELES'; break;
  
                      case '325': campus = 'UNIDADE CENTER SHOPPING'; break;
  
                      case '326': campus = 'UNIDADE MÉIER'; break;
                      case '329': campus = 'UNIDADE ITAGUAÍ II'; break;
                      case '330': campus = 'UNIDADE NOVA FRIBURGO II'; break;
                            case '331': campus = 'Unidade CACHAMBI - NORTE SHOPPING'; break;
                            
                            case "10083":campus = "UNIDADE NOVA IGUAÇÚ - VIA LIGHT";break;
  case "10082":campus = "UNIDADE QUEIMADOS";break;
  case "10081":campus = "UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES";break;
  
  case "10083":campus = "UNIDADE NOVA IGUAÇÚ - VIA LIGHT";break;
  
  case '10080': campus = 'UNIDADE RIO BONITO'; break;
                            case '10059': campus = 'UNIDADE MESQUITA'; break;
                            case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
  
                      case '320':
                        campus = "<i>campus</i> Tijuca";
                        break;
                      case '323':
                        campus = "<i>campus</i> Barra";
                        break;
                      case '322':
                        campus = "<i>campus</i> Cabo Frio";
                        break;
                      case '321':
                        campus = "<i>campus</i> Botafogo";
                        break;
  
                        case '2': campus = 'Campus Barra'; break;
                        case '298': campus = 'Campus Botafogo'; break;
                        case '4': campus = 'Campus Cabo Frio'; break;
                        case '1': campus = 'Campus Tijuca'; break;
                        case '320': campus = 'Campus Tijuca'; break;
                        case '321': campus = 'Campus Botafogo'; break;
                        case '322': campus = 'Campus Cabo Frio'; break;
                        case '323': campus = 'Campus Barra'; break;
                        case '152': campus = 'Campus Barra'; break;
                        case '299': campus = 'Campus Botafogo'; break;
                        case '79': campus = 'Campus Cabo Frio'; break;
                        case '78': campus = 'Campus Tijuca'; break;
                        case '152': campus = 'Campus Barra'; break;
                        case '299': campus = 'Campus Botafogo'; break;
                        case '79': campus = 'Campus Cabo Frio'; break;
                        case '78': campus = 'Campus Tijuca'; break;
                        case '319': campus = 'Unidade Alcântara'; break;
                        case '307': campus = 'Unidade Angra dos Reis II'; break;
                        case '254': campus = 'Unidade Austin'; break;
                        case '262': campus = 'Unidade Bangu'; break;
                        case '308': campus = 'Unidade Barra Mansa'; break;
                        case '237': campus = 'Unidade Bay Market'; break;
                        case '304': campus = 'Unidade Belford Roxo II'; break;
                        case '261': campus = 'Unidade Bonsucesso'; break;
                        case '331': campus = 'Unidade Cachambi - Norte Shopping'; break;
                        case '239': campus = 'Unidade Campo Grande'; break;
                        case '305': campus = 'Unidade Campos dos Goytacazes II'; break;
                        case '325': campus = 'Unidade Center Shopping'; break;
                        case '286': campus = 'Unidade Centro II'; break;
                        case '234': campus = 'Unidade Duque de Caxias'; break;
                        case '258': campus = 'Unidade Freguesia/Jacarepaguá'; break;
                        case '245': campus = 'Unidade Ilha do Governador'; break;
                        case '240': campus = 'Unidade Itaboraí'; break;
                        case '312': campus = 'Unidade Itaboraí II'; break;
                        case '329': campus = 'Unidade Itaguaí II'; break;
                        case '306': campus = 'Unidade Macaé II'; break;
                        case '260': campus = 'Unidade Madureira'; break;
                        case '313': campus = 'Unidade Magé'; break;
                        case '243': campus = 'Unidade Maricá'; break;
                        case '326': campus = 'Unidade Méier'; break;
                        //case '310': campus = 'Unidade Mesquita'; break;
                        case '10059': campus = 'Unidade Mesquita'; break;
                        case '314': campus = 'Unidade Nilópolis'; break;
                        case '264': campus = 'Unidade Niterói - Região Oceânica'; break;
                        case '315': campus = 'Unidade Niterói II'; break;
                        case '253': campus = 'Unidade Nova Friburgo'; break;
                        case '330': campus = 'Unidade Nova Friburgo II'; break;
                        case '235': campus = 'Unidade Nova Iguaçu'; break;
                        case '10083': campus = 'Unidade Nova Iguaçu - Via Light'; break;
                        case '290': campus = 'Unidade Petrópolis'; break;
                        case '10082': campus = 'Unidade Queimados'; break;
                        case '263': campus = 'Unidade Realengo'; break;
                        case '303': campus = 'Unidade Realengo II'; break;
                        case '318': campus = 'Unidade Recreio'; break;
                        case '10080': campus = 'Unidade Rio Bonito'; break;
                        case '311': campus = 'Unidade Rio das Ostras'; break;
                        case '302': campus = 'Unidade Santa Cruz'; break;
                        case '292': campus = 'Unidade São Gonçalo II'; break;
                        case '252': campus = 'Unidade São João de Meriti'; break;
                        case '316': campus = 'Unidade São João de Meriti II'; break;
                        case '10081': campus = 'Unidade São João de Meriti – Vilar dos Teles'; break;
                        case '287': campus = 'Unidade Taquara'; break;
                        case '309': campus = 'Unidade Teresópolis'; break;
                        case '324': campus = 'Unidade Vilar dos Teles'; break;
                        case '317': campus = 'Unidade Volta Redonda II'; break;
                            case '10086': campus = 'Unidade Volta Redonda - Aterrado'; break;
                        case '6': campus = 'Campus Barra'; break;
                        case '7': campus = 'Campus Cabo Frio'; break;
                        case '5': campus = 'Campus Tijuca'; break;
                        case '85': campus = 'Campus Barra'; break;
                        case '63': campus = 'Campus Cabo Frio'; break;
                        case '15': campus = 'Campus Tijuca'; break;
                        case '10070': campus = 'Campus Botafogo'; break;
                        
                        case '10079': campus = 'UNIDADE CACHAMBI - NORTE SHOPPING'; break;
                        case '10081': campus = 'UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES'; break;
                        case '10080': campus = 'UNIDADE RIO BONITO'; break;
                        case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
                        case '10082': campus = 'UNIDADE QUEIMADOS'; break;
                        case '10083': campus = 'UNIDADE NOVA IGUAÇU - VIA LIGHT'; break;
                        case '10070': campus = 'CAMPUS BOTAFOGO'; break;
                        case '10054': campus = 'UNIDADE CAMPOS DOS GOYTACAZES II -RJ'; break;
                        case '10029': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
                        case '10013': campus = 'VIRTUAL'; break;
                        case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
                        case '10074': campus = 'UNIDADE JACAREPAGUÁ - CENTER SHOPPING'; break;
                        case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
                        case '10038': campus = 'UNIDADE REALENGO'; break;
                        case '10030': campus = 'UNIDADE PARACAMBI'; break;
                        case '10053': campus = 'UNIDADE BELFORD ROXOII'; break;
                        case '10061': campus = 'UNIDADE ITABORAI II'; break;
                        case '10042': campus = 'UNIDADE SÃO CONRADO'; break;
                        case '10018': campus = 'UNIDADE CAMPO GRANDE'; break;
                        case '10046': campus = 'UNIDADE SÃO GONÇALOII'; break;
                        case '10021': campus = 'UNIDADE MACAÉ'; break;
                        case '10039': campus = 'UNIDADE NITERÓI - REGIÃO OCEÂNICA'; break;
                        case '10022': campus = 'UNIDADE MARICÁ'; break;
                        case '10026': campus = 'UNIDADE ANGRA DOS REIS'; break;
                        case '10052': campus = 'UNIDADE REALENGO II'; break;
                        case '10064': campus = 'UNIDADE NITERÓI - CENTRO'; break;
                        case '10037': campus = 'UNIDADE BANGU'; break;
                        case '10065': campus = 'UNIDADE SÃO JOÃO DE MERITI - CENTRO'; break;
                        case '10071': campus = 'CAMPUS CABO FRIO'; break;
                        case '10017': campus = 'UNIDADE BAY MARKET'; break;
                        case '10077': campus = 'UNIDADE ITAGUAI II'; break;
                        case '10001': campus = 'TIJUCA'; break;
                        case '10078': campus = 'UNIDADE NOVA FRIBURGO II'; break;
                        case '10033': campus = 'UNIDADE JACAREPAGUÁ - FREGUESIA'; break;
                        case '10062': campus = 'UNIDADE MAGÉ'; break;
                        case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
                        case '10059': campus = 'UNIDADE MESQUITA'; break;
                        case '10005': campus = 'CENTRO'; break;
                        case '10036': campus = 'UNIDADE BONSUCESSO'; break;
                        case '10023': campus = 'UNIDADE CAMPOS DOS GOYTACAZES'; break;
                        case '10035': campus = 'UNIDADE MADUREIRA'; break;
                        case '10002': campus = 'BARRA DA TIJUCA'; break;
                        case '10051': campus = 'UNIDADE SANTA CRUZ'; break;
                        case '10045': campus = 'UNIDADE PETRÓPOLIS'; break;
                        case '10028': campus = 'UNIDADE NOVA FRIBURGO'; break;
                        case '10063': campus = 'UNIDADE NILÓPOLIS'; break;
                        case '10066': campus = 'UNIDADE VOLTA REDONDAII'; break;
                        case '10024': campus = 'UNIDADE ILHA DO GOVERNADOR'; break;
                        case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
                        case '10019': campus = 'UNIDADE ITABORAÍ'; break;
                        case '10003': campus = 'CABO FRIO'; break;
                        case '10040': campus = 'UNIDADE VOLTA REDONDA'; break;
                        case '10069': campus = 'CAMPUS TIJUCA'; break;
                        case '10058': campus = 'UNIDADE TERESÓPOLIS'; break;
                        case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
                        case '10067': campus = 'UNIDADE RECREIO'; break;
                        case '10034': campus = 'UNIDADE BOTAFOGO'; break;
                        case '10032': campus = 'UNIDADE RESENDE'; break;
                        case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
                        case '10047': campus = 'BOTAFOGO'; break;
                        case '10015': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
                        case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
                        case '10050': campus = 'UNIDADE ONLINE'; break;
                        case '10056': campus = 'UNIDADE ANGRA DOS REISII'; break;
                        case '10025': campus = 'UNIDADE BELFORD ROXO'; break;
                        case '10027': campus = 'UNIDADE SÃO JOÃO DE MERITI'; break;
                        case '10031': campus = 'UNIDADE ITAGUAÍ'; break;
                        case '10055': campus = 'UNIDADE MACAÉ II'; break;
                        case '10044': campus = 'UNIDADE TAQUARA'; break;
                        case '10014': campus = 'UNIDADE DUQUE DE CAXIAS'; break;
                        case '10043': campus = 'UNIDADE CENTRO II'; break;
                        case '10068': campus = 'UNIDADE ALCÂNTARA'; break;
                        case '10060': campus = 'UNIDADE RIO DAS OSTRAS'; break;
                        case '10075': campus = 'UNIDADE MÉIER'; break;
                        case '10073': campus = 'UNIDADE VILAR DOS TELES'; break;
                        case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
                        case '10057': campus = 'UNIDADE BARRA MANSA'; break;
                        case '10072': campus = 'CAMPUS BARRA MARAPENDI'; break;
                        case '10006': campus = 'DOWNTOWN'; break;
                        case '10016': campus = 'UNIDADE SÃO GONÇALO (ZÉ GAROTO)'; break;
                        case '10041': campus = 'UNIDADE CENTRO'; break;
                        case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
                            case '10091': campus = 'UNIDADE COPACABANA - RJ'; break;
                        case '10092': campus = 'UNIDADE PACIÊNCIA - RJ'; break;
                        case '10093': campus = 'UNIDADE VILA VALQUEIRE – RJ'; break;
                            case '10095': campus = 'UNIDADE SÃO CONRADO'; break;
case '10096': campus = 'UNIDADE CASIMIRO DE ABREU'; break;
                            case '10097': campus = 'UNIDADE MARIA DA GRAÇA - RJ'; break;
                            case '10098': campus = 'UNIDADE BARRA DO PIRAI - RJ'; break;
case '10099': campus = 'UNIDADE TERESÓPOLIS - RJ'; break;
                            case '10100': campus = 'UNIDADE VILA ISABEL - RJ'; break;
case '10101': campus = 'UNIDADE CAMPO GRANDE - CACHAMORRA - RJ'; break;
                            case '10102': campus = 'UNIDADE ROCHA MIRANDA - RJ'; break;
                        case '10103': campus = 'UNIDADE NOVA IGUAÇU - KM 32'; break;
                        case '10104': campus = 'UNIDADE NOVA IGUAÇU - MIGUEL COUTO'; break;
                                                          case '10105': campus = 'UNIDADE DUQUE DE CAXIAS - XEREM - RJ'; break;
                            case '10106': campus = 'UNIDADE DUQUE DE CAXIAS - SANTA CRUZ DA SERRA - RJ'; break;
                            case '10107': campus = 'UNIDADE JUIZ DE FORA - MG'; break;
                            case '10108': campus = 'UNIDADE SAQUAREMA - RJ'; break;
                                                          case '10109': campus = 'UNIDADE SÃO PEDRO DA ALDEIA - RJ'; break;
                            case '30004': campus = 'UNIDADE VESPASIANO - MG'; break;
                            case '30003': campus = 'UNIDADE TEÓFILO OTONI - RJ'; break;
                            case '30005': campus = 'UNIDADE CONSELHEIRO LAFAIETE - MG'; break;
case '30006': campus = 'UNIDADE RIBEIRÃO DAS NEVES - MG'; break;
case '10111': campus = 'UNIDADE BELO HORIZONTE - CASTELO - MG'; break;
case '10112': campus = 'UNIDADE CABO FRIO - TAMOIOS - RJ'; break;
case '10113': campus = 'UNIDADE JAPERI - RJ'; break;
case '10114': campus = 'UNIDADE NITERÓI - FONSECA - RJ'; break;
                            case '30009': campus = 'UNIDADE BENFICA - JUÍZ DE FORA - MG'; break;
                    }
                  } else if (modal == "MIX") {
                    switch (campus) {
                      case '152':
                        campus = "<i>CAMPUS</i> Barra";
                        break;
                      case '78':
                        campus = "<i>CAMPUS</i> Tijuca";
                        break;
                      // case '17':
                      // campus = "<i>campus</i> Centro";
                      // break;
                      case '2': campus = 'Campus Barra'; break;
case '298': campus = 'Campus Botafogo'; break;
case '4': campus = 'Campus Cabo Frio'; break;
case '1': campus = 'Campus Tijuca'; break;
case '320': campus = 'Campus Tijuca'; break;
case '321': campus = 'Campus Botafogo'; break;
case '322': campus = 'Campus Cabo Frio'; break;
case '323': campus = 'Campus Barra'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '319': campus = 'Unidade Alcântara'; break;
case '307': campus = 'Unidade Angra dos Reis II'; break;
case '254': campus = 'Unidade Austin'; break;
case '262': campus = 'Unidade Bangu'; break;
case '308': campus = 'Unidade Barra Mansa'; break;
case '237': campus = 'Unidade Bay Market'; break;
case '304': campus = 'Unidade Belford Roxo II'; break;
case '261': campus = 'Unidade Bonsucesso'; break;
case '331': campus = 'Unidade Cachambi - Norte Shopping'; break;
case '239': campus = 'Unidade Campo Grande'; break;
case '305': campus = 'Unidade Campos dos Goytacazes II'; break;
case '325': campus = 'Unidade Center Shopping'; break;
case '286': campus = 'Unidade Centro II'; break;
                            case '10091': campus = 'UNIDADE COPACABANA - RJ'; break;
                        case '10092': campus = 'UNIDADE PACIÊNCIA - RJ'; break;
case '234': campus = 'Unidade Duque de Caxias'; break;
case '258': campus = 'Unidade Freguesia/Jacarepaguá'; break;
case '245': campus = 'Unidade Ilha do Governador'; break;
case '240': campus = 'Unidade Itaboraí'; break;
case '312': campus = 'Unidade Itaboraí II'; break;
case '329': campus = 'Unidade Itaguaí II'; break;
case '306': campus = 'Unidade Macaé II'; break;
case '260': campus = 'Unidade Madureira'; break;
case '313': campus = 'Unidade Magé'; break;
case '243': campus = 'Unidade Maricá'; break;
case '326': campus = 'Unidade Méier'; break;
//case '310': campus = 'Unidade Mesquita'; break;
case '10059': campus = 'Unidade Mesquita'; break;
case '314': campus = 'Unidade Nilópolis'; break;
case '264': campus = 'Unidade Niterói - Região Oceânica'; break;
case '315': campus = 'Unidade Niterói II'; break;
case '253': campus = 'Unidade Nova Friburgo'; break;
case '330': campus = 'Unidade Nova Friburgo II'; break;
case '235': campus = 'Unidade Nova Iguaçu'; break;
case '10083': campus = 'Unidade Nova Iguaçu - Via Light'; break;
case '290': campus = 'Unidade Petrópolis'; break;
case '10082': campus = 'Unidade Queimados'; break;
case '263': campus = 'Unidade Realengo'; break;
case '303': campus = 'Unidade Realengo II'; break;
case '318': campus = 'Unidade Recreio'; break;
case '10080': campus = 'Unidade Rio Bonito'; break;
case '311': campus = 'Unidade Rio das Ostras'; break;
case '302': campus = 'Unidade Santa Cruz'; break;
case '292': campus = 'Unidade São Gonçalo II'; break;
case '252': campus = 'Unidade São João de Meriti'; break;
case '316': campus = 'Unidade São João de Meriti II'; break;
case '10081': campus = 'Unidade São João de Meriti – Vilar dos Teles'; break;
case '287': campus = 'Unidade Taquara'; break;
case '309': campus = 'Unidade Teresópolis'; break;
case '324': campus = 'Unidade Vilar dos Teles'; break;
case '317': campus = 'Unidade Volta Redonda II'; break;
                            case '10086': campus = 'Unidade Volta Redonda - Aterrado'; break;
case '6': campus = 'Campus Barra'; break;
case '7': campus = 'Campus Cabo Frio'; break;
case '5': campus = 'Campus Tijuca'; break;
case '85': campus = 'Campus Barra'; break;
case '63': campus = 'Campus Cabo Frio'; break;
case '15': campus = 'Campus Tijuca'; break;
case '10070': campus = 'Campus Botafogo'; break;

case '10079': campus = 'UNIDADE CACHAMBI - NORTE SHOPPING'; break;
case '10081': campus = 'UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES'; break;
case '10080': campus = 'UNIDADE RIO BONITO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10082': campus = 'UNIDADE QUEIMADOS'; break;
case '10083': campus = 'UNIDADE NOVA IGUAÇU - VIA LIGHT'; break;
case '10070': campus = 'CAMPUS BOTAFOGO'; break;
case '10054': campus = 'UNIDADE CAMPOS DOS GOYTACAZES II -RJ'; break;
case '10029': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
case '10013': campus = 'VIRTUAL'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10074': campus = 'UNIDADE JACAREPAGUÁ - CENTER SHOPPING'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10038': campus = 'UNIDADE REALENGO'; break;
case '10030': campus = 'UNIDADE PARACAMBI'; break;
case '10053': campus = 'UNIDADE BELFORD ROXOII'; break;
case '10061': campus = 'UNIDADE ITABORAI II'; break;
case '10042': campus = 'UNIDADE SÃO CONRADO'; break;
case '10018': campus = 'UNIDADE CAMPO GRANDE'; break;
case '10046': campus = 'UNIDADE SÃO GONÇALOII'; break;
case '10021': campus = 'UNIDADE MACAÉ'; break;
case '10039': campus = 'UNIDADE NITERÓI - REGIÃO OCEÂNICA'; break;
case '10022': campus = 'UNIDADE MARICÁ'; break;
case '10026': campus = 'UNIDADE ANGRA DOS REIS'; break;
case '10052': campus = 'UNIDADE REALENGO II'; break;
case '10064': campus = 'UNIDADE NITERÓI - CENTRO'; break;
case '10037': campus = 'UNIDADE BANGU'; break;
case '10065': campus = 'UNIDADE SÃO JOÃO DE MERITI - CENTRO'; break;
case '10071': campus = 'CAMPUS CABO FRIO'; break;
case '10017': campus = 'UNIDADE BAY MARKET'; break;
case '10077': campus = 'UNIDADE ITAGUAI II'; break;
case '10001': campus = 'TIJUCA'; break;
case '10078': campus = 'UNIDADE NOVA FRIBURGO II'; break;
case '10033': campus = 'UNIDADE JACAREPAGUÁ - FREGUESIA'; break;
case '10062': campus = 'UNIDADE MAGÉ'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10059': campus = 'UNIDADE MESQUITA'; break;
case '10005': campus = 'CENTRO'; break;
case '10036': campus = 'UNIDADE BONSUCESSO'; break;
case '10023': campus = 'UNIDADE CAMPOS DOS GOYTACAZES'; break;
case '10035': campus = 'UNIDADE MADUREIRA'; break;
case '10002': campus = 'BARRA DA TIJUCA'; break;
case '10051': campus = 'UNIDADE SANTA CRUZ'; break;
case '10045': campus = 'UNIDADE PETRÓPOLIS'; break;
case '10028': campus = 'UNIDADE NOVA FRIBURGO'; break;
case '10063': campus = 'UNIDADE NILÓPOLIS'; break;
case '10066': campus = 'UNIDADE VOLTA REDONDAII'; break;
case '10024': campus = 'UNIDADE ILHA DO GOVERNADOR'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10019': campus = 'UNIDADE ITABORAÍ'; break;
case '10003': campus = 'CABO FRIO'; break;
case '10040': campus = 'UNIDADE VOLTA REDONDA'; break;
case '10069': campus = 'CAMPUS TIJUCA'; break;
case '10058': campus = 'UNIDADE TERESÓPOLIS'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10067': campus = 'UNIDADE RECREIO'; break;
case '10034': campus = 'UNIDADE BOTAFOGO'; break;
case '10032': campus = 'UNIDADE RESENDE'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10047': campus = 'BOTAFOGO'; break;
case '10015': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10050': campus = 'UNIDADE ONLINE'; break;
case '10056': campus = 'UNIDADE ANGRA DOS REISII'; break;
case '10025': campus = 'UNIDADE BELFORD ROXO'; break;
case '10027': campus = 'UNIDADE SÃO JOÃO DE MERITI'; break;
case '10031': campus = 'UNIDADE ITAGUAÍ'; break;
case '10055': campus = 'UNIDADE MACAÉ II'; break;
case '10044': campus = 'UNIDADE TAQUARA'; break;
case '10014': campus = 'UNIDADE DUQUE DE CAXIAS'; break;
case '10043': campus = 'UNIDADE CENTRO II'; break;
case '10068': campus = 'UNIDADE ALCÂNTARA'; break;
case '10060': campus = 'UNIDADE RIO DAS OSTRAS'; break;
case '10075': campus = 'UNIDADE MÉIER'; break;
case '10073': campus = 'UNIDADE VILAR DOS TELES'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10057': campus = 'UNIDADE BARRA MANSA'; break;
case '10072': campus = 'CAMPUS BARRA MARAPENDI'; break;
case '10006': campus = 'DOWNTOWN'; break;
case '10016': campus = 'UNIDADE SÃO GONÇALO (ZÉ GAROTO)'; break;
case '10041': campus = 'UNIDADE CENTRO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10091': campus = 'UNIDADE COPACABANA - RJ'; break;
case '10092': campus = 'UNIDADE PACIÊNCIA - RJ'; break;
case '10093': campus = 'UNIDADE VILA VALQUEIRE – RJ'; break;
                            case '10095': campus = 'UNIDADE SÃO CONRADO'; break;
case '10096': campus = 'UNIDADE CASIMIRO DE ABREU'; break;
                            case '10097': campus = 'UNIDADE MARIA DA GRAÇA - RJ'; break;
                            case '10098': campus = 'UNIDADE BARRA DO PIRAI - RJ'; break;
case '10099': campus = 'UNIDADE TERESÓPOLIS - RJ'; break;
                            case '10100': campus = 'UNIDADE VILA ISABEL - RJ'; break;
case '10101': campus = 'UNIDADE CAMPO GRANDE - CACHAMORRA - RJ'; break;
                            case '10102': campus = 'UNIDADE ROCHA MIRANDA - RJ'; break;
                                                      case '10103': campus = 'UNIDADE NOVA IGUAÇU - KM 32'; break;
                                                      case '10104': campus = 'UNIDADE NOVA IGUAÇU - MIGUEL COUTO'; break;
                                                          case '10105': campus = 'UNIDADE DUQUE DE CAXIAS - XEREM - RJ'; break;
                            case '10106': campus = 'UNIDADE DUQUE DE CAXIAS - SANTA CRUZ DA SERRA - RJ'; break;
                            case '10107': campus = 'UNIDADE JUIZ DE FORA - MG'; break;
                            case '10108': campus = 'UNIDADE SAQUAREMA - RJ'; break;
                                                          case '10109': campus = 'UNIDADE SÃO PEDRO DA ALDEIA - RJ'; break;
                            case '30004': campus = 'UNIDADE VESPASIANO - MG'; break;
                            case '30003': campus = 'UNIDADE TEÓFILO OTONI - RJ'; break;
                            case '30005': campus = 'UNIDADE CONSELHEIRO LAFAIETE - MG'; break;
case '30006': campus = 'UNIDADE RIBEIRÃO DAS NEVES - MG'; break;
case '10111': campus = 'UNIDADE BELO HORIZONTE - CASTELO - MG'; break;
case '10112': campus = 'UNIDADE CABO FRIO - TAMOIOS - RJ'; break;
case '10113': campus = 'UNIDADE JAPERI - RJ'; break;
case '10114': campus = 'UNIDADE NITERÓI - FONSECA - RJ'; break;
                      default:
                    }
                  }
                } else if (tipo == "pos") {
                  if (modal == "presencial") {
                    switch (campus) {
                      case '6':
                        campus = "<i>campus</i> Barra";
                        break;
                      case '5':
                        campus = "<i>campus</i> Tijuca";
                        break;
                      case '18':
                        campus = "<i>campus</i> Centro";
                        break;
                      case '7':
                        campus = "<i>campus</i> Cabo Frio";
                        break;
                        case '2': campus = 'Campus Barra'; break;
case '298': campus = 'Campus Botafogo'; break;
case '4': campus = 'Campus Cabo Frio'; break;
case '1': campus = 'Campus Tijuca'; break;
case '320': campus = 'Campus Tijuca'; break;
case '321': campus = 'Campus Botafogo'; break;
case '322': campus = 'Campus Cabo Frio'; break;
case '323': campus = 'Campus Barra'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '319': campus = 'Unidade Alcântara'; break;
case '307': campus = 'Unidade Angra dos Reis II'; break;
case '254': campus = 'Unidade Austin'; break;
case '262': campus = 'Unidade Bangu'; break;
case '308': campus = 'Unidade Barra Mansa'; break;
case '237': campus = 'Unidade Bay Market'; break;
case '304': campus = 'Unidade Belford Roxo II'; break;
case '261': campus = 'Unidade Bonsucesso'; break;
case '331': campus = 'Unidade Cachambi - Norte Shopping'; break;
case '239': campus = 'Unidade Campo Grande'; break;
case '305': campus = 'Unidade Campos dos Goytacazes II'; break;
case '325': campus = 'Unidade Center Shopping'; break;
case '286': campus = 'Unidade Centro II'; break;
case '234': campus = 'Unidade Duque de Caxias'; break;
case '258': campus = 'Unidade Freguesia/Jacarepaguá'; break;
case '245': campus = 'Unidade Ilha do Governador'; break;
case '240': campus = 'Unidade Itaboraí'; break;
case '312': campus = 'Unidade Itaboraí II'; break;
case '329': campus = 'Unidade Itaguaí II'; break;
case '306': campus = 'Unidade Macaé II'; break;
case '260': campus = 'Unidade Madureira'; break;
case '313': campus = 'Unidade Magé'; break;
case '243': campus = 'Unidade Maricá'; break;
case '326': campus = 'Unidade Méier'; break;
//case '310': campus = 'Unidade Mesquita'; break;
case '10059': campus = 'Unidade Mesquita'; break;
case '314': campus = 'Unidade Nilópolis'; break;
case '264': campus = 'Unidade Niterói - Região Oceânica'; break;
case '315': campus = 'Unidade Niterói II'; break;
case '253': campus = 'Unidade Nova Friburgo'; break;
case '330': campus = 'Unidade Nova Friburgo II'; break;
case '235': campus = 'Unidade Nova Iguaçu'; break;
case '10083': campus = 'Unidade Nova Iguaçu - Via Light'; break;
case '290': campus = 'Unidade Petrópolis'; break;
case '10082': campus = 'Unidade Queimados'; break;
case '263': campus = 'Unidade Realengo'; break;
case '303': campus = 'Unidade Realengo II'; break;
case '318': campus = 'Unidade Recreio'; break;
case '10080': campus = 'Unidade Rio Bonito'; break;
case '311': campus = 'Unidade Rio das Ostras'; break;
case '302': campus = 'Unidade Santa Cruz'; break;
case '292': campus = 'Unidade São Gonçalo II'; break;
case '252': campus = 'Unidade São João de Meriti'; break;
case '316': campus = 'Unidade São João de Meriti II'; break;
case '10081': campus = 'Unidade São João de Meriti – Vilar dos Teles'; break;
case '287': campus = 'Unidade Taquara'; break;
case '309': campus = 'Unidade Teresópolis'; break;
case '324': campus = 'Unidade Vilar dos Teles'; break;
case '317': campus = 'Unidade Volta Redonda II'; break;
                            case '10086': campus = 'Unidade Volta Redonda - Aterrado'; break;
case '6': campus = 'Campus Barra'; break;
case '7': campus = 'Campus Cabo Frio'; break;
case '5': campus = 'Campus Tijuca'; break;
case '85': campus = 'Campus Barra'; break;
case '63': campus = 'Campus Cabo Frio'; break;
case '15': campus = 'Campus Tijuca'; break;
case '10070': campus = 'Campus Botafogo'; break;

case '10079': campus = 'UNIDADE CACHAMBI - NORTE SHOPPING'; break;
case '10081': campus = 'UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES'; break;
case '10080': campus = 'UNIDADE RIO BONITO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10082': campus = 'UNIDADE QUEIMADOS'; break;
case '10083': campus = 'UNIDADE NOVA IGUAÇU - VIA LIGHT'; break;
case '10070': campus = 'CAMPUS BOTAFOGO'; break;
case '10054': campus = 'UNIDADE CAMPOS DOS GOYTACAZES II -RJ'; break;
case '10029': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
case '10013': campus = 'VIRTUAL'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10074': campus = 'UNIDADE JACAREPAGUÁ - CENTER SHOPPING'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10038': campus = 'UNIDADE REALENGO'; break;
case '10030': campus = 'UNIDADE PARACAMBI'; break;
case '10053': campus = 'UNIDADE BELFORD ROXOII'; break;
case '10061': campus = 'UNIDADE ITABORAI II'; break;
case '10042': campus = 'UNIDADE SÃO CONRADO'; break;
case '10018': campus = 'UNIDADE CAMPO GRANDE'; break;
case '10046': campus = 'UNIDADE SÃO GONÇALOII'; break;
case '10021': campus = 'UNIDADE MACAÉ'; break;
case '10039': campus = 'UNIDADE NITERÓI - REGIÃO OCEÂNICA'; break;
case '10022': campus = 'UNIDADE MARICÁ'; break;
case '10026': campus = 'UNIDADE ANGRA DOS REIS'; break;
case '10052': campus = 'UNIDADE REALENGO II'; break;
case '10064': campus = 'UNIDADE NITERÓI - CENTRO'; break;
case '10037': campus = 'UNIDADE BANGU'; break;
case '10065': campus = 'UNIDADE SÃO JOÃO DE MERITI - CENTRO'; break;
case '10071': campus = 'CAMPUS CABO FRIO'; break;
case '10017': campus = 'UNIDADE BAY MARKET'; break;
case '10077': campus = 'UNIDADE ITAGUAI II'; break;
case '10001': campus = 'TIJUCA'; break;
case '10078': campus = 'UNIDADE NOVA FRIBURGO II'; break;
case '10033': campus = 'UNIDADE JACAREPAGUÁ - FREGUESIA'; break;
case '10062': campus = 'UNIDADE MAGÉ'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10059': campus = 'UNIDADE MESQUITA'; break;
case '10005': campus = 'CENTRO'; break;
case '10036': campus = 'UNIDADE BONSUCESSO'; break;
case '10023': campus = 'UNIDADE CAMPOS DOS GOYTACAZES'; break;
case '10035': campus = 'UNIDADE MADUREIRA'; break;
case '10002': campus = 'BARRA DA TIJUCA'; break;
case '10051': campus = 'UNIDADE SANTA CRUZ'; break;
case '10045': campus = 'UNIDADE PETRÓPOLIS'; break;
case '10028': campus = 'UNIDADE NOVA FRIBURGO'; break;
case '10063': campus = 'UNIDADE NILÓPOLIS'; break;
case '10066': campus = 'UNIDADE VOLTA REDONDAII'; break;
case '10024': campus = 'UNIDADE ILHA DO GOVERNADOR'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10019': campus = 'UNIDADE ITABORAÍ'; break;
case '10003': campus = 'CABO FRIO'; break;
case '10040': campus = 'UNIDADE VOLTA REDONDA'; break;
case '10069': campus = 'CAMPUS TIJUCA'; break;
case '10058': campus = 'UNIDADE TERESÓPOLIS'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10067': campus = 'UNIDADE RECREIO'; break;
case '10034': campus = 'UNIDADE BOTAFOGO'; break;
case '10032': campus = 'UNIDADE RESENDE'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10047': campus = 'BOTAFOGO'; break;
case '10015': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10050': campus = 'UNIDADE ONLINE'; break;
case '10056': campus = 'UNIDADE ANGRA DOS REISII'; break;
case '10025': campus = 'UNIDADE BELFORD ROXO'; break;
case '10027': campus = 'UNIDADE SÃO JOÃO DE MERITI'; break;
case '10031': campus = 'UNIDADE ITAGUAÍ'; break;
case '10055': campus = 'UNIDADE MACAÉ II'; break;
case '10044': campus = 'UNIDADE TAQUARA'; break;
case '10014': campus = 'UNIDADE DUQUE DE CAXIAS'; break;
case '10043': campus = 'UNIDADE CENTRO II'; break;
case '10068': campus = 'UNIDADE ALCÂNTARA'; break;
case '10060': campus = 'UNIDADE RIO DAS OSTRAS'; break;
case '10075': campus = 'UNIDADE MÉIER'; break;
case '10073': campus = 'UNIDADE VILAR DOS TELES'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10057': campus = 'UNIDADE BARRA MANSA'; break;
case '10072': campus = 'CAMPUS BARRA MARAPENDI'; break;
case '10006': campus = 'DOWNTOWN'; break;
case '10016': campus = 'UNIDADE SÃO GONÇALO (ZÉ GAROTO)'; break;
case '10041': campus = 'UNIDADE CENTRO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
                            case '10095': campus = 'UNIDADE SÃO CONRADO'; break;
case '10096': campus = 'UNIDADE CASIMIRO DE ABREU'; break;
                            case '10097': campus = 'UNIDADE MARIA DA GRAÇA - RJ'; break;
                            case '10098': campus = 'UNIDADE BARRA DO PIRAI - RJ'; break;
case '10099': campus = 'UNIDADE TERESÓPOLIS - RJ'; break;
                            case '10100': campus = 'UNIDADE VILA ISABEL - RJ'; break;
case '10101': campus = 'UNIDADE CAMPO GRANDE - CACHAMORRA - RJ'; break;
                            case '10102': campus = 'UNIDADE ROCHA MIRANDA - RJ'; break;
                                                      case '10103': campus = 'UNIDADE NOVA IGUAÇU - KM 32'; break;
                                                      case '10104': campus = 'UNIDADE NOVA IGUAÇU - MIGUEL COUTO'; break;
                                                          case '10105': campus = 'UNIDADE DUQUE DE CAXIAS - XEREM - RJ'; break;
                            case '10106': campus = 'UNIDADE DUQUE DE CAXIAS - SANTA CRUZ DA SERRA - RJ'; break;
                            case '10107': campus = 'UNIDADE JUIZ DE FORA - MG'; break;
                            case '10108': campus = 'UNIDADE SAQUAREMA - RJ'; break;
                                                          case '10109': campus = 'UNIDADE SÃO PEDRO DA ALDEIA - RJ'; break;
                            case '30004': campus = 'UNIDADE VESPASIANO - MG'; break;
                            case '30003': campus = 'UNIDADE TEÓFILO OTONI - RJ'; break;
                            case '10111': campus = 'UNIDADE BELO HORIZONTE - CASTELO - MG'; break;
case '10112': campus = 'UNIDADE CABO FRIO - TAMOIOS - RJ'; break;
case '10113': campus = 'UNIDADE JAPERI - RJ'; break;
case '10114': campus = 'UNIDADE NITERÓI - FONSECA - RJ'; break;
                            case '30009': campus = 'UNIDADE BENFICA - JUÍZ DE FORA - MG'; break;
                      default:
                    }
                  } else if (modal == "virtual") {
                    switch (campus) {
                      case '63':
                        campus = "Campus Cabo Frio";
                        break;
                      case '15':
                        campus = "Campus Tijuca";
                        break;
                      case '68':
                        campus = "UNIDADE Centro";
                        break;
                      case '67':
                        campus = "Campus Barra da Tijuca";
                        break;
                      case '96':
                        campus = "UNIDADE Campo Grande";
                        break;
                      case '94':
                        campus = "UNIDADE Duque de Caxias";
                        break;
                      case '177':
                        campus = "UNIDADE Itaboraí";
                        break;
                      case '158':
                        campus = "UNIDADE Macaé";
                        break;
                      case '155':
                        campus = "UNIDADE Nova Iguaçu";
                        break;
                      case '81':
                        campus = "UNIDADE São Gonçalo";
                        break;
                      case '248':
                        campus = "UNIDADE Campos";
                        break;
                      case '247':
                        campus = "UNIDADE Ilha do Governador";
                        break;
                      case '249':
                        campus = "UNIDADE Maricá";
                        break;
                      case '232':
                        campus = "UNIDADE Niterói";
                        break;
                      case '246':
                        campus = "UNIDADE Santo Antônio de Pádua";
                        break;
                      case '14':
                        campus = "UVA-Universidade Veiga de Almeida";
                        break;
                      case '78':
                        campus = "CAMPUS UVA TIJUCA";
                        break;
                      case '79':
                        campus = "CAMPUS UVA CABO FRIO";
                        break;
                      case '80':
                        campus = "CAMPUS UVA SÃO PAULO - SP";
                        break;
                      case '150':
                        campus = "CAMPUS UVA CENTRO";
                        break;
                      case '151':
                        campus = "CAMPUS UVA BARRA DOWTOWN";
                        break;
                      case '152':
                        campus = "CAMPUS BARRA";
                        break;
                      case '234':
                        campus = "UNIDADE DUQUE DE CAXIAS";
                        break;
                      case '235': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
                      case '236':
                        campus = "UNIDADE SÃO GONÇALO (ZÉ GAROTO)";
                        break;
                      case '237':
                        campus = "UNIDADE BAY MARKET-RJ";
                        break;
                      case '239':
                        campus = "UNIDADE CAMPO GRANDE";
                        break;
                      case '240':
                        campus = "UNIDADE ITABORAÍ";
                        break;
                      case '241':
                        campus = "UNIDADE SANTO ANTÔNIO DE PÁDUA";
                        break;
                      case '242':
                        campus = "UNIDADE MACAÉ";
                        break;
                      case '243':
                        campus = "UNIDADE MARICÁ";
                        break;
                      case '244':
                        campus = "UNIDADE CAMPOS DOS GOYTACAZES";
                        break;
                      case '245':
                        campus = "UNIDADE ILHA DO GOVERNADOR";
                        break;
                      case '250':
                        campus = "UNIDADE BELFORD ROXO";
                        break;
                      case '251':
                        campus = "UNIDADE ANGRA DOS REIS";
                        break;
                      case '252':
                        campus = "UNIDADE SÃO JOÃO DE MERITI";
                        break;
                      case '253':
                        campus = "UNIDADE NOVA FRIBURGO";
                        break;
                      case '254': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
                      case '255':
                        campus = "UNIDADE PARACAMBI";
                        break;
                      case '256':
                        campus = "UNIDADE ITAGUAÍ";
                        break;
                      case '257':
                        campus = "UNIDADE RESENDE";
                        break;
                      case '258':
                        campus = "UNIDADE FREGUESIA/JACAREPAGUÁ";
                        break;
                      case '259':
                        campus = "UNIDADE BOTAFOGO";
                        break;
                      case '260':
                        campus = "UNIDADE MADUREIRA";
                        break;
                      case '261':
                        campus = "UNIDADE BONSUCESSO";
                        break;
                      case '262':
                        campus = "UNIDADE BANGU";
                        break;
                      case '263':
                        campus = "UNIDADE REALENGO";
                        break;
                      case '264':
                        campus = "UNIDADE NITERÓI - REGIÃO OCEÂNICA";
                        break;
                      case '265':
                        campus = "UNIDADE VOLTA REDONDA";
                        break;
                      case '278':
                        campus = "UNIDADE CENTRO";
                        break;
                      case '281':
                        campus = "UNIDADE SÃO CONRADO";
                        break;
                      case '286':
                        campus = "UNIDADE CENTRO II";
                        break;
                      case '287':
                        campus = "UNIDADE TAQUARA";
                        break;
                      case '290':
                        campus = "UNIDADE PETRÓPOLIS";
                        break;
                      case '292':
                        campus = "UNIDADE SÃO GONÇALO II";
                        break;
  
                      case '302':
                        campus = "UNIDADE SANTA CRUZ";
                        break;
  
                      case '303':
                        campus = "UNIDADE REALENGO II";
                        break;
  
                      case '304':
                        campus = "UNIDADE BELFORD ROXO II";
                        break;
  
                      case '305':
                        campus = "UNIDADE CAMPOS DOS GOYTACAZES II";
                        break;
  
                      case '306':
                        campus = "UNIDADE MACAÉ II";
                        break;
  
                      case '307':
                        campus = "UNIDADE ANGRA DOS REIS II";
                        break;
  
                      case '308':
                        campus = "UNIDADE BARRA MANSA";
                        break;
  
                      case '309':
                        campus = "UNIDADE TERESÓPOLIS";
                        break;
  
                      case '310':
                        campus = "UNIDADE MESQUITA";
                        break;
  
                      case '311':
                        campus = "UNIDADE RIO DAS OSTRAS";
                        break;
  
                      case '85':
                        campus = "CAMPUS BARRA";
                        break;
  
                      case '312': campus = 'UNIDADE ITABORAÍ II'; break;
                      case '313': campus = 'UNIDADE MAGÉ'; break;
                      case '314': campus = 'UNIDADE NILÓPOLIS'; break;
                      case '315': campus = 'UNIDADE NITERÓI II'; break;
                      case '316': campus = 'UNIDADE SÃO JOÃO DE MERITI II'; break;
                      case '317': campus = 'UNIDADE VOLTA REDONDA II'; break;
  
                      case '318': campus = 'UNIDADE RECREIO'; break;
                      case '319': campus = 'UNIDADE ALCÂNTARA'; break;
  
                      case '324': campus = 'UNIDADE VILAR DOS TELES'; break;
  
                      case '325': campus = 'UNIDADE CENTER SHOPPING'; break;
  
                      case '326': campus = 'UNIDADE MÉIER'; break;
                      case '329': campus = 'UNIDADE ITAGUAÍ II'; break;
                      case '330': campus = 'UNIDADE NOVA FRIBURGO II'; break;
                            case '331': campus = 'Unidade CACHAMBI - NORTE SHOPPING'; break;
                            
                            case "10083":campus = "UNIDADE NOVA IGUAÇÚ - VIA LIGHT";break;
  case "10082":campus = "UNIDADE QUEIMADOS";break;
  case "10081":campus = "UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES";break;
  
  case "10083":campus = "UNIDADE NOVA IGUAÇÚ - VIA LIGHT";break;
  case '2': campus = 'Campus Barra'; break;
case '298': campus = 'Campus Botafogo'; break;
case '4': campus = 'Campus Cabo Frio'; break;
case '1': campus = 'Campus Tijuca'; break;
case '320': campus = 'Campus Tijuca'; break;
case '321': campus = 'Campus Botafogo'; break;
case '322': campus = 'Campus Cabo Frio'; break;
case '323': campus = 'Campus Barra'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '152': campus = 'Campus Barra'; break;
case '299': campus = 'Campus Botafogo'; break;
case '79': campus = 'Campus Cabo Frio'; break;
case '78': campus = 'Campus Tijuca'; break;
case '319': campus = 'Unidade Alcântara'; break;
case '307': campus = 'Unidade Angra dos Reis II'; break;
case '254': campus = 'Unidade Austin'; break;
case '262': campus = 'Unidade Bangu'; break;
case '308': campus = 'Unidade Barra Mansa'; break;
case '237': campus = 'Unidade Bay Market'; break;
case '304': campus = 'Unidade Belford Roxo II'; break;
case '261': campus = 'Unidade Bonsucesso'; break;
case '331': campus = 'Unidade Cachambi - Norte Shopping'; break;
case '239': campus = 'Unidade Campo Grande'; break;
case '305': campus = 'Unidade Campos dos Goytacazes II'; break;
case '325': campus = 'Unidade Center Shopping'; break;
case '286': campus = 'Unidade Centro II'; break;
case '234': campus = 'Unidade Duque de Caxias'; break;
case '258': campus = 'Unidade Freguesia/Jacarepaguá'; break;
case '245': campus = 'Unidade Ilha do Governador'; break;
case '240': campus = 'Unidade Itaboraí'; break;
case '312': campus = 'Unidade Itaboraí II'; break;
case '329': campus = 'Unidade Itaguaí II'; break;
case '306': campus = 'Unidade Macaé II'; break;
case '260': campus = 'Unidade Madureira'; break;
case '313': campus = 'Unidade Magé'; break;
case '243': campus = 'Unidade Maricá'; break;
case '326': campus = 'Unidade Méier'; break;
//case '310': campus = 'Unidade Mesquita'; break;
case '10059': campus = 'Unidade Mesquita'; break;
case '314': campus = 'Unidade Nilópolis'; break;
case '264': campus = 'Unidade Niterói - Região Oceânica'; break;
case '315': campus = 'Unidade Niterói II'; break;
case '253': campus = 'Unidade Nova Friburgo'; break;
case '330': campus = 'Unidade Nova Friburgo II'; break;
case '235': campus = 'Unidade Nova Iguaçu'; break;
case '10083': campus = 'Unidade Nova Iguaçu - Via Light'; break;
case '290': campus = 'Unidade Petrópolis'; break;
case '10082': campus = 'Unidade Queimados'; break;
case '263': campus = 'Unidade Realengo'; break;
case '303': campus = 'Unidade Realengo II'; break;
case '318': campus = 'Unidade Recreio'; break;
case '10080': campus = 'Unidade Rio Bonito'; break;
case '311': campus = 'Unidade Rio das Ostras'; break;
case '302': campus = 'Unidade Santa Cruz'; break;
case '292': campus = 'Unidade São Gonçalo II'; break;
case '252': campus = 'Unidade São João de Meriti'; break;
case '316': campus = 'Unidade São João de Meriti II'; break;
case '10081': campus = 'Unidade São João de Meriti – Vilar dos Teles'; break;
case '287': campus = 'Unidade Taquara'; break;
case '309': campus = 'Unidade Teresópolis'; break;
case '324': campus = 'Unidade Vilar dos Teles'; break;
case '317': campus = 'Unidade Volta Redonda II'; break;
                            case '10086': campus = 'Unidade Volta Redonda - Aterrado'; break;
case '6': campus = 'Campus Barra'; break;
case '7': campus = 'Campus Cabo Frio'; break;
case '5': campus = 'Campus Tijuca'; break;
case '85': campus = 'Campus Barra'; break;
case '63': campus = 'Campus Cabo Frio'; break;
case '15': campus = 'Campus Tijuca'; break;
case '10070': campus = 'Campus Botafogo'; break;

case '10079': campus = 'UNIDADE CACHAMBI - NORTE SHOPPING'; break;
case '10081': campus = 'UNIDADE SÃO JOÃO DE MERITI - VILAR DOS TELES'; break;
case '10080': campus = 'UNIDADE RIO BONITO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
case '10082': campus = 'UNIDADE QUEIMADOS'; break;
case '10083': campus = 'UNIDADE NOVA IGUAÇU - VIA LIGHT'; break;
case '10070': campus = 'CAMPUS BOTAFOGO'; break;
case '10054': campus = 'UNIDADE CAMPOS DOS GOYTACAZES II -RJ'; break;
case '10029': campus = 'UNIDADE NOVA IGUAÇU - AUSTIN'; break;
case '10013': campus = 'VIRTUAL'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10074': campus = 'UNIDADE JACAREPAGUÁ - CENTER SHOPPING'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10038': campus = 'UNIDADE REALENGO'; break;
case '10030': campus = 'UNIDADE PARACAMBI'; break;
case '10053': campus = 'UNIDADE BELFORD ROXOII'; break;
case '10061': campus = 'UNIDADE ITABORAI II'; break;
case '10042': campus = 'UNIDADE SÃO CONRADO'; break;
case '10018': campus = 'UNIDADE CAMPO GRANDE'; break;
case '10046': campus = 'UNIDADE SÃO GONÇALOII'; break;
case '10021': campus = 'UNIDADE MACAÉ'; break;
case '10039': campus = 'UNIDADE NITERÓI - REGIÃO OCEÂNICA'; break;
case '10022': campus = 'UNIDADE MARICÁ'; break;
case '10026': campus = 'UNIDADE ANGRA DOS REIS'; break;
case '10052': campus = 'UNIDADE REALENGO II'; break;
case '10064': campus = 'UNIDADE NITERÓI - CENTRO'; break;
case '10037': campus = 'UNIDADE BANGU'; break;
case '10065': campus = 'UNIDADE SÃO JOÃO DE MERITI - CENTRO'; break;
case '10071': campus = 'CAMPUS CABO FRIO'; break;
case '10017': campus = 'UNIDADE BAY MARKET'; break;
case '10077': campus = 'UNIDADE ITAGUAI II'; break;
case '10001': campus = 'TIJUCA'; break;
case '10078': campus = 'UNIDADE NOVA FRIBURGO II'; break;
case '10033': campus = 'UNIDADE JACAREPAGUÁ - FREGUESIA'; break;
case '10062': campus = 'UNIDADE MAGÉ'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10059': campus = 'UNIDADE MESQUITA'; break;
case '10005': campus = 'CENTRO'; break;
case '10036': campus = 'UNIDADE BONSUCESSO'; break;
case '10023': campus = 'UNIDADE CAMPOS DOS GOYTACAZES'; break;
case '10035': campus = 'UNIDADE MADUREIRA'; break;
case '10002': campus = 'BARRA DA TIJUCA'; break;
case '10051': campus = 'UNIDADE SANTA CRUZ'; break;
case '10045': campus = 'UNIDADE PETRÓPOLIS'; break;
case '10028': campus = 'UNIDADE NOVA FRIBURGO'; break;
case '10063': campus = 'UNIDADE NILÓPOLIS'; break;
case '10066': campus = 'UNIDADE VOLTA REDONDAII'; break;
case '10024': campus = 'UNIDADE ILHA DO GOVERNADOR'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10019': campus = 'UNIDADE ITABORAÍ'; break;
case '10003': campus = 'CABO FRIO'; break;
case '10040': campus = 'UNIDADE VOLTA REDONDA'; break;
case '10069': campus = 'CAMPUS TIJUCA'; break;
case '10058': campus = 'UNIDADE TERESÓPOLIS'; break;
case '10012': campus = 'CAMPUS UVA BARRA MARAPENDI'; break;
case '10067': campus = 'UNIDADE RECREIO'; break;
case '10034': campus = 'UNIDADE BOTAFOGO'; break;
case '10032': campus = 'UNIDADE RESENDE'; break;
case '10008': campus = 'CAMPUS UVA CABO FRIO'; break;
case '10047': campus = 'BOTAFOGO'; break;
case '10015': campus = 'UNIDADE NOVA IGUAÇU - CENTRO'; break;
case '10048': campus = 'CAMPUS UVA BOTAFOGO'; break;
case '10050': campus = 'UNIDADE ONLINE'; break;
case '10056': campus = 'UNIDADE ANGRA DOS REISII'; break;
case '10025': campus = 'UNIDADE BELFORD ROXO'; break;
case '10027': campus = 'UNIDADE SÃO JOÃO DE MERITI'; break;
case '10031': campus = 'UNIDADE ITAGUAÍ'; break;
case '10055': campus = 'UNIDADE MACAÉ II'; break;
case '10044': campus = 'UNIDADE TAQUARA'; break;
case '10014': campus = 'UNIDADE DUQUE DE CAXIAS'; break;
case '10043': campus = 'UNIDADE CENTRO II'; break;
case '10068': campus = 'UNIDADE ALCÂNTARA'; break;
case '10060': campus = 'UNIDADE RIO DAS OSTRAS'; break;
case '10075': campus = 'UNIDADE MÉIER'; break;
case '10073': campus = 'UNIDADE VILAR DOS TELES'; break;
case '10007': campus = 'CAMPUS UVA TIJUCA'; break;
case '10057': campus = 'UNIDADE BARRA MANSA'; break;
case '10072': campus = 'CAMPUS BARRA MARAPENDI'; break;
case '10006': campus = 'DOWNTOWN'; break;
case '10016': campus = 'UNIDADE SÃO GONÇALO (ZÉ GAROTO)'; break;
case '10041': campus = 'UNIDADE CENTRO'; break;
case '10084': campus = 'UNIDADE PETRÓPOLIS - CENTRO'; break;
  case '10095': campus = 'UNIDADE SÃO CONRADO'; break;
case '10096': campus = 'UNIDADE CASIMIRO DE ABREU'; break;
                            case '10097': campus = 'UNIDADE MARIA DA GRAÇA - RJ'; break;
                            case '10098': campus = 'UNIDADE BARRA DO PIRAI - RJ'; break;
case '10099': campus = 'UNIDADE TERESÓPOLIS - RJ'; break;
                            case '10100': campus = 'UNIDADE VILA ISABEL - RJ'; break;
case '10101': campus = 'UNIDADE CAMPO GRANDE - CACHAMORRA - RJ'; break;
                            case '10102': campus = 'UNIDADE ROCHA MIRANDA - RJ'; break;
                                                      case '10103': campus = 'UNIDADE NOVA IGUAÇU - KM 32'; break;
                                                      case '10104': campus = 'UNIDADE NOVA IGUAÇU - MIGUEL COUTO'; break;
                                                          case '10105': campus = 'UNIDADE DUQUE DE CAXIAS - XEREM - RJ'; break;
                            case '10106': campus = 'UNIDADE DUQUE DE CAXIAS - SANTA CRUZ DA SERRA - RJ'; break;
                            case '10107': campus = 'UNIDADE JUIZ DE FORA - MG'; break;
                            case '10108': campus = 'UNIDADE SAQUAREMA - RJ'; break;
                                                          case '10109': campus = 'UNIDADE SÃO PEDRO DA ALDEIA - RJ'; break;
                            case '30004': campus = 'UNIDADE VESPASIANO - MG'; break;
                            case '30003': campus = 'UNIDADE TEÓFILO OTONI - RJ'; break;
case '30005': campus = 'UNIDADE CONSELHEIRO LAFAIETE - MG'; break;
case '30006': campus = 'UNIDADE RIBEIRÃO DAS NEVES - MG'; break;
case '10111': campus = 'UNIDADE BELO HORIZONTE - CASTELO - MG'; break;
case '10112': campus = 'UNIDADE CABO FRIO - TAMOIOS - RJ'; break;
case '10113': campus = 'UNIDADE JAPERI - RJ'; break;
case '10114': campus = 'UNIDADE NITERÓI - FONSECA - RJ'; break;
                            case '30009': campus = 'UNIDADE BENFICA - JUÍZ DE FORA - MG'; break;
                    }
                  }
                }
                return campus;
              }
  
              if (nomeTurno == "1") {
                nomeTurno = "Manhã";
              } else if (nomeTurno == "3") {
                nomeTurno = "Noite";
              } else if (nomeTurno == "6") {
                nomeTurno = "Virtual";
              } else if (nomeTurno == "4") {
                nomeTurno = "Integral";
              }
  
              if (nomeCampus == "UNIDADE BOTAFOGO") {
                nomeCampus = "UNIDADE BOTAFOGO (PRAIA DE BOTAFOGO)";
              }
  
              if (nomeCampus == "299") {
                nomeCampus = "Campus Botafogo";
              }
  
              if (nomeCampus == "298") {
                nomeCampus = "Campus Botafogo";
              }
  
              if (nomeCampus == "79") {
                nomeCampus = "UNIDADE Cabo Frio";
              }
  

            // DADOS FRASE


            //HERE 09/12/2021


            nomeModalidade = modal;

            if (nomeModalidade == "virtual") {
              nomeModalidade = "a distância";
            }
            if (nomeModalidade == "MIX") {
              nomeModalidade = "semipresencial";
            }
            var dadosFrase = ' <b>' + e['curso'] + '</b>, na modalidade <b>' + nomeModalidade + '</b> em <span style="text-transform: uppercase; display: inline-block;">' + nomeCampus + '</span> (' + nomeTurno + '), ';

            var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';

            if (tipo == "pos") {
              var frase2 = ' com um desconto exclusivo de ' + $("#forma option:selected").html() + ': </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
            }

            if (tipo == "pos" && modal == "virtual") {
              var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
            }

            //var fraseHeader ="<h1><strong>*R$99</strong> na primeira mensalidade.</h1>";
            var fraseHeader = "";


            var dado = e[forma1];
            var spl = dado.split("-");
            var desc1 = spl[0];
            var desc2 = spl[1];

            // console.log(spl);
            //console.log(dado == "0%");
            //console.log(e[forma1] === "0%");

            if (e[forma1] == "0%") {
              frase2 = ' </p><h1>' + ' valor da mensalidade: R$' + '<strong>' + e[valoresDesconto] + '</strong>' + '</h1>';
              $(".aviso").hide();
              resultado = frase1 + dadosFrase + frase2
            }

            // ALTERAÇÃO NO CODIGO PARA 2 SEMESTRES
            if (desc2 == null) {
              console.log("nao tem nada");

              if (tipo == "pos") {
                if (tempo_parcelas != "#") {
                  var duracao = tempo_parcelas.split('#')[0];
                  var parcelas = tempo_parcelas.split('#')[1];

                  var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span><br /><span style="margin-top: 15px;font-size: 11px;text-transform: none;">*Número de parcelas totais incluindo a primeira: ' + parcelas + '. Duração do curso: ' + duracao + ' meses.</span></h1>';

                  //frase2 = frase2+'';
                  //frase2 = 'com um desconto exclusivo de '+$("#forma option:selected").html()+': </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2><span style="margin-top: 15px;font-size: 11px;text-transform: none;font-family: futura-pt-bold;">*Número de parcelas totais incluindo a primeira: '+parcelas+'. Duração do curso: '+duracao+' meses.</span>';
                }

              } else if (tipo == 'grad' && modal == "presencial") {

                if (campus == '298') {

                  frase2 = 'com um desconto exclusivo: </p><h1 style="color: #E60073;"><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda mensalidade*</h1><h1 class="txt_descuento" style="padding-bottom: 10px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '**</strong>' + '</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
                  frase2 += '<span style="text-align: left;font-size: 8pt;font-weight: bold;">**começando a pagar a partir de setembro</span>';
                }

                if (campus == "2") {
                  var str = curso;
                  var st = "ODONTO";
                  var st2 = "ENFERMAGEM";

                  //console.log(forma);

                  if (str.indexOf(st) > -1 || str.indexOf(st2) > -1) {


                    if (forma == "UOV" || forma == "UOV_O" || forma == "EN") {
                      //console.log('regradentro vest_enem foi');
                      var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                    } else {
                      //console.log('regradentro te_pd foi');
                      var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                    }
                  }
                }

                //cabo frio
                if (campus == "4") {

                  var str = curso;
                  var ast = "DIREITO";
                  var ast2 = "ENFERMAGEM";
                  var ast3 = "FISIOTERAPIA";
                  var ast4 = "PSICOLOGIA";
                  var ast5 = "ENGENHARIA CIVIL";

                  //console.log(forma);

                  if (str.indexOf(ast) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

                  }

                  if (str.indexOf(ast2) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

                  }

                  if (str.indexOf(ast3) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

                  }

                  if (str.indexOf(ast4) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

                  }

                  if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

                  }
                }
              }
              // frase de resposta do simulador
              //console.log(frase2);
              resultado = frase1 + dadosFrase + frase2

              // frase de dados para SendMail
              //dadosMail = 'tipo=' + tipo + '&modal=' + modal + '&turno=' + nomeTurno + '&campus=' + nomeCampus + '&curso=' + nomeCurso + '&forma=' + formaMail + '&nome=' + nome + '&email=' + email + '&desc=' + e[forma1] + '&valorDesc=' + e[valoresDesconto] + '&desc2=vazio&valorDesc2=vazio';
            } else {
              console.log("tem")
              var mail
              var valorDesconto = e[valoresDesconto];
              var spldesconto = valorDesconto.split("-");
              var valor1 = spldesconto[0];
              var valor2 = spldesconto[1];
              if (tipo == "grad" && modal == "presencial") {
                // frase de resposta do simulador PARA GRADUAÇÃO PRESENCIAL
                // var frase2 = 'com um desconto exclusivo: </p><h1>' + desc1 + ' Na 1ª mensalidade: R$' + valor1 + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + desc2 + ' no restante do curso<br/><span>valor da mensalidade com desconto: R$' + valor2 + '</h2>';
                //frase2 = 'com um desconto exclusivo: </p><h1><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento"><div class="circlediv"><i class="fas fa-plus"></i></div>' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>Até ' + '<strong>' + desc2 + '</strong>' + ' em todo o curso<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + valor2 + '</span></h2>';
                frase2 = 'com um desconto exclusivo: </p><h1 class="txt_descuento">' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>Até ' + '<strong>' + desc2 + '</strong>' + ' em todo o curso<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + valor2 + '</span></h2>';


                if (campus == '298') {
                  frase2 = 'com um desconto exclusivo: </p><h1 style="color: #E60073;"><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda mensalidade*</h1><h1 class="txt_descuento" style="padding-bottom: 10px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '**</strong>' + '</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
                  frase2 += '<span style="text-align: left;font-size: 8pt;font-weight: bold;">**começando a pagar a partir de setembro</span>';
                }

                //cabo frio
                if (campus == "4") {

                  var str = curso;
                  var ast = "DIREITO";
                  var ast2 = "ENFERMAGEM";
                  var ast3 = "FISIOTERAPIA";
                  var ast4 = "PSICOLOGIA";
                  var ast5 = "ENGENHARIA CIVIL";

                  //console.log(forma);

                  if (str.indexOf(ast) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }

                  if (str.indexOf(ast2) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }

                  if (str.indexOf(ast3) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }

                  if (str.indexOf(ast4) > -1) {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }

                  if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                    //console.log('foi regra hahaha');
                    var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }
                }

                if (tipo == "pos") {
                  frase2 = 'com um desconto exclusivo de ' + $("#forma option:selected").html() + ': </p><h1 class="txt_descuento">' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>Até ' + '<strong>' + desc2 + '</strong>' + ' em todo o curso<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + valor2 + '</span></h2>';

                  if (modal == "virtual") {

                    if (tempo_parcelas != "#") {
                      var duracao = tempo_parcelas.split('#')[0];
                      var parcelas = tempo_parcelas.split('#')[1];
                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span><br /><span style="margin-top: 15px;font-size: 11px;text-transform: none;">*Número de parcelas totais incluindo a primeira: ' + parcelas + '. Duração do curso: ' + duracao + ' meses.</span></h2>';
                    } else {
                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';

                    }
                  }
                }

              } else {

                // frase de resposta do simulador
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade<br/> <span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';

                if (tipo == "pos") {
                  frase2 = 'com um desconto exclusivo de ' + $("#forma option:selected").html() + ': </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade<br/> <span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';

                  if (modal == "virtual") {

                    if (tempo_parcelas != "#") {
                      var duracao = tempo_parcelas.split('#')[0];
                      var parcelas = tempo_parcelas.split('#')[1];
                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span><br /><span style="margin-top: 15px;font-size: 11px;">*Número de parcelas totais incluindo a primeira: ' + parcelas + '. Duração do curso: ' + duracao + ' meses.</span></h2>';
                    } else {
                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';

                    }
                  }
                }
              }

              if ( curso == 'MEDICINA' ) {

                var frase2 = ' com um desconto exclusivo: </p><h1><strong>Não há desconto de convênio disponível para o curso de Medicina.</strong>' + '</h1>';

              }

              // MONTAGEM FINAL DO RESULT
              //console.log(frase2);
              resultado = frase1 + dadosFrase + frase2

              // envio de dados para o sendmail
              //dadosMail = 'tipo=' + tipo + '&modal=' + modal + '&turno=' + nomeTurno + '&campus=' + nomeCampus + '&curso=' + nomeCurso + '&forma=' + formaMail + '&nome=' + nome + '&email=' + email + '&desc=' + desc1 + '&valorDesc=' + valor1 + '&desc2=' + desc2 + '&valorDesc2=' + valor2;
            }


            if ((forma == "UOV" || forma == "UOV_O") && modal == "presencial" || forma == "EN" && modal == "presencial") {
              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
              
              if ( curso == 'MEDICINA' ) {

                var frase2 = ' com um desconto exclusivo: </p><h1><strong>Não há desconto de convênio disponível para o curso de Medicina.</strong>' + '</h1>';

              }

              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2 + frase3
            }


            if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {
              console.log(e[forma1]);
              //var frase2 = 'com um desconto exclusivo: </p> <h1><span>ISENÇÃO DE</span> <strong>UMA MENSALIDADE</strong></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2> ' + '<strong>' + e[forma1] + '</strong>' + ' ATÉ O FINAL DO CURSO<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '</span></h2>';

              frase2 = 'com um desconto exclusivo: </p><h1><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
              frase2 = 'com um desconto exclusivo: </p><h1 class="txt_descuento">' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span><div class="circlediv" style="top: auto !important;bottom: -20px !important;"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div></h1><h1 style="margin-top: 10px !important;padding: 20px 10px 20px;">Isenção da segunda mensalidade*</h1>';

              if (campus == '298') {
                frase2 = 'com um desconto exclusivo: </p><h1 style="color: #E60073;"><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda mensalidade*</h1><h1 class="txt_descuento" style="padding-bottom: 10px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '**</strong>' + '</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
                frase2 += '<span style="text-align: left;font-size: 8pt;font-weight: bold;">**começando a pagar a partir de setembro</span>';
              }

              //cabo frio
              if (campus == "4") {

                var str = curso;
                var ast = "DIREITO";
                var ast2 = "ENFERMAGEM";
                var ast3 = "FISIOTERAPIA";
                var ast4 = "PSICOLOGIA";
                var ast5 = "ENGENHARIA CIVIL";

                //console.log(forma);

                if (str.indexOf(ast) > -1) {
                  //console.log('foi regra hahaha');
                  var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                }

                if (str.indexOf(ast2) > -1) {
                  //console.log('foi regra hahaha');
                  var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                }

                if (str.indexOf(ast3) > -1) {
                  //console.log('foi regra hahaha');
                  var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                }

                if (str.indexOf(ast4) > -1) {
                  //console.log('foi regra hahaha');
                  var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                }

                if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                  //console.log('foi regra hahaha');
                  var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                }
              }

              //frase2 = 'com um desconto exclusivo: </p><h1 class="txt_descuento">' + '<strong>' + desc1 + '</strong>' + ' em todo curso </span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
              // if (desc2 != null){
              // var frase2 = 'com um desconto exclusivo: </p> <h1><span>ISENÇÃO DA</span> <strong>' + valor1 + 'ª MENSALIDADE</strong></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2> ' + '<strong>' + desc2 + '</strong>' + ' ATÉ O FINAL DO CURSO<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              // var frase2 = 'com um desconto exclusivo: </p> <h1> <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + ' NA PRIMEIRA MENSALIDADE </span><span>Somente para inscrições essa semana.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2> ' + '<strong>' + desc2 + '</strong>' + ' EM TODO CURSO<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              // }

              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2
            }

            if (tipo == "pos" && modal == "presencial") {

              if (tempo_parcelas != "#") {
                var duracao = tempo_parcelas.split('#')[0];
                var parcelas = tempo_parcelas.split('#')[1];
                frase2 = 'com um desconto exclusivo de ' + $("#forma option:selected").html() + ': </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span><br/><span style="margin-top: 15px;font-size: 11px;text-transform: none;">*Número de parcelas totais incluindo a primeira: ' + parcelas + '. Duração do curso: ' + duracao + ' meses.</span></h2>';
              } else {
                frase2 = 'com um desconto exclusivo de ' + $("#forma option:selected").html() + ': </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              }

              if (campus == "2") {

                console.log('regra2 foi');
                var str = curso;
                var st = "Odontologia";
                var st2 = "Enfermagem";

                if (str.indexOf(st) > -1 || str.indexOf(st2) > -1) {

                  if (forma == "UOV" || forma == "UOV_O" || forma == "EN") {
                    var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  } else {
                    var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
                  }
                }
              }

              // MONTAGEM FINAL DO RESULT
              console.log(frase2);
              resultado = frase1 + dadosFrase + frase2
            }

            //cabo frio
            if (campus == "4") {

              var str = curso;
              var ast = "DIREITO";
              var ast2 = "ENFERMAGEM";
              var ast3 = "FISIOTERAPIA";
              var ast4 = "PSICOLOGIA";
              var ast5 = "ENGENHARIA CIVIL";

              //console.log(forma);

              if (str.indexOf(ast) > -1) {
                //console.log('foi regra hahaha');
                var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';

              }

              if (str.indexOf(ast2) > -1) {
                console.log('foi regra hahaha');
                var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
              }

              if (str.indexOf(ast3) > -1) {
                //console.log('foi regra hahaha');
                var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
              }

              if (str.indexOf(ast4) > -1) {
                //console.log('foi regra hahaha');
                var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
              }

              if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                //console.log('foi regra hahaha');
                var frase2 = ' com um desconto exclusivo: </p><h1 style="color: #E60073 !important;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda e terceira mensalidades*</h1>';
              }
            }

            //REGRA GEAD GERAL ----------------------------- here2 boxes
            /*if (modal == "virtual" && tipo == "grad") {
              //console.log("boxes gead!!!");

              if (tempo_parcelas != "#") {
                var duracao = tempo_parcelas.split('#')[0];
                var parcelas = tempo_parcelas.split('#')[1];

                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>R$129</strong>' + ' na primeira mensalidade</span></h1>';
                frase2 += '<h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' EM TODO CURSO*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span><br /><span style="margin-top: 15px;font-size: 11px;text-transform: none;">*Número de parcelas totais incluindo a primeira: ' + parcelas + '. Duração do curso: ' + duracao + ' meses.</span></h2>';
              } else {
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>R$129</strong>' + ' na primeira mensalidade</span></h1>';
                frase2 += '<h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' EM TODO CURSO*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              }
            }*/

            //HERE5
            if (modal == "presencial" && tipo == "grad") {

              if (campus == "1" || campus == "2" || campus == "4") {
                //nova regra de texto legal
                //console.log('nova regra')

                if (forma == "UOV" || forma == "UOV_O" || forma == "EN") {
                  //console.log('nova regra VEST')
                  fraseEnem = '<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até ' + dataExtenso + ' (até ' + dias + ' dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 3 parcelas de abril a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href="https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=" >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>';
                } if (forma == "TE" || forma == "PD") {

                  //console.log('nova regra TE PD')
                  fraseEnem = '<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até ' + dataExtenso + ' (até ' + dias + ' dias depois do cadastro). Se preferir, você poderá pagar o valor total do semestre letivo em 3 parcelas de abril a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href="https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=" >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>';
                }
              }
            }


            //20-04-2021 ----------------- abaixo

            //cabo frio e botafogo
            if (campus == "4" || campus == "298") {
              fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso aqui selecionados. O desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";
    
              frase2 = 'com um desconto exclusivo: </p><h1 style="color: #E60073;"><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda mensalidade*</h1><h1 class="txt_descuento" style="padding-bottom: 10px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '</strong>' + '</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
              //frase2 += '<span style="text-align: left;font-size: 8pt;font-weight: bold;">**começando a pagar a partir de setembro</span>';
            }

            //HERE 23/07/2021
            //TIJUCA E BARRA - GP
            if (campus == "1" || campus == "2") {
              fraseEnem = "<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas até " + dataExtenso + " apenas para novos alunos para o curso, o campus, o turno e a forma de ingresso aqui selecionados. O desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.<b></p>"
              //var frase2 = ' com um desconto exclusivo: </p><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div style="display: inline;transform: translate(-10px, 5px) !important;position: absolute;">*</div><div style="color: #E60073;display: inline;font-weight: 700;font-size: 30px;">R$99</div> NA PRIMEIRA MENSALIDADE</h1> <h4 style="margin: -15px auto;" ><img src="img/icone-mais.png" alt="icone mais"></h4> <h1 style="color: #E60073;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span style="color: #1f4d77;">valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
              var frase2 = ' com um desconto exclusivo: </p><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;">ISENÇÃO DA SEGUNDA MENSALIDADE</h1> <h4 style="margin: -15px auto;" ><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4> <h1 style="color: #E60073;"><strong>' + e[forma1] + '</strong>' + ' em todo curso<span style="color: #1f4d77;">valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
            }


            //LINK DIFERENTE PGEAD
            if (modal == "virtual" && tipo == "pos") {
              formpath = "https://admissoes.online.uva.br/";
              pathComplemento = "";
            }

            //HERE 02/09
            if (tipo == "grad" && modal == "presencial") {
              //console.log("foi aqui ehuehuehu");

              var valorDesconto = e[valoresDesconto];
              var spldesconto = valorDesconto.split("-");
              var valor1 = spldesconto[0];
              var valor2 = spldesconto[1];

              var dado = e[forma1];
              var spl = dado.split("-");
              var desc1 = spl[0];
              var desc2 = spl[1];

              frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '</strong>' + ' na primeira mensalidade</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor1 + '</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + ' em todo curso*<br/><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
            }

            //HERE6 - 17/09/2021
            if (modal == "presencial" && tipo == "grad") {
              fraseEnem = '<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas para o mesmo dia apenas para novos alunos, para o curso, o campus, o turno e a forma de ingresso aqui selecionadas. Esta consulta foi gerda hoje, dia  ' + dataExtenso + ' . Válido para todo curso mediante a manutenção do coeficiente de rendimento acadêmcio (CR) igual ou superior a 6. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Se tiver dúvidas, mande um <a href="https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=" >WhatsApp</a> ou ligue para 21 2574-8888.</b></p>';
            }

            // MONTAGEM FINAL DO RESULT
            //console.log(frase2);
            resultado = frase1 + dadosFrase + frase2

            // montando o link para o formulário de inscrição com os dados do usuário
            // como posision link pedro
            //link = formpath + path + "AnoPeriodo/" + semestre + "?campus=" + campus + "&Curso=" + idCurso + "&Turno=" + turno + path2 + "&Nome=" + nome + "&Email=" + email + "&Cpf=" + cpf + "&Celular=" + cel + "&codFaculdade=" + codFaculdade;
            // nueva composicion de link
            link2 = formpath + pathComplemento;

                if ($('#forma option:selected').val() == 'UOV') {
                  forma_r = 'admission-online';
                }
                if ($('#forma option:selected').val() == 'UOV_O') {
                  forma_r = 'admission-online';
                }
                if ($('#forma option:selected').val() == 'TE') {
                  forma_r = 'admission-transfer';
                }
                if ($('#forma option:selected').val() == 'PD') {
                  forma_r = 'admission-graduate';
                }
                if ($('#forma option:selected').val() == 'EN') {
                  forma_r = 'admission-enem';
                }
                if ($('#forma option:selected').val() == 'CI') {
                  forma_r = 'admission-enem';
                }

                i/*f ($('#tipo option:selected').val() == 'pos') {
                  forma_r = 'inscricao-pos-graduacao';
                } else if ($('#tipo option:selected').val() == 'exten') {
                  forma_r = 'inscricao-extensao';
                }*/

                link2 = "https://www.uva.br/formas-de-ingresso/?type=" + forma_r;

            //  composicion de envio de mail pedro no esta en uso por uso
            // mail = dadosMail + "&linkmail=" + formpath + path + "AnoPeriodo/" + semestre + "&idTurno=" + turno + path2 + "&idCurso=" + idCurso + "&idCampus=" + campus;
            // // ENVIANDO PARA SENDMAIL
            //console.log("Mail" + mail);
            //$.ajax({
            //  type: "POST",
            //  url: WPURLS.urlTheme + "/simulador/convenio/mail/mailSender.php?",
            //  data: mail
            //});

            if ( $('#curso option:selected').html() == 'MEDICINA' ) {

              var dado = e[forma1];
              var spl = dado.split("-");
              var desc1 = spl[0];
              var desc2 = spl[1];
  
              var valorDesconto = e[valoresDesconto];
              var spldesconto = valorDesconto.split("-");
              var valor1 = spldesconto[0];
              var valor2 = spldesconto[1];

              valMed = 'De <s>R$15.347/mês</s> por ';
              valMed2 = 'De <s>R$13.505,36/mês</s> por ';
              txtMed2 = '';
              txtMed = '<br>Para pagamentos realizados até o dia do vencimento do boleto.';
              priMensal = 'na primeira mensalidade';
              segMensal = 'em todo curso*';
              txtValorDescMed = 'valor da mensalidade com desconto:';
              mesPreco = '';

              if($('#curso option:selected').html() == 'MEDICINA') {
                priMensal = ' de desconto';
                segMensal = ' de desconto';
                txtValorDescMed = '';
                mesPreco = '/mês';
                quebraMed = '<br>';
              }else {
                priMensal = 'na primeira mensalidade';
                segMensal = 'em todo curso*';
                txtValorDescMed = 'valor da mensalidade com desconto:';
                mesPreco = '';
                quebraMed = '';
              }
  
              if($('#forma option:selected').val() == 'EN') {
                  txtMed2 = 'E garanta ainda mais 5% de desconto, se a sua nota média do ENEM estiver acima de 700 pontos (nota média incluindo a redação).';
              }
              if($('#forma option:selected').val() == 'UOV' || $('#forma option:selected').val() == 'UOV_O') {
                  txtMed2 = '';
              }
              if($('#forma option:selected').val() == 'TE' || $('#forma option:selected').val() == 'PD') {
                txtMed2 = 'Se tiver um boletim do ENEM com nota média acima de 700 pontos (nota média incluindo a redação), você pode garantir mais 5% de desconto.';
            }

              var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até o último dia previsto no calendário do edital atual, você terá um desconto exclusivo: </p>';
              var frase2 = '<h1>' + '<strong>' + desc1 + '</strong>'  + priMensal + '</span>'+quebraMed+'<span>'+txtValorDescMed+valMed+' <strong>R$</strong>' + '<strong>' + valor1 + mesPreco+'</strong>' + '.</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + '</strong>' + segMensal + ' em todo curso*<br/><span>'+txtValorDescMed+valMed2+' <strong>R$</strong>' + '<strong>' + valor2 + mesPreco+'</strong>' + ' ' + txtMed + '</span></h2>';
              resultado = frase1 + frase2;

              if( $('#forma option:selected').val() == 'EN' || $('#forma option:selected').val() == 'UOV' || $('#forma option:selected').val() == 'UOV_O'){ 
                  var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até o último dia previsto no calendário do edital atual, você terá um desconto exclusivo: </p>';
              }

              if( $('#forma option:selected').val() == 'TE' || $('#forma option:selected').val() == 'PD'){
                var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até o último dia previsto no calendário do edital atual, você terá um desconto exclusivo: </p>';
                resultado = frase1 + frase2;
              }

              $('#novoLegal2').html('<p id="novoLegal2" class="simulador-texto-2">'+txtMed2+'</p>');
          }else {
              valMed = '';
              valMed2 = '';
              txtMed = '';
              txtMed2 = '';
          }


          });

          function nomeForma(forma) {
            switch (forma) {
              case "UOV":
                forma = "agendado";
                break;
              case "UOV_O":
                forma = "agendado";
                break;
              case "UCA":
                forma = "agendado";
                break;
              case "TE":
                forma = "transferencia";
                break;
              case "PD":
                forma = "portador";
                break;
              case "EN":
                forma = "enem";
                break;
              case "PA":
                forma = "agendado";
                break;
              default:
            }
            return forma;
          }

          function nomeFormaEmail(forma) {
            switch (forma) {
              case "UOV":
                forma = "Vestibular Presencial";
                break;
              case "UOV_O":
                forma = "Vestibular Online";
                break;
              case "UCA":
                forma = "Vestibular Online";
                break;
              case "TE":
                forma = "transferência";
                break;
              case "PD":
                forma = "segunda graduação";
                break;
              case "EN":
                forma = "ENEM";
                break;
              case "PA":
                forma = "vestibular agendado";
                break;
              default:
            }
            return forma;
          }

          //HERE 15/12/2021
          fraseEnem = '<p>*Atenção: Oferta válida exclusivamente para colaboradores de empresas conveniadas para o mesmo dia apenas para novos alunos, para o curso, o campus, o turno e a forma de ingresso aqui selecionadas. Esta consulta foi gerda hoje, dia  ' + dataExtenso + ' . Válido para todo curso mediante a manutenção do coeficiente de rendimento acadêmcio (CR) igual ou superior a 6. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Se tiver dúvidas, mande um <a href="https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=" >WhatsApp</a> ou ligue para 21 2574-8888.</p>';

          function txtLegalCupom() {
            fraseEnem = '<p>Os valores informados no simulador têm validade apenas no momento da consulta e podem ser alterados sem aviso prévio. A oferta é válida exclusivamente para novos alunos que efetivarem o pagamento no mesmo dia ou, para boletos, até o vencimento. O cupom adicional, se disponível, é válido exclusivamente para matrículas realizadas na data da consulta e não é cumulativo com outros cupons ou benefícios promocionais. Consulte as condições e demais informações em uva.br/regulamentos. Esta consulta foi gerada em ' + dataExtenso + ' <br><br>Os valores poderão variar conforme previsão legal sobre reajuste de mensalidades escolares (Lei nº 9.870/99). Os descontos dos cursos de graduação da UVA não se aplicam ao curso de Medicina.'
          }
            
            
if ( $('#curso option:selected').html() == 'MEDICINA' ) {

  link2 = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString;
            fraseEnem = "Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.";
            

            if($('#forma option:selected').val() == 'TE'){
              var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até dia 25/01, você terá um desconto exclusivo: </p>';
          }


          }else{
            link2 = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString;
          }
          

          if( $('#campus option:selected').val() == '10064' && $('#modal option:selected').val() == 'MIX' ){
            fraseEnem = '<p><b>Atenção! As aulas práticas deste curso serão realizadas nos Campi da UVA. Consulte as disponibilidades no site.</b></p><br />' + fraseEnem;
          }

          if( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && $('#forma option:selected').val() == 'EN' ) {
            fraseEnem = "Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
            }

          if ( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && ( $('#forma option:selected').val() == 'UOV_O' || $('#forma option:selected').val() == 'UOV' ) ) {
            fraseEnem = "Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
          }

          if ( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && $('#forma option:selected').val() == 'TE' ) {
            fraseEnem = "Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
            var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até dia 25/01, você terá um desconto exclusivo: </p>';
          }

          if ( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && $('#forma option:selected').val() == 'PD' ) {
            fraseEnem = "Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552139246060&text=&source=&data=' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
            var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até dia 25/01, você terá um desconto exclusivo: </p>';
          }
          

          if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'ADMINISTRAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10068' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10036' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10079' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10061' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10022' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10067' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10080' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'AGRONEGÓCIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'ANÁLISE E DESENVOLVIMENTO DE SISTEMAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'ARTES VISUAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10068' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10061' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10055' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10022' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10029' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10015' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10083' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10080' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10060' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10027' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10081' && $('#curso option:selected').html() == 'CIÊNCIAS BIOLÓGICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'CIÊNCIAS CONTÁBEIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'CIÊNCIAS ECONÔMICAS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'CIÊNCIAS SOCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'COMÉRCIO EXTERIOR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10068' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10036' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10079' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10061' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10022' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10067' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10080' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'EDUCAÇÃO ESPECIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'FILOSOFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GEOGRAFIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO COMERCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO DA PRODUÇÃO INDUSTRIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO DA QUALIDADE' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO DA TECNOLOGIA DA INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO DE RECURSOS HUMANOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO FINANCEIRA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO HOSPITALAR' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'GESTÃO PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'HISTÓRIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'HISTÓRIA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'INVESTIGAÇÃO FORENSE E PERÍCIA CRIMINAL ' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS E INGLÊS PARA LICENCIADOS EM LÍNGUA PORTUGUESA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA - SEGUNDA LICENCIATURA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LETRAS - PORTUGUÊS LITERATURA PARA LICENCIADOS EM PORTUGUÊS E INGLÊS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'LOGÍSTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'MARKETING' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'MARKETING DIGITAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'MATEMÁTICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10068' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10036' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10079' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10008' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10014' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10061' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10055' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10022' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10059' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10063' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10064' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10039' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10029' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10015' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10083' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10082' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10067' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10080' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10060' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10027' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10081' && $('#curso option:selected').html() == 'NEGÓCIOS IMOBILIÁRIOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'PEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10068' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10036' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10079' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10061' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10055' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10022' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10029' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10015' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10083' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10052' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10067' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10060' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10060' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10027' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10081' && $('#curso option:selected').html() == 'PEDAGOGIA PARA LICENCIADOS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'PROCESSOS GERENCIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'PSICOPEDAGOGIA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'SEGURANÇA NO TRABALHO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'SEGURANÇA PÚBLICA' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'SERVIÇO SOCIAL' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'SERVIÇOS JURÍDICOS CARTORÁRIOS E NOTARIAIS' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10037' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10018' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10054' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10012' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10048' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10007' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10043' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10024' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10077' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10074' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10033' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10035' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10075' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }
if( $('#campus option:selected').val() == '10051' && $('#curso option:selected').html() == 'SISTEMAS DE INFORMAÇÃO' ){ fraseEnem = '<p><b>Essa combinação de campus, curso, turno e forma de ingresso não é elegível a desconto adicional de convênio, pois está com preço mínimo promocional por tempo limitado. Só será elegível novamente ao desconto quando a promoção expirar.</b></p><br />' + fraseEnem; }

            

if ( $('#curso option:selected').html() == 'MEDICINA' ) {
  //fraseEnem = "*Atenção: A Oferta só é válida para os candidatos classificados e que efetuarem sua matrícula no curso de Medicina até 02/08/2023. Válido para todo curso mediante a manutenção do coeficiente de rendimento acadêmico (CR) igual ou superior a 6. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888";

  if($('#forma option:selected').val() == 'TE'){
      var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até dia 25/01, você terá um desconto exclusivo: </p>';
  }


}
  
function dataAtualFormatada2(){

  var hoje = new Date();
  var data = new Date(hoje.getTime());
  data.setDate(hoje.getDate() +0);

  //var data = new Date(),
  dia  = data.getDate().toString(),
  diaF = (dia.length == 1) ? '0'+dia : dia,
  mes  = (data.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
  mesF = (mes.length == 1) ? '0'+mes : mes,
  anoF = data.getFullYear();
  return diaF+"/"+mesF+"/"+anoF;
}  
  
if( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && $('#forma option:selected').val() == 'EN' ) {
  fraseEnem = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
  }

if ( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && ( $('#forma option:selected').val() == 'UOV_O' || $('#forma option:selected').val() == 'UOV' ) ) {
  fraseEnem = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
}

if ( $('#form-desconto > div.simulator__form-flex > div:nth-child(5) > span > span.selection > span > span.select2-selection__rendered').html() == 'MEDICINA' && ($('#forma option:selected').val() == 'TE' || $('#forma option:selected').val() == 'PD' )) {
  fraseEnem = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.<br><br>O curso de Medicina não possui desconto de convênio superior ao que seja estabelecido pela UVA sem convênio. O mesmo vale para cursos que já estejam sendo oferecidos sem convênio por valor inferior ou igual a R$ 123,00 (cento e vinte três reais), por tratarem-se de preços promocionais mínimos e por tempo limitado.";
  //var frase1 ='<p>Se você for classificado para estudar Medicina na UVA e se matricular até dia 25/01, você terá um desconto exclusivo: </p>';
}



          $("#desconto").html(resultado);
          $("#desconto").append('<div id="cupomtxt"></div>');
          // A consulta de cupom e opcional; nao interromper lead ou desconto se o script nao estiver carregado.
          if (typeof window.buscaCupom === 'function') {
            window.buscaCupom();
          } else {
            console.warn('[Simulador convenio] Cupom indisponivel; prosseguindo com a simulacao.');
          }
          $(".aviso").html(fraseEnem);
          // los parametros usaban la variable link sin el dos el 2 pertnece a la nueva funcion
          $("#simu-inscricao").attr('href', link2);


var cursol = $('#curso').val();
          var splitCursol = cursol.split(";");
          var idCRMl = splitCursol[0];
          idCRMl = idCRMl.replace('_', '.');
    
          //LINKS - CURSOS
          linksCursos = [];
          linksCursos[210001] = 'https://www.uva.br/cursos/graduacao-em-administracao/';
          linksCursos[210022] = 'https://www.uva.br/cursos/graduacao-em-analise-e-desenvolvimento-de-sistemas-a-distancia/';
          linksCursos[210005] = 'https://www.uva.br/cursos/graduacao-em-ciencias-contabeis/';
          linksCursos[210015] = 'https://www.uva.br/cursos/graduacao-em-ciencias-economicas/';
          linksCursos[210016] = 'https://www.uva.br/cursos/graduacao-em-engenharia-de-producao/';
          linksCursos[210010] = 'https://www.uva.br/cursos/graduacao-em-gestao-ambiental-a-distancia/';
          linksCursos[210024] = 'https://www.uva.br/cursos/graduacao-em-gestao-comercial-a-distancia/';
          linksCursos[210025] = 'https://www.uva.br/cursos/graduacao-em-gestao-da-tecnologia-da-informacao-a-distancia/';
          linksCursos[210003] = 'https://www.uva.br/cursos/graduacao-em-gestao-de-recursos-humanos/';
          linksCursos[210007] = 'https://www.uva.br/cursos/graduacao-em-gestao-financeira-a-distancia/';
          linksCursos[210013] = 'https://www.uva.br/cursos/graduacao-em-historia/';
          linksCursos[210038] = 'https://www.uva.br/cursos/graduacao-em-historia-segunda-licenciatura-a-distancia/';
          linksCursos[210011] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-ingles/';
          linksCursos[210036] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-e-ingles-segunda-licenciatura-a-distancia/';
          linksCursos[210040] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-e-ingles-para-licenciados-em-portugues-e-literatura-a-distancia/';
          linksCursos[210012] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-literaturas/';
          linksCursos[210037] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-literatura-segunda-licenciatura-a-distancia/';
          linksCursos[210039] = 'https://www.uva.br/cursos/graduacao-em-letras-portugues-literatura-para-licenciados-em-portugues-e-ingles-a-distancia/';
          linksCursos[210006] = 'https://www.uva.br/cursos/graduacao-em-logistica-a-distancia/';
          linksCursos[210008] = 'https://www.uva.br/cursos/graduacao-em-marketing/';
          linksCursos[210002] = 'https://www.uva.br/cursos/graduacao-em-pedagogia-licenciatura/';
          linksCursos[210035] = 'https://www.uva.br/cursos/graduacao-em-pedagogia-para-licenciados-a-distancia/';
          linksCursos[210004] = 'https://www.uva.br/cursos/graduacao-em-processos-gerenciais-a-distancia/';
          linksCursos[210018] = 'https://www.uva.br/cursos/graduacao-em-sistemas-de-informaca/';
          linksCursos[210049] = 'https://www.uva.br/cursos/graduacao-em-agronegocios-a-distancia/';
          linksCursos[210041] = 'https://www.uva.br/cursos/graduacao-em-artes-visuais-a-distancia/';
          linksCursos[210048] = 'https://www.uva.br/cursos/graduacao-em-ciencias-biologicas-licenciatura/';
          linksCursos[210044] = 'https://www.uva.br/cursos/graduacao-em-ciencias-sociais-a-distancia/';
          linksCursos[210026] = 'https://www.uva.br/cursos/graduacao-em-comercio-exterior-a-distancia/';
          linksCursos[210045] = 'https://www.uva.br/cursos/graduacao-em-educacao-especial-a-distancia/';
          linksCursos[210019] = 'https://www.uva.br/cursos/graduacao-em-filosofia-a-distancia/';
          linksCursos[210020] = 'https://www.uva.br/cursos/graduacao-em-geografia-licenciatura/';
          linksCursos[210028] = 'https://www.uva.br/cursos/graduacao-em-gestao-da-producao-industrial-a-distancia/';
          linksCursos[210023] = 'https://www.uva.br/cursos/graduacao-em-gestao-de-qualidade-a-distancia/';
          linksCursos[210050] = 'https://www.uva.br/cursos/graduacao-em-gestao-hospitalar-a-distancia/';
          linksCursos[210014] = 'https://www.uva.br/cursos/graduacao-em-gestao-publica-a-distancia/';
          linksCursos[410001] = 'https://www.uva.br/cursos/graduacao-em-administracao/';
          linksCursos[410002] = 'https://www.uva.br/cursos/graduacao-em-arquitetura-e-urbanismo/';
          linksCursos[410005] = 'https://www.uva.br/cursos/graduacao-em-ciencias-biologicas/';
          linksCursos[410003] = 'https://www.uva.br/cursos/graduacao-em-biomedicina/';
          linksCursos[410004] = 'https://www.uva.br/cursos/graduacao-em-ciencias-da-computacao/';
          linksCursos[410007] = 'https://www.uva.br/cursos/graduacao-em-ciencias-contabeis/';
          linksCursos[410009] = 'https://www.uva.br/cursos/graduacao-em-publicidade-e-propaganda/';
          linksCursos[410013] = 'https://www.uva.br/cursos/graduacao-em-direito/';
          linksCursos[410014] = 'https://www.uva.br/cursos/graduacao-em-educacao-fisica-bacharelado/';
          linksCursos[410016] = 'https://www.uva.br/cursos/graduacao-em-enfermagem/';
          linksCursos[410018] = 'https://www.uva.br/cursos/graduacao-em-engenharia-civil/';
          linksCursos[410019] = 'https://www.uva.br/cursos/graduacao-em-engenharia-da-computacao/';
          linksCursos[410020] = 'https://www.uva.br/cursos/graduacao-em-engenharia-de-producao/';
          linksCursos[410023] = 'https://www.uva.br/cursos/graduacao-em-fisioterapia/';
          linksCursos[410024] = 'https://www.uva.br/cursos/graduacao-em-fonoaudiologia/';
          linksCursos[410027] = 'https://www.uva.br/cursos/graduacao-em-historia/';
          linksCursos[410029] = 'https://www.uva.br/cursos/graduacao-em-jornalismo/';
          linksCursos[410034] = 'https://www.uva.br/cursos/graduacao-em-nutricao/';
          linksCursos[410035] = 'https://www.uva.br/cursos/graduacao-em-odontologia/';
          linksCursos[410036] = 'https://www.uva.br/cursos/graduacao-em-pedagogia-licenciatura/';
          linksCursos[410037] = 'https://www.uva.br/cursos/graduacao-em-psicologia/';
          linksCursos[410038] = 'https://www.uva.br/cursos/graduacao-em-relacoes-internacionais/';
          linksCursos[410039] = 'https://www.uva.br/cursos/graduacao-em-sistemas-de-informaca/';
          linksCursos[410008] = 'https://www.uva.br/cursos/graduacao-em-cinema-e-audiovisual/';
          linksCursos[410010] = 'https://www.uva.br/cursos/graduacao-em-design-de-animacao/';
          linksCursos[410011] = 'https://www.uva.br/cursos/graduacao-em-design-de-interiores/';
          linksCursos[410012] = 'https://www.uva.br/cursos/graduacao-em-design-grafico/';
          linksCursos[410040] = 'https://www.uva.br/cursos/graduacao-em-design-de-moda/';
          linksCursos[410033] = 'https://www.uva.br/cursos/graduacao-em-medicina-veterinaria/';
          linksCursos[110010] = 'https://www.uva.br/cursos/graduacao-em-engenharia-civil/';
          linksCursos[110011] = 'https://www.uva.br/cursos/graduacao-em-engenharia-eletrica/';
          linksCursos[110001] = 'https://www.uva.br/cursos/graduacao-em-educacao-fisica-bacharelado/';
          linksCursos[110012] = 'https://www.uva.br/cursos/graduacao-em-fisioterapia/';
          linksCursos[210042] = 'https://www.uva.br/cursos/graduacao-em-investigacao-forense-e-pericia-criminal-a-distancia/';
          linksCursos[210051] = 'https://www.uva.br/cursos/graduacao-em-marketing-digital-a-distancia/';
          linksCursos[210046] = 'https://www.uva.br/cursos/graduacao-em-matematica-a-distancia/';
          linksCursos[210009] = 'https://www.uva.br/cursos/graduacao-em-negocios-imobiliarios-a-distancia/';
          linksCursos[210047] = 'https://www.uva.br/cursos/graduacao-em-psicopedagogia-a-distancia/';
          linksCursos[210027] = 'https://www.uva.br/cursos/graduacao-em-seguranca-do-trabalho-a-distancia/';
          linksCursos[210033] = 'https://www.uva.br/cursos/graduacao-em-servico-social-a-distancia/';
          linksCursos[210043] = 'https://www.uva.br/cursos/graduacao-em-servicos-juridicos-cartorarios-a-distancia/';
          linksCursos[110018] = 'https://www.uva.br/cursos/graduacao-em-biomedicina/';
          linksCursos[110019] = 'https://www.uva.br/cursos/graduacao-em-nutricao/';
          linksCursos[110013] = 'https://www.uva.br/cursos/graduacao-em-engenharia-mecanica/';
          linksCursos[110016] = 'https://www.uva.br/cursos/graduacao-em-medicina-veterinaria/';
          linksCursos[110014] = 'https://www.uva.br/cursos/graduacao-em-engenharia-da-computacao/';
          linksCursos[110020] = 'https://www.uva.br/cursos/graduacao-em-arquitetura-e-urbanismo/';
          linksCursos[210021] = 'https://www.uva.br/cursos/graduacao-em-seguranca-publica-a-distancia/';
          linksCursos[810001] = 'https://www.uva.br/medicina/';
          
          setInterval(function () {
            if( linksCursos[idCRMl] ){
              $('#simu-inscricao').attr('href',linksCursos[idCRMl]);
            }
          }, 1000);
          var paramsString = window.location.search.substring(1);
            link2 = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString;


          $("#tipoOp").attr('value', link2);
        }).fail(function (jqXHR, textStatus, errorThrown) {
          console.error('[Simulador convenios] Falha ao consultar o desconto', {
            idCurso: idCurso,
            statusHTTP: jqXHR.status,
            status: textStatus,
            erro: errorThrown
          });
          $('#desconto').attr('role', 'alert').text('Não foi possível carregar os valores da simulação. Tente novamente mais tarde.');
        });
      }
    } else {
      alert("Favor preencher todos os dados corretamente.");
    }
  }});
});
/*  setInterval(function() {
    if ($('#simu-inscricao').attr('href') === 'https://www.uva.br/medicina/' && $('#forma option:selected').val() == 'EN' || $('#forma option:selected').val() == 'UOV' || $('#forma option:selected').val() == 'UOV_O') {
        //console.log('é med');
        $('#resultado > div > div > div.box-resultado > div.box-formulario-child > div.botaoenviar2 > a').attr('href', "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString);
    }
    if ($('#simu-inscricao').attr('href') === 'https://www.uva.br/medicina/' && $('#forma option:selected').val() == 'TE' || $('#forma option:selected').val() == 'PD') {
      //console.log('é med');
      $('#resultado > div > div > div.box-resultado > div.box-formulario-child > div.botaoenviar2 > a').attr('href', "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString);
  }
}, 1000);

$(document).ready(function() {
  $('#resultado > div > div > div.box-resultado > div.box-formulario-child > div.botaoenviar2 > a').on('click', function() {
      

      if ( $('#curso option:selected').html() == 'MEDICINA' && $('#forma option:selected').val() == 'EN' || $('#forma option:selected').val() == 'UOV_O' || $('#forma option:selected').val() == 'UOV') {
  
          window.location.href = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString; //medicina link aqui
          //$('#resultado > div > div > div.box-resultado > div:nth-child(3) > div:nth-child(1) > a').attr('href', 'https://www.uva.br/medicina');
      }else{
          window.location.href = 'https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B';
      }
      if ( $('#curso option:selected').html() == 'MEDICINA' && $('#forma option:selected').val() == 'TE' || $('#forma option:selected').val() == 'PD') {

          window.location.href = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + $('#forma option:selected').val() + 'origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString; //medicina link aqui
      // $('#resultado > div > div > div.box-resultado > div:nth-child(3) > div:nth-child(1) > a').attr('href', 'https://www.uva.br/medicina');
      }else{
          window.location.href = 'https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B';
      }
      //$("").attr('href', link2);
  });
});*/

$(document).ready(function () {
  const $link = $('#resultado > div > div > div.box-resultado > div.box-formulario-child > div.botaoenviar2 > a');

  function updateInscricaoUrl() {
      const curso = $('#curso option:selected').html();
      const forma = $('#forma option:selected').val();
      const paramsString = window.location.search.substring(1);
      const isMedicina = curso === 'MEDICINA';
      const formasMedicina = ['EN', 'UOV_O', 'UOV', 'TE', 'PD', 'CI'];

      let finalUrl = '#'; // default

      if (isMedicina && formasMedicina.includes(forma)) {
          finalUrl = "/faca-sua-inscricao/?curso=" + $('#curso option:selected').val() + forma;
      } else {
          if (forma === 'RI') {
              finalUrl = 'https://www.uva.br/faca-sua-inscricao/?' + paramsString;
          } else {
              finalUrl = 'https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Simulador%20B2B&' + paramsString;
          }
      }

      $link.attr('href', finalUrl);
  }

  // Update on form change
  $('#curso, #forma').on('change', updateInscricaoUrl);

  // Also update when hovering or focusing (lazy update)
  $link.on('mouseenter focus', updateInscricaoUrl);

  // Optional: fallback for left-click (in case href was not ready)
  $link.on('click', function (e) {
      if ($link.attr('href') === '#') {
          e.preventDefault();
          updateInscricaoUrl();
          window.location.href = $link.attr('href');
      }
  });
});