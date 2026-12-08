$(document).ready(function () {
  // BOX DIFERENCIAIS UVA
  $("#idteste").hover(function () {
    $(this).css("cursor", "pointer");
    var name = $(this).attr('name');
    var subscript = "." + name + "subscript";

    $(subscript).fadeIn();

  }, function () {
    var name = $(this).attr('name');
    var subscript = "." + name + "subscript";

    $(subscript).fadeOut();

  });

  // MASCARAS
  $("#cpf").mask("999.999.999-99");
  $("#celular").mask("(99)99999-9999");

  $("#form-desconto").validate({
    rules: {
      cpf: {
        cpf: true,
        required: true
      },
      nome: {
        nome: true,
        required: true
      },
      celular: {
        celular: true,
        required: true
      },
      email: {
        email: true,
        required: true
      }
    },
    messages: {
      cpf: { cpf: '<div class="msgcpf">CPF inválido.</div>' },
      celular: { celular: '<div class="msgcpf">Número inválido.</div>' },
      email: { email: '<div class="msgcpf">E-mail inválido.</div>' },
      nome: { nome: '<div class="msgcpf">Nome Completo.</div>' }
    }
  });
});
