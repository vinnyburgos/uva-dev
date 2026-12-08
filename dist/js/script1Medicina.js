$(document).ready(function() {
  // BASES
  var json_base = WPURLS.urlTheme + "/simulador/convenio/base/tabela.php";
  var json_consulta = WPURLS.urlTheme + "/simulador/convenio/base/consulta.php";
  console.log(json_base);
  // JAVASCRIPT DE CONTEÚDO
  $("#turno").change(function() {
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
          }, function(j) {
              //console.log(objCurso);
              var objCurso = j;
              var options = "<option value=''>" + $('#curso').children('option:first-child').text() + "</option>";
              $.each(objCurso, function(i, e) {
                  options += '<option value="' + e.idsistema + ";" + e.curso + ";" + e.tipoOp + ";" + e.id + '">' + e.curso + '</option>';
              });
              $('#curso').html(options);
          });
      }
  });
  // DESCUBRA
  $("#descubra").click(function() {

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

      /* MEDICINA */
      var nome = $('#nome').val();
      var cpf = $('#cpf').val();
      var email = $("#email").val();
      var cel = $('#celular').val();
      forma = $('#forma').val();


      if (nome != "" && cpf != "" && email != "" && cel != "" && forma ) {

          console.log('aehooooooo');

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


          console.log("idCRM: " + idCRM + " Nome: " + nomeCurso + " Tipo: " + tipoOp + " IdCurso: " + idCurso);


          var campus = $('#campus').val();
          var forma = $('#forma').val();
          var campanha = $('#campanha').val();
          var tipoCampanha = $('#tipoCampanha').val();
          var turno = $('#turno').val();
          var origem = $('#origem').val();
          // DADOS LEADS
          var nome = $('#nome').val();
          var cpf = $('#cpf').val();
          var email = $("#email").val();
          var cel = $('#celular').val();
          var empresa = $('#empresa').val();
            //UTM
            url_string = window.location.href;
            url = new URL(url_string);

            landingSource = url.searchParams.get("utm_source");
            landingMedium = url.searchParams.get("utm_medium");
            landingTerm = url.searchParams.get("utm_term");
            landingContent = url.searchParams.get("utm_content");
            landingIP = url.searchParams.get("utm_campaign");

          //alert(forma);

          //INFO DE enem
          if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {

              //fraseEnem = "<p>A graduação é paga em 6 parcelas com vencimentos de julho a dezembro. Para evitar o acúmulo de mensalidades vencidas você pode optar pelo plano de pagamento em 4 parcelas, com vencimentos de setembro a dezembro. A alteração do plano de pagamento não altera o valor total do período letivo. Solicite pelo chat do nosso site, pelo <a target='_blank' href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a>, pelo telefone (21) 2574-8888, ou compareça à Central de Admissão do Campus. Atenção: o desconto será válido apenas para o campus, o curso, o turno e a forma de ingresso selecionados no simulador. Para manter o desconto ao longo do curso o CR (Coeficiente de Rendimento Acadêmico) deverá ser igual ou superior a 6.</p>";
              //FRASE ANTES 04/03 fraseEnem = "<p><strong>Atenção:</strong> *Isenção concedida após o pagamento da primeira mensalidade do plano de pagamento da semestralidade em 6 mensalidades. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>";
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6 e comprove semestralmente vínculo com a empresa conveniada. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

              if (campus == "298") {
                  fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";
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
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast2) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast3) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast4) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }
              }
          } else if (modal == "virtual" && forma == "EN") {
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
          }else if (modal == "virtual" && forma == "CI") {
            fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
        }
           else if (modal == "virtual" && tipo == "pos") {
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, ligue para 21 2018-1231. <b>Desconto válido somente para novos alunos.</b></p>";
          } else if (tipo == "grad" && (forma == "TE" || forma == "PD") && modal == "presencial") {
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Se preferir, você poderá pagar o valor total do semestre letivo em 4 parcelas de março a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";

              if (campus == "298") {
                  fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus.</p>";
                  fraseEnem = fraseEnem + "<p style='margin-top: -10px;color: #E60073; font-weight: bold; text-decoration: underline;'>As aulas de graduação presencial do campus Botafogo começam no segundo semestre.</p>";
              }

              //cabo frio
              if (campus == "4") {
                  fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Se preferir, você poderá pagar o valor total do semestre letivo em 4 parcelas de março a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";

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
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast2) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast3) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast4) > -1) {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

                  if (str.indexOf(ast5) > -1 && $('#turno').val() == "3") {
                      //console.log('foi regra hahaha');
                      fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 4 parcelas de março a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                  }

              }

          } else {
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
          }

          //REGRA GEAD GERAL ----------------------------- here2
          if (modal == "virtual" && tipo == "grad") {
              fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, unidade e a forma de ingresso selecionados no simulador. Desconto da 3ª mensalidade em diante será renovado semestralmente até o final de curso para o aluno que mantiver o Coeficiente de Rendimento (CR) igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>";
          }



          /* MEDICINA DISPAROS */
          forma = $('#forma').val();
            if (nome != "" && cpf != "" && email != "" && cel != "" && forma ) {

            $("#simulador-simule").hide(5);
            $("#resultado").show(5);

            // GA
            function enviarAnalytics() {

                console.log("modalidade: " + "presencial");
                console.log("nomeCurso: " + "medicina");
                console.log("formacao: " + "graduacao");
                console.log("ingresso: " + "ENEM-simulador");

                dataLayer.push({
                    "event": "DATA_SEND",
                    "modalidad": "presencial",
                    "programa": "medicina",
                    "type": "graduacao",
                    "ingresso": "ENEM" + "-simuladorMedicina"
                });

            }
            enviarAnalytics();


            // Dynamics
            var dados = 
              + 'campanha=' + 'CCCC' 
              + '&landingSource=' + landingSource 
              + '&landingMedium=' + landingMedium 
              + '&landingTerm=' + landingTerm 
              + '&landingContent=' + landingContent 
              + '&landingIP=' + landingIP 
              + '&tipo=' + 'grad' 
              + '&modal=' + 'presencial' 
              + '&tipoOp=' + 'PRE-BAC' 
              + '&turno=' + 'integral' 
              + '&campus=' + '321' 
              + '&curso=' + '01.10076' 
              + '&origem='+ 'OLBR-5668' 
              + '&forma=' + 'ENEM' 
              + '&nome=' + nome 
              + '&email=' + email 
              + '&cpf=' + cpf 
              + '&celular=' + cel
            ;
            console.log(dados);
            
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

            var hutk = getCookie("hubspotutk");
  
              // Hubspot
              var dadosHub = 
                + '999=' + "999"
                + '&landing=' + "UVA | Site | Pagina Medicina"
                + '&ies=' + "UVA"
                + '&campanha=' + 'CCCC'
                + '&landingSource=' + landingSource 
                + '&landingMedium=' + landingMedium 
                + '&landingTerm=' + landingTerm 
                + '&landingContent=' + landingContent 
                + '&utmContent=' + landingContent
                + '&tipo=' + 'grad' 
                + '&modal=' + 'presencial' 
                + '&tipoOp=' + 'PRE-BAC' 
                + '&turno=' + 'integral' 
                + '&campus=' + '321' 
                + '&curso=' + 'Medicina' 
                + '&origem='+ 'OLBR-5668' 
                + '&forma=' + forma 
                + '&nome=' + nome 
                + '&email=' + email 
                + '&cpf=' + cpf 
                + '&celular=' + cel
                + '&hutk=' + hutk
                + '&url_request=' + encodeURIComponent(window.location.href)
              ;
  
              $.ajax({
                  type: "POST",
                async: false,
                  url: "https://recursoslab.com/API/Hubspot/contact.php",
                  data: dadosHub
              });
  
  
              // BANCO INTERNO
              var dadosInternos =
                + '999=' + "999"
                + '&landing=' + "UVA | Site | Pagina Medicina"
                + '&ies=' + "UVA"
                + '&campanha=' + campanha
                + '&utmSource=' + landingSource
                + '&utmMedium=' + landingMedium
                + '&utmTerm=' + landingTerm
                + '&utmContent=' + landingContent
                + '&tipo=' + 'grad' 
                + '&modal=' + 'presencial' 
                + '&tipoOp=' + 'PRE-BAC' 
                + '&turno=' + 'integral' 
                + '&campus=' + '321' 
                + '&curso=' + 'Medicina' 
                + '&origem='+ 'OLBR-5668' 
                + '&forma=' + forma
                + '&nome=' + nome
                + '&email=' + email
                + '&cpf=' + cpf
                + '&celular=' + cel
                + '&hutk=' + hutk
                + '&url=' + encodeURIComponent(window.location.href)
              ;
  
              $.ajax({
                  type: "POST",
                  async: true,
                  url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                  data: dadosInternos,
                  success: function(data) {
                    console.log(data);
                  }
              });



           /* if ( forma == 'EN' ){
                  $('#novoLegal').html('E garanta ainda mais 5% de desconto, se a sua nota média do ENEM estiver acima de 700 pontos (nota média incluindo a redação).');
                  $('#legal_med').html("Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um WhatsApp ou ligue para 21 2574-8888.");
                }
                if ( forma == 'UOV' ){
                  $('#novoLegal').html('Se você se classificar entre os 3 primeiros colocados do vestibular, seu desconto será de 15% sobre o valor bruto + 5% para pagamentos realizados até o dia do vencimento do boleto.');
                  $('#legal_med').html("Ofertas válidas apenas para novos alunos matriculados em 2025.1. O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um WhatsApp ou ligue para 21 2574-8888.");
                }
                if ( forma == 'TE' || forma == 'PD' ){
                    $('#legal_med').html("Se a sua média do Enem (incluindo redação) for igual ou maior que 700, você terá desconto de 15% nas mensalidades não cumulativo com outros descontos.  *Atenção: A Oferta só é válida para os candidatos classificados e que efetuarem sua matrícula no curso de Medicina até o último dia previsto no calendário do edital atual. Válido para todo curso mediante a manutenção do coeficiente de rendimento acadêmico (CR) igual ou superior a 6. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Se tiver dúvidas, mande um WhatsApp ou ligue para 21 2574-8888.");
                  }*/
                
                pagBoletoTE = '';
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

          if (forma == 'UOV_O' || forma == 'UOV') {
                      legalText = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.";
                      inscricaoHref = 'http://econ.rio.br/uva26-2';
                      pagBoletoTE = '';
                    }
                    if ( forma == 'EN') {
                      legalText = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.";
                      inscricaoHref = 'http://econ.rio.br/uva26-2';
                      pagBoletoTE = 'E garanta ainda mais 5% de desconto, se a sua nota média do ENEM estiver acima de 700 pontos (nota média incluindo a redação).';
                    }
                    if (forma == 'TE' || forma == 'PD') {
                      legalText = "Oferta válida apenas para o dia em que a simulação for realizada, sendo exclusiva para novos alunos que concluírem a matrícula nesta mesma data. Esta consulta foi gerada dia " + dataAtualFormatada2() + ". O valor considera o desconto adicional para pagamento das mensalidades em dia. Confira as condições completas no edital em uva.br/medicina. O valor pode variar de acordo com a inflação de custos prevista na lei de reajuste de mensalidades (L9870 de 1999). Os descontos dos demais cursos de graduação da UVA não se aplicam ao curso de Medicina. Se tiver dúvidas, mande um <a href='https://api.whatsapp.com/send?phone=552139246060&text=Ol%C3%A1,%20quero%20mais%20informa%C3%A7%C3%B5es%20sobre%20medicina' >WhatsApp</a> ou ligue para 21 2574-8888.";
                      inscricaoHref = 'http://econ.rio.br/uva26-2';
                      pagBoletoTE = 'Se tiver um boletim do ENEM com nota média acima de 700 pontos (nota média incluindo a redação), você pode garantir mais 5% de desconto.';
                    }
                    $('#pagBoletoTE').html(pagBoletoTE);
                    $('#legal_med').html(legalText);
                    $('#inscricaoMed').attr('href', inscricaoHref);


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
          var formpath = "https://hmlsite.uva.br/formas-de-ingresso/?type=";
          var pathComplemento;
          var link2;
          if (tipo == "grad") {
              if (forma == "UOV") {
                  pathComplemento = "admission-online";
              }
              if (forma == "UOV_O") {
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
              $.getJSON(json_consulta, {
                  idCurso: idCurso
              }, function(j) {
                  var objConsulta = j;
                  var formaIngresso = $("#forma").val();
                  formaIngresso = nomeForma(formaIngresso);
                  // console.log(formaIngresso);
                  var valoresDesconto = "valor" + formaIngresso;
                  var resultado = "<div'>" + $('#desconto').children('option:first-child').text() + "</div>";
                  var link;
                  $.each(objConsulta, function(i, e) {
                      // PEGANDO O ID UNIVERSUS NA BASE
                      var idCurso = e['idsistema'];
                      var tempo_parcelas = e['total_parcelas'];
                      //console.log(tempo_parcelas);
                      // definindo frases
                      var frase1

                      if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
                          frase1 = '<h3>Parabéns!</h3><p>Com a sua aprovação no vestibular, você pode estudar';
                      } else if (forma == "TE") {
                          frase1 = '<h3>Parabéns!</h3><p>Você pode fazer sua transferência para a UVA e estudar';
                      } else if (forma == "EN") {
                          frase1 = '<h3>Parabéns!</h3><p>Você pode usar sua nota do Enem* e estudar ';
                      } else if (forma == "PD") {
                          frase1 = '<h3>Parabéns!</h3><p>Você pode fazer sua segunda graduação em';
                      }

                      if (tipo == "pos") {
                          frase1 = "<h3>Parabéns!</h3><p>Você pode fazer sua pós-graduação em ";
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
                                      case '1':
                                          turno = 'manhã';
                                          break;
                                      case '3':
                                          turno = "noite";
                                          break;
                                      case '4':
                                          turno = "integral";
                                      default:
                                  }
                              } else if (modal == "virtual") {
                                  switch (turno) {
                                      case '6':
                                          turno = "virtual";
                                          break;
                                      default:
                                  }
                              } else if (modal == "MIX") {
                                  switch (turno) {
                                      case '6':
                                          turno = "virtual";
                                          break;
                                      default:
                                  }
                              }
                          } else if (tipo == "pos") {
                              if (modal == "presencial" || modal == "virtual") {
                                  switch (turno) {
                                      case '4':
                                          turno = "integral";
                                          break;
                                      case '6':
                                          turno = "virtual";
                                          break;
                                      case '3':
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
                                      case '235':
                                          campus = 'UNIDADE NOVA IGUAÇU - CENTRO';
                                          break;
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
                                      case '254':
                                          campus = 'UNIDADE NOVA IGUAÇU - AUSTIN';
                                          break;
                                      case '14':
                                          campus = "UVA-Universidade Veiga de Almeida";
                                          break;
                                      case '78':
                                          campus = "UNIDADE UVA TIJUCA - RJ";
                                          break;
                                      case '79':
                                          campus = "UNIDADE UVA CABO FRIO - RJ";
                                          break;
                                      case '80':
                                          campus = "UNIDADE UVA SÃO PAULO - SP";
                                          break;
                                      case '150':
                                          campus = "UNIDADE UVA CENTRO - RJ";
                                          break;
                                      case '151':
                                          campus = "UNIDADE UVA BARRA DOWTOWN - RJ";
                                          break;
                                      case '152':
                                          campus = "CAMPUS BARRA";
                                          break;
                                      case '234':
                                          campus = "UNIDADE DUQUE DE CAXIAS - RJ";
                                          break;
                                      case '235':
                                          campus = 'UNIDADE NOVA IGUAÇU - CENTRO';
                                          break;
                                      case '236':
                                          campus = "UNIDADE SÃO GONÇALO (ZÉ GAROTO) - RJ";
                                          break;
                                      case '237':
                                          campus = "UNIDADE BAY MARKET-RJ";
                                          break;
                                      case '239':
                                          campus = "UNIDADE CAMPO GRANDE - RJ";
                                          break;
                                      case '240':
                                          campus = "UNIDADE ITABORAÍ - RJ";
                                          break;
                                      case '241':
                                          campus = "UNIDADE SANTO ANTÔNIO DE PÁDUA - RJ";
                                          break;
                                      case '242':
                                          campus = "UNIDADE MACAÉ - RJ";
                                          break;
                                      case '243':
                                          campus = "UNIDADE MARICÁ - RJ";
                                          break;
                                      case '244':
                                          campus = "UNIDADE CAMPOS DOS GOYTACAZES - RJ";
                                          break;
                                      case '245':
                                          campus = "UNIDADE ILHA DO GOVERNADOR - RJ";
                                          break;
                                      case '250':
                                          campus = "UNIDADE BELFORD ROXO - RJ";
                                          break;
                                      case '251':
                                          campus = "UNIDADE ANGRA DOS REIS - RJ";
                                          break;
                                      case '252':
                                          campus = "UNIDADE SÃO JOÃO DE MERITI - RJ";
                                          break;
                                      case '253':
                                          campus = "UNIDADE NOVA FRIBURGO - RJ";
                                          break;
                                      case '254':
                                          campus = 'UNIDADE NOVA IGUAÇU - AUSTIN';
                                          break;
                                      case '255':
                                          campus = "UNIDADE PARACAMBI - RJ";
                                          break;
                                      case '256':
                                          campus = "UNIDADE ITAGUAÍ - RJ";
                                          break;
                                      case '257':
                                          campus = "UNIDADE RESENDE - RJ";
                                          break;
                                      case '258':
                                          campus = "UNIDADE FREGUESIA/JACAREPAGUÁ - RJ";
                                          break;
                                      case '259':
                                          campus = "UNIDADE BOTAFOGO - RJ";
                                          break;
                                      case '260':
                                          campus = "UNIDADE MADUREIRA - RJ";
                                          break;
                                      case '261':
                                          campus = "UNIDADE BONSUCESSO - RJ";
                                          break;
                                      case '262':
                                          campus = "UNIDADE BANGU - RJ";
                                          break;
                                      case '263':
                                          campus = "UNIDADE REALENGO - RJ";
                                          break;
                                      case '264':
                                          campus = "UNIDADE NITERÓI - REGIÃO OCEÂNICA - RJ";
                                          break;
                                      case '265':
                                          campus = "UNIDADE VOLTA REDONDA - RJ";
                                          break;
                                      case '278':
                                          campus = "UNIDADE CENTRO - RJ";
                                          break;
                                      case '281':
                                          campus = "UNIDADE SÃO CONRADO - RJ";
                                          break;
                                      case '286':
                                          campus = "UNIDADE CENTRO II - RJ";
                                          break;
                                      case '287':
                                          campus = "UNIDADE TAQUARA - RJ";
                                          break;
                                      case '290':
                                          campus = "UNIDADE PETRÓPOLIS - RJ";
                                          break;
                                      case '292':
                                          campus = "UNIDADE SÃO GONÇALO II - RJ";
                                          break;

                                      case '302':
                                          campus = "UNIDADE SANTA CRUZ - RJ";
                                          break;

                                      case '303':
                                          campus = "UNIDADE REALENGO II - RJ";
                                          break;

                                      case '304':
                                          campus = "UNIDADE BELFORD ROXO II - RJ";
                                          break;

                                      case '305':
                                          campus = "UNIDADE CAMPOS DOS GOYTACAZES II - RJ";
                                          break;

                                      case '306':
                                          campus = "UNIDADE MACAÉ II - RJ";
                                          break;

                                      case '307':
                                          campus = "UNIDADE ANGRA DOS REIS II - RJ";
                                          break;

                                      case '308':
                                          campus = "UNIDADE BARRA MANSA - RJ";
                                          break;

                                      case '309':
                                          campus = "UNIDADE TERESÓPOLIS - RJ";
                                          break;

                                      case '310':
                                          campus = "UNIDADE MESQUITA - RJ";
                                          break;

                                      case '311':
                                          campus = "UNIDADE RIO DAS OSTRAS - RJ";
                                          break;

                                      case '85':
                                          campus = "UNIDADE BARRA";
                                          break;

                                      case '312':
                                          campus = 'UNIDADE ITABORAÍ II';
                                          break;
                                      case '313':
                                          campus = 'UNIDADE MAGÉ';
                                          break;
                                      case '314':
                                          campus = 'UNIDADE NILÓPOLIS';
                                          break;
                                      case '315':
                                          campus = 'UNIDADE NITERÓI II';
                                          break;
                                      case '316':
                                          campus = 'UNIDADE SÃO JOÃO DE MERITI II';
                                          break;
                                      case '317':
                                          campus = 'UNIDADE VOLTA REDONDA II';
                                          break;

                                      case '318':
                                          campus = 'UNIDADE RECREIO';
                                          break;
                                      case '319':
                                          campus = 'UNIDADE ALCÂNTARA';
                                          break;

                                      case '324':
                                          campus = 'UNIDADE VILAR DOS TELES';
                                          break;

                                      case '325':
                                          campus = 'UNIDADE CENTER SHOPPING';
                                          break;

                                      case '326':
                                          campus = 'UNIDADE MÉIER';
                                          break;
                                      case '329':
                                          campus = 'UNIDADE ITAGUAÍ II';
                                          break;
                                      case '330':
                                          campus = 'UNIDADE NOVA FRIBURGO II';
                                          break;
                                      case '331':
                                          campus = 'Unidade CACHAMBI - NORTE SHOPPING';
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
                                          campus = "UNIDADE Campos - RJ";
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
                                          campus = "UNIDADE UVA TIJUCA - RJ";
                                          break;
                                      case '79':
                                          campus = "UNIDADE UVA CABO FRIO - RJ";
                                          break;
                                      case '80':
                                          campus = "UNIDADE UVA SÃO PAULO - SP";
                                          break;
                                      case '150':
                                          campus = "UNIDADE UVA CENTRO - RJ";
                                          break;
                                      case '151':
                                          campus = "UNIDADE UVA BARRA DOWTOWN - RJ";
                                          break;
                                      case '152':
                                          campus = "CAMPUS BARRA";
                                          break;
                                      case '234':
                                          campus = "UNIDADE DUQUE DE CAXIAS - RJ";
                                          break;
                                      case '235':
                                          campus = 'UNIDADE NOVA IGUAÇU - CENTRO';
                                          break;
                                      case '236':
                                          campus = "UNIDADE SÃO GONÇALO (ZÉ GAROTO) - RJ";
                                          break;
                                      case '237':
                                          campus = "UNIDADE BAY MARKET-RJ";
                                          break;
                                      case '239':
                                          campus = "UNIDADE CAMPO GRANDE - RJ";
                                          break;
                                      case '240':
                                          campus = "UNIDADE ITABORAÍ - RJ";
                                          break;
                                      case '241':
                                          campus = "UNIDADE SANTO ANTÔNIO DE PÁDUA - RJ";
                                          break;
                                      case '242':
                                          campus = "UNIDADE MACAÉ - RJ";
                                          break;
                                      case '243':
                                          campus = "UNIDADE MARICÁ - RJ";
                                          break;
                                      case '244':
                                          campus = "UNIDADE CAMPOS DOS GOYTACAZES - RJ";
                                          break;
                                      case '245':
                                          campus = "UNIDADE ILHA DO GOVERNADOR - RJ";
                                          break;
                                      case '250':
                                          campus = "UNIDADE BELFORD ROXO - RJ";
                                          break;
                                      case '251':
                                          campus = "UNIDADE ANGRA DOS REIS - RJ";
                                          break;
                                      case '252':
                                          campus = "UNIDADE SÃO JOÃO DE MERITI - RJ";
                                          break;
                                      case '253':
                                          campus = "UNIDADE NOVA FRIBURGO - RJ";
                                          break;
                                      case '254':
                                          campus = 'UNIDADE NOVA IGUAÇU - AUSTIN';
                                          break;
                                      case '255':
                                          campus = "UNIDADE PARACAMBI - RJ";
                                          break;
                                      case '256':
                                          campus = "UNIDADE ITAGUAÍ - RJ";
                                          break;
                                      case '257':
                                          campus = "UNIDADE RESENDE - RJ";
                                          break;
                                      case '258':
                                          campus = "UNIDADE FREGUESIA/JACAREPAGUÁ - RJ";
                                          break;
                                      case '259':
                                          campus = "UNIDADE BOTAFOGO - RJ";
                                          break;
                                      case '260':
                                          campus = "UNIDADE MADUREIRA - RJ";
                                          break;
                                      case '261':
                                          campus = "UNIDADE BONSUCESSO - RJ";
                                          break;
                                      case '262':
                                          campus = "UNIDADE BANGU - RJ";
                                          break;
                                      case '263':
                                          campus = "UNIDADE REALENGO - RJ";
                                          break;
                                      case '264':
                                          campus = "UNIDADE NITERÓI - REGIÃO OCEÂNICA - RJ";
                                          break;
                                      case '265':
                                          campus = "UNIDADE VOLTA REDONDA - RJ";
                                          break;
                                      case '278':
                                          campus = "UNIDADE CENTRO - RJ";
                                          break;
                                      case '281':
                                          campus = "UNIDADE SÃO CONRADO - RJ";
                                          break;
                                      case '286':
                                          campus = "UNIDADE CENTRO II - RJ";
                                          break;
                                      case '287':
                                          campus = "UNIDADE TAQUARA - RJ";
                                          break;
                                      case '290':
                                          campus = "UNIDADE PETRÓPOLIS - RJ";
                                          break;
                                      case '292':
                                          campus = "UNIDADE SÃO GONÇALO II - RJ";
                                          break;

                                      case '302':
                                          campus = "UNIDADE SANTA CRUZ - RJ";
                                          break;

                                      case '303':
                                          campus = "UNIDADE REALENGO II - RJ";
                                          break;

                                      case '304':
                                          campus = "UNIDADE BELFORD ROXO II - RJ";
                                          break;

                                      case '305':
                                          campus = "UNIDADE CAMPOS DOS GOYTACAZES II - RJ";
                                          break;

                                      case '306':
                                          campus = "UNIDADE MACAÉ II - RJ";
                                          break;

                                      case '307':
                                          campus = "UNIDADE ANGRA DOS REIS II - RJ";
                                          break;

                                      case '308':
                                          campus = "UNIDADE BARRA MANSA - RJ";
                                          break;

                                      case '309':
                                          campus = "UNIDADE TERESÓPOLIS - RJ";
                                          break;

                                      case '310':
                                          campus = "UNIDADE MESQUITA - RJ";
                                          break;

                                      case '311':
                                          campus = "UNIDADE RIO DAS OSTRAS - RJ";
                                          break;

                                      case '85':
                                          campus = "CAMPUS BARRA";
                                          break;

                                      case '312':
                                          campus = 'UNIDADE ITABORAÍ II';
                                          break;
                                      case '313':
                                          campus = 'UNIDADE MAGÉ';
                                          break;
                                      case '314':
                                          campus = 'UNIDADE NILÓPOLIS';
                                          break;
                                      case '315':
                                          campus = 'UNIDADE NITERÓI II';
                                          break;
                                      case '316':
                                          campus = 'UNIDADE SÃO JOÃO DE MERITI II';
                                          break;
                                      case '317':
                                          campus = 'UNIDADE VOLTA REDONDA II';
                                          break;

                                      case '318':
                                          campus = 'UNIDADE RECREIO';
                                          break;
                                      case '319':
                                          campus = 'UNIDADE ALCÂNTARA';
                                          break;

                                      case '324':
                                          campus = 'UNIDADE VILAR DOS TELES';
                                          break;

                                      case '325':
                                          campus = 'UNIDADE CENTER SHOPPING';
                                          break;

                                      case '326':
                                          campus = 'UNIDADE MÉIER';
                                          break;
                                      case '329':
                                          campus = 'UNIDADE ITAGUAÍ II';
                                          break;
                                      case '330':
                                          campus = 'UNIDADE NOVA FRIBURGO II';
                                          break;
                                      case '331':
                                          campus = 'Unidade CACHAMBI - NORTE SHOPPING';
                                          break;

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

                      if (nomeCampus == "UNIDADE BOTAFOGO - RJ") {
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

                          // MONTAGEM FINAL DO RESULT
                          //console.log(frase2);
                          resultado = frase1 + dadosFrase + frase2

                          // envio de dados para o sendmail
                          //dadosMail = 'tipo=' + tipo + '&modal=' + modal + '&turno=' + nomeTurno + '&campus=' + nomeCampus + '&curso=' + nomeCurso + '&forma=' + formaMail + '&nome=' + nome + '&email=' + email + '&desc=' + desc1 + '&valorDesc=' + valor1 + '&desc2=' + desc2 + '&valorDesc2=' + valor2;
                      }


                      if ((forma == "UOV" || forma == "UOV_O") && modal == "presencial" || forma == "EN" && modal == "presencial") {
                          var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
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

                              if (forma == "UOV" || forma == "UOV_O" || forma == "EN" || forma ==  "CI") {
                                  //console.log('nova regra VEST')
                                  fraseEnem = '<p>*Atenção: Oferta válida até ' + dataExtenso + ' (até ' + dias + ' dias depois do cadastro). Isenção concedida apenas neste semestre letivo após o pagamento da primeira parcela do plano de pagamento do semestre letivo em 6 parcelas. Se preferir, você poderá optar pelo plano de pagamento do semestre letivo em 3 parcelas de abril a junho. O valor total do semestre letivo será o mesmo do plano de 6 parcelas e o valor do desconto em R$ equivalente à isenção será deduzido da primeira parcela do novo plano de pagamento. Ofertas válidas apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Exceto a isenção, o desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para alterar o plano de pagamento ou tirar dúvidas, use o chat do nosso site, o <a href="https://api.whatsapp.com/send?phone=552125748888&" >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>';
                              }
                              if (forma == "TE" || forma == "PD") {

                                  //console.log('nova regra TE PD')
                                  fraseEnem = '<p>*Atenção: Oferta válida até ' + dataExtenso + ' (até ' + dias + ' dias depois do cadastro). Se preferir, você poderá pagar o valor total do semestre letivo em 3 parcelas de abril a junho, solicitando na Central de Admissão do seu Campus ou pelo telefone 2574-8888. Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href="https://api.whatsapp.com/send?phone=552125748888&" >WhatsApp</a> ou ligue para 21 2574-8888. <b>Desconto válido somente para novos alunos.</b></p>';
                              }
                          }
                      }


                      //20-04-2021 ----------------- abaixo

                      //cabo frio e botafogo
                      if (campus == "4" || campus == "298") {
                          fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. O desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.</b></p>";

                          frase2 = 'com um desconto exclusivo: </p><h1 style="color: #E60073;"><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento" style="color: #E60073;padding-top: 20px;padding-bottom: 20px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>Isenção da segunda mensalidade*</h1><h1 class="txt_descuento" style="padding-bottom: 10px;"><div class="circlediv"><img src="' + WPURLS.urlTheme + '/simulador/convenio/img/icone-mais.svg" alt="icone mais"></div>' + '<strong>' + desc1 + '</strong>' + '</span><span>valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '.</span></h1>';
                          //frase2 += '<span style="text-align: left;font-size: 8pt;font-weight: bold;">**começando a pagar a partir de setembro</span>';
                      }

                      //HERE 23/07/2021
                      //TIJUCA E BARRA - GP
                      if (campus == "1" || campus == "2") {
                          fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " (até " + dias + " dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. O desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus. <b>Desconto válido somente para novos alunos.<b></p>"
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
                          console.log("foi aqui ehuehuehu");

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
                          fraseEnem = '<p>*Atenção: Oferta válida até ' + dataExtenso + ' (até ' + dias + ' dias depois do cadastro) e apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. O desconto será mantido para todo o curso desde que o aluno mantenha o CR igual ou superior a 6. Para tirar dúvidas, use o chat do nosso site, o <a href="https://api.whatsapp.com/send?phone=552125748888&" >WhatsApp</a> ou ligue para 21 2574-8888 ou compareça na Central de Admissão do campus.<b>Desconto válido somente para novos alunos.</b></p>';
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

                      i
                      /*f ($('#tipo option:selected').val() == 'pos') {
                                        forma_r = 'inscricao-pos-graduacao';
                                      } else if ($('#tipo option:selected').val() == 'exten') {
                                        forma_r = 'inscricao-extensao';
                                      }*/

                      link2 = "https://hmlsite.uva.br/formas-de-ingresso/?type=" + forma_r;

                      //  composicion de envio de mail pedro no esta en uso por uso
                      // mail = dadosMail + "&linkmail=" + formpath + path + "AnoPeriodo/" + semestre + "&idTurno=" + turno + path2 + "&idCurso=" + idCurso + "&idCampus=" + campus;
                      // // ENVIANDO PARA SENDMAIL
                      //console.log("Mail" + mail);
                      //$.ajax({
                      //  type: "POST",
                      //  url: WPURLS.urlTheme + "/simulador/convenio/mail/mailSender.php?",
                      //  data: mail
                      //});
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
                  fraseEnem = "<p>*Atenção: Oferta válida até " + dataExtenso + " apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Válido para todo curso mediante a manutenção do Coeficiente de rendimento acadêmico (CR) igual ou superior a 6. Se tiver dúvidas, mande um <a style='color: #d23172;' href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.<b>Desconto válido somente para novos alunos.</b></p>";

                  $("#desconto").html(resultado);
                  $(".aviso").html(fraseEnem);
                  // los parametros usaban la variable link sin el dos el 2 pertnece a la nueva funcion
                  $("#inscricao").attr('href', link2);
                  $("#tipoOp").attr('value', link2);
              });
          }
      } else {
          alert("Favor preencher todos os dados corretamente.");
      }
  });
});