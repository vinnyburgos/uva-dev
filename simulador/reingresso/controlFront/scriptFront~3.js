//TIPOS
matrizTipo = [];
matrizTipo['grad'] = 'Graduação';
matrizTipo['pos'] = 'Pós Graduação';

//CAMPUS
matrizCampus = [];
matrizCampus['1'] = 'Campus Tijuca';
matrizCampus['2'] = 'Campus Barra';
matrizCampus['4'] = 'Campus Cabo Frio';
matrizCampus['78'] = 'Campus Tijuca';
matrizCampus['78'] = 'Campus Tijuca';
matrizCampus['79'] = 'Campus Cabo Frio';
matrizCampus['79'] = 'Campus Cabo Frio';
matrizCampus['152'] = 'Campus Barra';
matrizCampus['152'] = 'Campus Barra';
matrizCampus['234'] = 'Unidade Duque de Caxias';
matrizCampus['235'] = 'Unidade NOVA IGUAÇU - CENTRO - RJ';
matrizCampus['239'] = 'Unidade Campo Grande';
matrizCampus['243'] = 'Unidade Maricá';
matrizCampus['245'] = 'Unidade Ilha do Governador';
matrizCampus['252'] = 'Unidade São João de Meriti';
matrizCampus['237'] = 'Unidade Bay Market';
matrizCampus['240'] = 'Unidade Itaboraí';
matrizCampus['307'] = 'Unidade Angra dos Reis II';
matrizCampus['292'] = 'Unidade São Gonçalo II';
matrizCampus['253'] = 'Unidade Nova Friburgo';
matrizCampus['308'] = 'Unidade Barra Mansa';
matrizCampus['254'] = 'Unidade NOVA IGUAÇU - AUSTIN - RJ';
matrizCampus['304'] = 'Unidade Belford Roxo II';
matrizCampus['260'] = 'Unidade Madureira';
matrizCampus['261'] = 'Unidade Bonsucesso';
matrizCampus['262'] = 'Unidade Bangu';
matrizCampus['263'] = 'Unidade Realengo';
matrizCampus['264'] = 'Unidade Niterói - Região Oceânica';
matrizCampus['286'] = 'Unidade Centro II';
matrizCampus['290'] = 'Unidade Petrópolis';
matrizCampus['298'] = 'Campus Botafogo';
matrizCampus['299'] = 'Campus Botafogo';
matrizCampus['299'] = 'Campus Botafogo';
matrizCampus['302'] = 'Unidade Santa Cruz';
matrizCampus['313'] = 'Unidade Magé';
matrizCampus['303'] = 'Unidade Realengo II';
matrizCampus['305'] = 'Unidade Campos dos Goytacazes II';
matrizCampus['310'] = 'Unidade Mesquita';
matrizCampus['314'] = 'Unidade Nilópolis';
matrizCampus['306'] = 'Unidade Macaé II';
matrizCampus['311'] = 'Unidade Rio das Ostras';
matrizCampus['312'] = 'Unidade Itaboraí II';
matrizCampus['318'] = 'Unidade Recreio';
matrizCampus['319'] = 'Unidade Alcântara';
matrizCampus['303'] = 'Unidade Realengo II';
matrizCampus['320'] = 'Campus Tijuca';
matrizCampus['321'] = 'Campus Botafogo';
matrizCampus['322'] = 'Campus Cabo Frio';
matrizCampus['324'] = 'Unidade Vilar dos Teles';
matrizCampus['323'] = 'Campus Barra';
matrizCampus['309'] = 'Unidade Teresópolis';
matrizCampus['317'] = 'Unidade Volta Redonda II';
matrizCampus['326'] = 'Unidade Méier';
matrizCampus['329'] = 'Unidade Itaguaí II';
matrizCampus['330'] = 'Unidade Nova Friburgo II';
matrizCampus['325'] = 'Unidade JACAREPAGUÁ - CENTER SHOPPING - RJ';
matrizCampus['258'] = 'Unidade JACAREPAGUÁ - FREGUESIA - RJ';
matrizCampus['315'] = 'Unidade NITERÓI - CENTRO - RJ';
matrizCampus['331'] = 'Unidade Cachambi - Norte Shopping';
matrizCampus['10080'] = 'Unidade RIO BONITO - RJ';

//TURNOS
var matrizTurno = [];
matrizTurno['1'] = 'Manhã';
matrizTurno['3'] = 'Noite';
matrizTurno['2'] = 'Tarde';
matrizTurno['4'] = 'Integral';
matrizTurno['6'] = 'Virtual';



function buscaTipo() {



    var dados = 'modal=' + $('#modal option:selected').val();
    //console.log(dados);

    // BUSCANDO DADOS VIA AJAX
    $.ajax({

        type: 'GET',
        dataType: 'text',


        url: "https://www.uva.br/wp-content/themes/uva-theme/simulador/convenio/controlFront/buscarTipo.php",
        data: dados,
        success: function(_dados) {


            //console.log(_dados);

            resultado_v = _dados.split('#');
            //console.log(resultado_v);



            resultadoPrint = "<option value=''>Tipo de Programa</option>";
            for (var i = 0; i < resultado_v.length; i++) {
                resultadoPrint += '<option value="' + resultado_v[i] + '" >' + matrizTipo[resultado_v[i]] + '</option>';
            }

            //console.log(resultadoPrint);
            $('#tipo').html(resultadoPrint);



        }
    });




}

function buscaCampus() {


    if ($('#tipo').val() != '') {

        var dados = 'modal=' + $('#modal option:selected').val();
        dados += '&tipo=' + $('#tipo  option:selected').val();
        //console.log(dados);

        // BUSCANDO DADOS VIA AJAX
        $.ajax({

            type: 'GET',
            dataType: 'text',


            url: "https://www.uva.br/wp-content/themes/uva-theme/simulador/convenio/controlFront/buscarCampus.php",
            data: dados,
            success: function(_dados) {


                //console.log(_dados);

                resultado_v = _dados.split('#');
                //console.log(resultado_v);




                resultadoPrint = "<option value=''>Campus</option>";
                for (var i = 0; i < resultado_v.length; i++) {
                    resultadoPrint += '<option value="' + resultado_v[i] + '" >' + matrizCampus[resultado_v[i]] + '</option>';
                }

                //console.log(resultadoPrint);

                if (resultado_v != '') {
                    $('#campus').html(resultadoPrint);
                };


var options = $('#campus option');
var arr = options.map(function(_, o) { return { t: $(o).text(), v: o.value }; }).get();
arr.sort(function(o1, o2) { return o1.t > o2.t ? 1 : o1.t < o2.t ? -1 : 0; });
options.each(function(i, o) {
  o.value = arr[i].v;
  $(o).text(arr[i].t);
});

//$('#campus').prepend("<option value=''>Campus</option>");
$("#campus").val($("#campus option:first").val());




            }
        });



    }
}

function sleep (time) {
  return new Promise((resolve) => setTimeout(resolve, time));
}

$(document).ready(function(){

sleep(1000).then(() => {


        var dados = 'modal=' + $('#modal').val();
        dados += '&tipo=' + $('#tipo').val();
        //console.log(dados);

        // BUSCANDO DADOS VIA AJAX
        $.ajax({

            type: 'GET',
            dataType: 'text',


            url: "https://www.uva.br/wp-content/themes/uva-theme/simulador/convenio/controlFront/buscarCampus.php",
            data: dados,
            success: function(_dados) {


                //console.log(_dados);

                resultado_v = _dados.split('#');
                //console.log(resultado_v);




                resultadoPrint = "<option value=''>Campus</option>";
                for (var i = 0; i < resultado_v.length; i++) {
                    resultadoPrint += '<option value="' + resultado_v[i] + '" >' + matrizCampus[resultado_v[i]] + '</option>';
                }

                //console.log(resultadoPrint);

                if (resultado_v != '') {
                    $('#campus').html(resultadoPrint);
                };


var options = $('#campus option');
var arr = options.map(function(_, o) { return { t: $(o).text(), v: o.value }; }).get();
arr.sort(function(o1, o2) { return o1.t > o2.t ? 1 : o1.t < o2.t ? -1 : 0; });
options.each(function(i, o) {
  o.value = arr[i].v;
  $(o).text(arr[i].t);
});

//$('#campus').prepend("<option value=''>Campus</option>");
$("#campus").val($("#campus option:first").val());




}

});

});

});


function buscaTurno() {

    if ($('#tipo').val() != '' && $('#campus').val() != '') {

        var dados = 'modal=' + $('#modal').val();
        dados += '&tipo=' + $('#tipo').val();
        dados += '&campus=' + $('#campus option:selected').val();
        //console.log(dados);

        // BUSCANDO DADOS VIA AJAX
        $.ajax({

            type: 'GET',
            dataType: 'text',


            url: "https://www.uva.br/wp-content/themes/uva-theme/simulador/convenio/controlFront/buscarTurno.php",
            data: dados,
            success: function(_dados) {


                //console.log(_dados);

                resultado_v = _dados.split('#');
                //console.log(resultado_v);

                var matrizTurno = [];
                matrizTurno['1'] = 'Manhã';
                matrizTurno['3'] = 'Noite';
                matrizTurno['2'] = 'Tarde';
                matrizTurno['4'] = 'Integral';
                matrizTurno['6'] = 'Virtual';



                resultadoPrint = "<option value=''>Turno</option>";
                for (var i = 0; i < resultado_v.length; i++) {
                    resultadoPrint += '<option value="' + resultado_v[i] + '" >' + matrizTurno[resultado_v[i]] + '</option>';
                }

                //console.log(resultadoPrint);
                if (resultado_v != '') {
                    $('#turno').html(resultadoPrint);
                };



            }
        });



    }
}


$('#curso').change(function(){
        
        var dados_curso = $('#curso option:selected').val().split(';');
        var id_curso = dados_curso[3];
      
        $.ajax({
      
          url : 'https://www.uva.br/wp-content/themes/uva-theme/simulador/convenio/control/controlFormaIngresso.php',
          type : 'GET',	
          data : {
              'idCurso' : id_curso
          },
          dataType: 'text',
          success : function(data) {    
             console.log(data);
      
      	$('#forma').find('option').remove().end().append('<option value="" class="" selected="selected">Forma de ingresso</option>');
             
      	if(data == "todas"){
      
      
      if( ( $('#modal option:selected').val() == 'presencial' || $('#modal option:selected').val() == 'virtual' ) && $('#tipo  option:selected').val() == 'pos'){
      
      $('#forma').append('<option value="PD">Portador de Diploma</option>');
      $('#forma').append('<option value="b2b">Ex Aluno UVA</option>');
      
      }else{ 
      
      		//mostra tudo
      $('#forma').append('<option value="UOV">Vestibular Presencial</option>');
      $('#forma').append('<option value="UOV_O">Vestibular Online</option>');
      $('#forma').append('<option value="TE">Transferência</option>');
      $('#forma').append('<option value="PD">Segunda Graduação</option>');
      $('#forma').append('<option value="EN">ENEM</option>');
      
      }
      	
      	//trata um por um
      	}else{
      	
      		var formas_b = data.split('#');
      		
      if(formas_b.indexOf('UOV') >= 0){
      	$('#forma').append('<option value="UOV">Vestibular Presencial</option>');
      }
      if(formas_b.indexOf('UOV_O') >= 0){
      	$('#forma').append('<option value="UOV_O">Vestibular Online</option>');
      }
      if(formas_b.indexOf('TE') >= 0){
      	$('#forma').append('<option value="TE">Transferência</option>');
      }
      if(formas_b.indexOf('PD') >= 0){
      	$('#forma').append('<option value="PD">Segunda Graduação</option>');
      }
      if(formas_b.indexOf('EN') >= 0){
      	$('#forma').append('<option value="EN">ENEM</option>');
      }
      
      	}
      	
      
          }
      
        });
        
      });
      
      $('#turno').change(function(){
      	$('#forma').find('option').remove().end().append('<option value="" class="" selected="selected">Forma de ingresso</option>');
      
      });

      
      
      function resetaa(){
      
      
      modal_2 = $('#modal option:selected').val();
      
      
      if($('#curso option:selected').val()){
      
      
      //TIPO
$('#tipo')
          .find('option')
          .remove()
          .end()
          .append('<option>Campus</option>')
          .val('')
      ;
      	$('#tipo').prop("selectedIndex", 0);
	
      
      
      //CAMPUS
      	$('#campus')
          .find('option')
          .remove()
          .end()
          .append('<option>Campus</option>')
          .val('')
      ;
      $('#campus').prop("selectedIndex", 0);

      
      
      //TURNO
      $('#turno')
          .find('option')
          .remove()
          .end()
          .append('<option>Turno</option>')
          .val('')
      ;
      $('#turno').prop("selectedIndex", 0);

      
      //CURSO
      
      $('#curso')
          .find('option')
          .remove()
          .end()
          .append('<option>Curso de Interesse</option>')
          .val('')
      ;
      $('#curso').prop("selectedIndex", 0);
      
      

      //FORMA DE INGRESSO
      
      $('#forma')
          .find('option')
          .remove()
          .end()
          .append('<option>Forma de Ingresso</option>')
          .val('')
      ;
      $('#forma').prop("selectedIndex", 0);
      
      
      //$('#form-desconto')[0].reset();
      	
      
      }

      }



function resetaa1(){
      
      
      modal_2 = $('#modal option:selected').val();
      
      
      if($('#curso option:selected').val()){
      
      
      //CAMPUS
      	$('#campus')
          .find('option')
          .remove()
          .end()
          .append('<option>Campus</option>')
          .val('')
      ;
      $('#campus').prop("selectedIndex", 0);

      
      
      //TURNO
      $('#turno')
          .find('option')
          .remove()
          .end()
          .append('<option>Turno</option>')
          .val('')
      ;
      $('#turno').prop("selectedIndex", 0);

      
      //CURSO
      
      $('#curso')
          .find('option')
          .remove()
          .end()
          .append('<option>Curso de Interesse</option>')
          .val('')
      ;
      $('#curso').prop("selectedIndex", 0);
      
      

      //FORMA DE INGRESSO
      
      $('#forma')
          .find('option')
          .remove()
          .end()
          .append('<option>Forma de Ingresso</option>')
          .val('')
      ;
      $('#forma').prop("selectedIndex", 0);
      
      
      //$('#form-desconto')[0].reset();
      	
      
      }

      }



function resetaa2(){
      
      
      modal_2 = $('#modal option:selected').val();
      
      
      if($('#curso option:selected').val()){
   
      //TURNO
      $('#turno')
          .find('option')
          .remove()
          .end()
          .append('<option>Turno</option>')
          .val('')
      ;
      $('#turno').prop("selectedIndex", 0);

      
      //CURSO
      
      $('#curso')
          .find('option')
          .remove()
          .end()
          .append('<option>Curso de Interesse</option>')
          .val('')
      ;
      $('#curso').prop("selectedIndex", 0);
      
      

      //FORMA DE INGRESSO
      
      $('#forma')
          .find('option')
          .remove()
          .end()
          .append('<option>Forma de Ingresso</option>')
          .val('')
      ;
      $('#forma').prop("selectedIndex", 0);
      
      
      //$('#form-desconto')[0].reset();
      	
      
      }

      }