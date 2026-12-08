
// VALIDA CPF
$(document).ready(function () {
  var tag;

  jQuery.validator.addMethod("cpf", function (value, element) {

    value = jQuery.trim(value);

    value = value.replace('.', '');
    value = value.replace('.', '');
    cpf = value.replace('-', '');
    while (cpf.length < 11)
      cpf = "0" + cpf;
    var expReg = /^0+$|^1+$|^2+$|^3+$|^4+$|^5+$|^6+$|^7+$|^8+$|^9+$/;
    var a = [];
    var b = new Number;
    var c = 11;
    for (i = 0; i < 11; i++) {
      a[i] = cpf.charAt(i);
      if (i < 9)
        b += (a[i] * --c);
    }
    if ((x = b % 11) < 2) {
      a[9] = 0
    } else {
      a[9] = 11 - x
    }
    b = 0;
    c = 11;
    for (y = 0; y < 10; y++)
      b += (a[y] * c--);
    if ((x = b % 11) < 2) {
      a[10] = 0;
    } else {
      a[10] = 11 - x;
    }

    if ((cpf.charAt(9) != a[9]) || (cpf.charAt(10) != a[10]) || cpf.match(expReg))
      return this.optional(element) || false; return this.optional(element) || true;
    // ativando o botão descubra

  }); // Mensagem padrão

  jQuery.validator.addMethod("nome", function (value, element) {

    valor = value.indexOf(" ") != -1;
    split = value.split(" ");
    nome = split[0];
    sobrenome = split[1];

    // validando somente letras na string
    justLetters = value.replace(/\D/g, "").trim();

    if (valor == false) {
      return (this.optional(element) || false);
    } else if (sobrenome == "") {
      return (this.optional(element) || false);
    } else if (justLetters != "") {
      return (this.optional(element) || false);
    } else {
      return (this.optional(element) || true);
    }


  });

  //VALIDA CELULAR

  jQuery.validator.addMethod('celular', function (value, element) {

    value = value.replace("-", "");
    value = value.replace("(", "");
    value = value.replace(")", "");
    value = value.replace(" ", "").trim();

    var ddd = value.substring(1, 2);
    // console.log(ddd);

    if (value == '00000000000') {
      $("#celtag").attr('value', '1');
      return (this.optional(element) || false);


    } else if (value == '00000000000') {
      return (this.optional(element) || false);

    }

    if (value.length < 11 || value.length > 12) {
      return (this.optional(element) || false);
    }

    if (['9'].indexOf(value.substring(2, 3)) == -1) {
      return (this.optional(element) || false);
    }

    if (['3', '4', '5', '6', '7', '8', '9'].indexOf(value.substring(3, 4)) == -1) {
      return (this.optional(element) || false);
    }

    // ativando o botão descubra
    // $("#descubra").removeAttr("disabled");
    return (this.optional(element) || true);


  }, 'Informe um celular válido');


  // validador de EMAIL
  jQuery.validator.addMethod('email', function (value, element) {
    return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/.test(value);
  }, 'Informe um email válido');

});