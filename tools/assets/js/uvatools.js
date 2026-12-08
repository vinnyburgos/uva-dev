(function ($) {
  if ($('#integrador-crm-table')) {
    loadIntegrador();
  }

  if ($('#lyceum-table')) {
    loadLyceum();
  }

  if ($('#newsletter-table')) {
    loadNewsletter();
  }

  if ($('#eadpartner-table')) {
    loadEadPartner();
  }

  if ($('#eventregistration-table')) {
    loadEventRegistration();
  }

  if ($('#lead-table')) {
    loadLead();
  }

  function loadLyceum() {
    var table = $('#lyceum-table').DataTable({
      initComplete: function (settings, json) {
        $('#lyceum-table').show();
        $('.table-loading').hide();
      }
    });

    $('#lyceum-table').on('click', 'svg.edit', function (e) {
      var tr = $(e.target).parents('tr');

      $('#lyceum-index').val(table.row(tr).index());
      $('#lyceum-id').val($(tr).find('td:eq(0)').text());
      $('#lyceum-tipo_ingresso_codigo').val($(tr).find('td:eq(1)').text());
      $('#lyceum-tipo_ingresso_descricao').val($(tr).find('td:eq(2)').text());
      $('#lyceum-modalidade_codigo').val($(tr).find('td:eq(3)').text());
      $('#lyceum-modalidade_descicao').val($(tr).find('td:eq(4)').text());
      $('#lyceum-campus_codigo').val($(tr).find('td:eq(5)').text());
      $('#lyceum-campus_descricao').val($(tr).find('td:eq(6)').text());
      $('#lyceum-curso_codigo').val($(tr).find('td:eq(7)').text());
      $('#lyceum-curso_descricao').val($(tr).find('td:eq(8)').text());
      $('#lyceum-turno_codigo').val($(tr).find('td:eq(9)').text());
      $('#lyceum-turno_descricao').val($(tr).find('td:eq(10)').text());
      $('#lyceum-oferta').val($(tr).find('td:eq(11)').text());

      $('#integradorModal').modal('toggle');
    });

    $('#lyceum-table').on('click', 'svg.delete', function (e) {
      var tr = $(e.target).parents('tr');
      var id = $(tr).find('td:eq(0)').text();
      if (confirm('Tem certeza que deseja deletar esse registro?')) {
        $.ajax({
          type: 'POST',
          url: 'lyceum-api.php',
          data: { function: 'delete', id: id },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              table
                .row($(e.target).parents('tr'))
                .remove()
                .draw();

              $.notify('<i class="fa fa-check"></i>Registro removido com sucesso!', {
                type: 'success',
                allow_dismiss: true,
                delay: 2000,
                showProgressbar: true,
                timer: 300,
                animate: {
                  enter: 'animated fadeInDown',
                  exit: 'animated fadeOutUp'
                }
              });

            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });


      }
    });

    $('#lyceum-add').on('click', function (e) {
      $('#lyceum-index').val(0);
      $('#lyceum-id').val(0);
      $('#lyceum-tipo_ingresso_codigo').val('');
      $('#lyceum-tipo_ingresso_descricao').val('');
      $('#lyceum-modalidade_codigo').val('');
      $('#lyceum-modalidade_descicao').val('');
      $('#lyceum-campus_codigo').val('');
      $('#lyceum-campus_descricao').val('');
      $('#lyceum-curso_codigo').val('');
      $('#lyceum-curso_descricao').val('');
      $('#lyceum-turno_codigo').val('');
      $('#lyceum-turno_descricao').val('');
      $('#lyceum-oferta').val('');

      $('#integradorModal').modal('toggle');
    });

    $('#send-editor-lyceum').on('click', function (e) {

      var index = $('#lyceum-index').val();
      var id = $('#lyceum-id').val();
      var tipo_ingresso_codigo = $('#lyceum-tipo_ingresso_codigo').val();
      var tipo_ingresso_descricao = $('#lyceum-tipo_ingresso_descricao').val();
      var modalidade_codigo = $('#lyceum-modalidade_codigo').val();
      var modalidade_descicao = $('#lyceum-modalidade_descicao').val();
      var campus_codigo = $('#lyceum-campus_codigo').val();
      var campus_descricao = $('#lyceum-campus_descricao').val();
      var curso_codigo = $('#lyceum-curso_codigo').val();
      var curso_descricao = $('#lyceum-curso_descricao').val();
      var turno_codigo = $('#lyceum-turno_codigo').val();
      var turno_descricao = $('#lyceum-turno_descricao').val();
      var oferta = $('#lyceum-oferta').val();

      if (id >= 0 && tipo_ingresso_codigo && tipo_ingresso_descricao && modalidade_codigo && modalidade_descicao && campus_codigo && campus_descricao && curso_codigo && curso_descricao && turno_codigo && turno_descricao && oferta) {
        var functionType = id > 0 ? 'update' : 'insert';
        $.ajax({
          type: 'POST',
          url: 'lyceum-api.php',
          data: { function: functionType, id: id, tipo_ingresso_codigo: tipo_ingresso_codigo, tipo_ingresso_descricao: tipo_ingresso_descricao, modalidade_codigo: modalidade_codigo, modalidade_descicao: modalidade_descicao, campus_codigo: campus_codigo, campus_descricao: campus_descricao, curso_codigo: curso_codigo, curso_descricao: curso_descricao, turno_codigo: turno_codigo, turno_descricao: turno_descricao, oferta: oferta },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              if (id > 0) {
                table.row(index)
                  .data([id,
                    tipo_ingresso_codigo,
                    tipo_ingresso_descricao,
                    modalidade_codigo,
                    modalidade_descicao,
                    campus_codigo,
                    campus_descricao,
                    curso_codigo,
                    curso_descricao,
                    turno_codigo,
                    turno_descricao,
                    oferta,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro atualizado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              } else {
                table.row
                  .add([response.id,
                    tipo_ingresso_codigo,
                    tipo_ingresso_descricao,
                    modalidade_codigo,
                    modalidade_descicao,
                    campus_codigo,
                    campus_descricao,
                    curso_codigo,
                    curso_descricao,
                    turno_codigo,
                    turno_descricao,
                    oferta,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro adicionado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              }
              $('#integradorModal').modal('hide');

            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Todos os campos são obrigatórios!');
      }
    });
  }


  function loadIntegrador() {
    var table = $('#integrador-crm-table').DataTable({
      initComplete: function (settings, json) {
        $('#integrador-crm-table').show();
        $('.table-loading').hide();
      }
    });

    $('#integrador-crm-table').on('click', 'svg.edit', function (e) {
      var tr = $(e.target).parents('tr');

      $('#crm-index').val(table.row(tr).index());
      $('#crm-id').val($(tr).find('td:eq(0)').text());
      $('#crm-tipo').val($(tr).find('td:eq(1)').text());
      $('#crm-label_tipo').val($(tr).find('td:eq(2)').text());
      $('#crm-tipo_de_oportunidade').val($(tr).find('td:eq(3)').text());
      $('#crm-curso').val($(tr).find('td:eq(4)').text());
      $('#crm-modalidade').val($(tr).find('td:eq(5)').text());
      $('#crm-label_modalidade').val($(tr).find('td:eq(6)').text());
      $('#crm-campus').val($(tr).find('td:eq(7)').text());
      $('#crm-id_sistema').val($(tr).find('td:eq(8)').text());
      $('#crm-label_campus').val($(tr).find('td:eq(9)').text());

      $('#integradorModal').modal('toggle');
    });

    $('#integrador-crm-table').on('click', 'svg.delete', function (e) {
      var tr = $(e.target).parents('tr');
      var id = $(tr).find('td:eq(0)').text();
      if (confirm('Tem certeza que deseja deletar esse registro?')) {
        $.ajax({
          type: 'POST',
          url: 'integrador-api.php',
          data: { function: 'delete', id: id },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              table
                .row($(e.target).parents('tr'))
                .remove()
                .draw();

              $.notify('<i class="fa fa-check"></i>Registro removido com sucesso!', {
                type: 'success',
                allow_dismiss: true,
                delay: 2000,
                showProgressbar: true,
                timer: 300,
                animate: {
                  enter: 'animated fadeInDown',
                  exit: 'animated fadeOutUp'
                }
              });

            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });


      }
    });


    $('#integrador-crm-add').on('click', function (e) {
      $('#crm-index').val(0);
      $('#crm-id').val(0);
      $('#crm-tipo').val('');
      $('#crm-label_tipo').val('');
      $('#crm-tipo_de_oportunidade').val('');
      $('#crm-curso').val('');
      $('#crm-modalidade').val('');
      $('#crm-label_modalidade').val('');
      $('#crm-campus').val('');
      $('#crm-id_sistema').val('');
      $('#crm-label_campus').val('');

      $('#integradorModal').modal('toggle');
    });

    $('#send-editor-crm').on('click', function (e) {

      var index = $('#crm-index').val();
      var id = $('#crm-id').val();
      var tipo = $('#crm-tipo').val();
      var label_tipo = $('#crm-label_tipo').val();
      var tipo_de_oportunidade = $('#crm-tipo_de_oportunidade').val();
      var curso = $('#crm-curso').val();
      var modalidade = $('#crm-modalidade').val();
      var label_modalidade = $('#crm-label_modalidade').val();
      var campus = $('#crm-campus').val();
      var id_sistema = $('#crm-id_sistema').val();
      var label_campus = $('#crm-label_campus').val();

      if (id >= 0 && tipo && label_tipo && tipo_de_oportunidade && curso && modalidade && label_modalidade && campus && id_sistema && label_campus) {
        var functionType = id > 0 ? 'update' : 'insert';
        $.ajax({
          type: 'POST',
          url: 'integrador-api.php',
          data: { function: functionType, id: id, tipo: tipo, label_tipo: label_tipo, tipo_de_oportunidade: tipo_de_oportunidade, curso: curso, modalidade: modalidade, label_modalidade: label_modalidade, campus: campus, id_sistema: id_sistema, label_campus: label_campus },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              if (id > 0) {
                table.row(index)
                  .data([id,
                    tipo,
                    label_tipo,
                    tipo_de_oportunidade,
                    curso,
                    modalidade,
                    label_modalidade,
                    campus,
                    id_sistema,
                    label_campus,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro atualizado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              } else {
                table.row
                  .add([response.id,
                    tipo,
                    label_tipo,
                    tipo_de_oportunidade,
                    curso,
                    modalidade,
                    label_modalidade,
                    campus,
                    id_sistema,
                    label_campus,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro adicionado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              }
              $('#integradorModal').modal('hide');
              
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Todos os campos são obrigatórios!');
      }

      

    });
  }

  function loadNewsletter() {
    var table = $('#newsletter-table').DataTable({
      columnDefs: [{
        orderable: false,
        targets: 0
      }],
      order: [[1, 'asc']],
      initComplete: function (settings, json) {
        $('#newsletter-table').show();
        $('.table-loading').hide();
      }
    });

    $('#newsletter-export-btn').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        $.ajax({
          type: 'POST',
          url: 'newsletter-api.php',
          data: { function: 'setsession', ids: ids },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              window.location = 'newsletter-api.php?function=export';
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Selecione ao menos 1 registro para exportar');
      }
    });

    $('#newsletter-export-del').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        if (confirm('Tem certeza que deseja deletar os registros selecionados?')) {
          $.ajax({
            type: 'POST',
            url: 'newsletter-api.php',
            data: { function: 'setsession', ids: ids },
            dataType: 'json',
            success: function (response) {
              if (response.success) {
                $.ajax({
                  type: 'POST',
                  url: 'newsletter-api.php',
                  data: { function: 'delete', ids: ids },
                  dataType: 'json',
                  success: function (response) {
                    if (response.success) {
                      location.reload();
                    } else {
                      alert('Algo deu errado, favor tentar novamente!');
                    }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                    alert('Algo deu errado na requisição, favor tentar novamente!');
                  }
                });
              } else {
                alert('Algo deu errado, favor tentar novamente!');
              }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              alert('Algo deu errado na requisição, favor tentar novamente!');
            }
          });
        }
      } else {
        alert('Selecione ao menos 1 registro para deletar');
      }
    });

    $('#newsletter-select-all').on('change', function (e) {
      $('input:checkbox[name="selected-rows"]').prop('checked', $(e.target).is(":checked"));
    });
  }


  function loadEadPartner() {
    var table = $('#eadpartner-table').DataTable({
      columnDefs: [{
        orderable: false,
        targets: 0
      }],
      order: [[1, 'asc']],
      initComplete: function (settings, json) {
        $('#eadpartner-table').show();
        $('.table-loading').hide();
      }
    });

    $('#eadpartner-export-btn').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        $.ajax({
          type: 'POST',
          url: 'eadpartner-api.php',
          data: { function: 'setsession', ids: ids },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              window.location = 'eadpartner-api.php?function=export';
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Selecione ao menos 1 registro para exportar');
      }
    });

    $('#eadpartner-export-del').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        if (confirm('Tem certeza que deseja deletar os registros selecionados?')) {
          $.ajax({
            type: 'POST',
            url: 'eadpartner-api.php',
            data: { function: 'setsession', ids: ids },
            dataType: 'json',
            success: function (response) {
              if (response.success) {
                $.ajax({
                  type: 'POST',
                  url: 'eadpartner-api.php',
                  data: { function: 'delete', ids: ids },
                  dataType: 'json',
                  success: function (response) {
                    if (response.success) {
                      location.reload();
                    } else {
                      alert('Algo deu errado, favor tentar novamente!');
                    }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                    alert('Algo deu errado na requisição, favor tentar novamente!');
                  }
                });
              } else {
                alert('Algo deu errado, favor tentar novamente!');
              }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              alert('Algo deu errado na requisição, favor tentar novamente!');
            }
          });
        }
      } else {
        alert('Selecione ao menos 1 registro para deletar');
      }
    });

    $('#eadpartner-select-all').on('change', function (e) {
      $('input:checkbox[name="selected-rows"]').prop('checked', $(e.target).is(":checked"));
    });
  }


  function loadEventRegistration() {
    var table = $('#eventregistration-table').DataTable({
      columnDefs: [{
        orderable: false,
        targets: 0
      }],
      order: [[1, 'asc']],
      initComplete: function (settings, json) {
        $('#eventregistration-table').show();
        $('.table-loading').hide();
      }
    });

    $('#eventregistration-export-btn').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        $.ajax({
          type: 'POST',
          url: 'eventregistration-api.php',
          data: { function: 'setsession', ids: ids },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              window.location = 'eventregistration-api.php?function=export';
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Selecione ao menos 1 registro para exportar');
      }
    });

    $('#eventregistration-export-del').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        if (confirm('Tem certeza que deseja deletar os registros selecionados?')) {
          $.ajax({
            type: 'POST',
            url: 'eventregistration-api.php',
            data: { function: 'setsession', ids: ids },
            dataType: 'json',
            success: function (response) {
              if (response.success) {
                $.ajax({
                  type: 'POST',
                  url: 'eventregistration-api.php',
                  data: { function: 'delete', ids: ids },
                  dataType: 'json',
                  success: function (response) {
                    if (response.success) {
                      location.reload();
                    } else {
                      alert('Algo deu errado, favor tentar novamente!');
                    }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                    alert('Algo deu errado na requisição, favor tentar novamente!');
                  }
                });
              } else {
                alert('Algo deu errado, favor tentar novamente!');
              }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              alert('Algo deu errado na requisição, favor tentar novamente!');
            }
          });
        }
      } else {
        alert('Selecione ao menos 1 registro para deletar');
      }
    });

    $('#eventregistration-select-all').on('change', function (e) {
      $('input:checkbox[name="selected-rows"]').prop('checked', $(e.target).is(":checked"));
    });
  }

  function loadLead() {
    var table = $('#lead-table').DataTable({
      columnDefs: [{
        orderable: false,
        targets: 0
      }],
      order: [[1, 'asc']],
      initComplete: function (settings, json) {
        $('#lead-table').show();
        $('.table-loading').hide();
      }
    });

    $('#lead-export-btn').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        $.ajax({
          type: 'POST',
          url: 'lead-api.php',
          data: { function: 'setsession', ids: ids },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              window.location = 'lead-api.php?function=export';
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Selecione ao menos 1 registro para exportar');
      }
    });

    $('#lead-export-del').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        if (confirm('Tem certeza que deseja deletar os registros selecionados?')) {
          $.ajax({
            type: 'POST',
            url: 'lead-api.php',
            data: { function: 'setsession', ids: ids },
            dataType: 'json',
            success: function (response) {
              if (response.success) {
                $.ajax({
                  type: 'POST',
                  url: 'lead-api.php',
                  data: { function: 'delete', ids: ids },
                  dataType: 'json',
                  success: function (response) {
                    if (response.success) {
                      location.reload();
                    } else {
                      alert('Algo deu errado, favor tentar novamente!');
                    }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                    alert('Algo deu errado na requisição, favor tentar novamente!');
                  }
                });
              } else {
                alert('Algo deu errado, favor tentar novamente!');
              }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              alert('Algo deu errado na requisição, favor tentar novamente!');
            }
          });
        }
      } else {
        alert('Selecione ao menos 1 registro para deletar');
      }
    });

    $('#lead-select-all').on('change', function (e) {
      $('input:checkbox[name="selected-rows"]').prop('checked', $(e.target).is(":checked"));
    });
  }

}(jQuery));
