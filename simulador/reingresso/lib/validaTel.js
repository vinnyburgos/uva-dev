//DDD fixo
jQuery.validator.addMethod('dddtelefone', function (value, element) {

  if (value == '0000000000') {
    return (this.optional(element) || false);
  } else if (value == '0000000000') {
    return (this.optional(element) || false);
  }

  if (["00", "01", "02", "03", , "04", , "05", , "06", , "07", , "08", "09", "10"].indexOf(value.substring(0, 2)) != -1) {
    return (this.optional(element) || false);
  }

  if (value.length < 1 || value.length > 2) {
    return (this.optional(element) || false);
  }

  return (this.optional(element) || true);
}, 'Informe um DDD válido');

//DDD CEL
jQuery.validator.addMethod('dddcelular', function (value, element) {

  if (value == '0000000000') {
    return (this.optional(element) || false);
  } else if (value == '0000000000') {
    return (this.optional(element) || false);
  }

  if (["00", "01", "02", "03", , "04", , "05", , "06", , "07", , "08", "09", "10"].indexOf(value.substring(0, 2)) != -1) {
    return (this.optional(element) || false);
  }

  if (value.length < 1 || value.length > 2) {

    return (this.optional(element) || false);
  }

  return (this.optional(element) || true);
}, 'Informe um DDD válido');

//Telefone fixo
jQuery.validator.addMethod('telefone', function (value, element) {
  value = value.replace("(", "");
  value = value.replace(")", "");
  value = value.replace("-", "");
  value = value.replace(" ", "").trim();

  var ddd = value.substring(0, 1);
  console.log(ddd);

  if (value == '0000000000') {
    return (this.optional(element) || false);
  } else if (value == '0000000000') {
    return (this.optional(element) || false);
  }

  // if (["00", "01", "02", "03", , "04", , "05", , "06", , "07", , "08", "09", "10"].indexOf(value.substring(0, 2)) != -1) {;;;
  // 	return (this.optional(element) || false);
  // }

  if (value.length < 8 || value.length > 11) {
    return (this.optional(element) || false);
  }

  if (["1", "2", "3", "4", "5"].indexOf(value.substring(0, 1)) == -1) {
    return (this.optional(element) || false);
  }
  return (this.optional(element) || true);
}, 'Informe um telefone válido');



//Celular
jQuery.validator.addMethod('celular', function (value, element) {

  value = value.replace("-", "");
  value = value.replace("(", "");
  value = value.replace(")", "");
  value = value.replace(" ", "").trim();

  var ddd = value.substring(1, 2);
  console.log(ddd);

  if (value == '00000000000') {

    return (this.optional(element) || false);


  } else if (value == '00000000000') {

    return (this.optional(element) || false);

  }

  if (value.length < 9 || value.length > 11) {

    return (this.optional(element) || false);
  }

  if (['9'].indexOf(value.substring(2, 3)) == -1) {

    return (this.optional(element) || false);
  }

  if (['6', '7', '8', '9'].indexOf(value.substring(3, 4)) == -1) {

    return (this.optional(element) || false);
  }

  // ativando o botão descubra
  $("#descubra").removeAttr('disabled');
  return (this.optional(element) || true);


}, 'Informe um celular válido');


// validador de EMAIL
jQuery.validator.addMethod('email', function (value, element){
  return this.optional( element ) || /[a-z]+@[a-z]+\.[a-z]+/.test( value );
}, 'Informe um email válido');

//Telefone fixo
jQuery.validator.addMethod('telefone', function (value, element) {
  value = value.replace("(", "");
  value = value.replace(")", "");
  value = value.replace("-", "");
  value = value.replace(" ", "").trim();

  var ddd = value.substring(0, 1);
  console.log(ddd);

  if (value == '0000000000') {
    return (this.optional(element) || false);
  } else if (value == '0000000000') {
    return (this.optional(element) || false);
  }

  // if (["00", "01", "02", "03", , "04", , "05", , "06", , "07", , "08", "09", "10"].indexOf(value.substring(0, 2)) != -1) {
  // 	return (this.optional(element) || false);
  // }

  if (value.length < 7 || value.length > 11) {
    return (this.optional(element) || false);
  }

  if (["1", "2", "3", "4", "5"].indexOf(value.substring(0, 1)) == -1) {
    return (this.optional(element) || false);
  }
  return (this.optional(element) || true);
}, 'Informe um telefone válido');
