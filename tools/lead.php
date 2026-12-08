<?php
  include 'init.php';
  global $wpdb;
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';

  $tablename = 'uva_lead';

  $main_sql_create = 'CREATE TABLE ' . $wpdb->prefix . $tablename . ' (`id` INT NOT NULL AUTO_INCREMENT, `name` VARCHAR(500) NOT NULL, `socialname` VARCHAR(500) NULL, `email` VARCHAR(100) NOT NULL, `phone` VARCHAR(20) NOT NULL, `cpf` VARCHAR(16) NOT NULL, `wayform` VARCHAR(100) NOT NULL, `modality` VARCHAR(100) NOT NULL, `campus` VARCHAR(200) NOT NULL, `course` VARCHAR(200) NOT NULL, `turn` VARCHAR(100) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id`));';    
  maybe_create_table( $wpdb->prefix . $tablename, $main_sql_create );

  $query = "SELECT * FROM " . $wpdb->prefix . $tablename;
  $rows = $wpdb->get_results($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="assets/images/logo/favicon.ico" type="image/x-icon">
  <title>UVA | Painel de Controle </title>
  <!-- Google font-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/font-awesome.css">
  <!-- ico-font-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/icofont.css">
  <!-- Themify icon-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/themify.css">
  <!-- Flag icon-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/flag-icon.css">
  <!-- Feather icon-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/feather-icon.css">
  <!-- Plugins css start-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/scrollbar.css">
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/datatables.css">
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/animate.css">
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/date-picker.css">
  <!-- Plugins css Ends-->
  <!-- Bootstrap css-->
  <link rel="stylesheet" type="text/css" href="assets/css/vendors/bootstrap.css">
  <!-- App css-->
  <link rel="stylesheet" type="text/css" href="assets/css/style.css">
  <link id="color" rel="stylesheet" href="assets/css/color-1.css" media="screen">
  <!-- Responsive css-->
  <link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
</head>
<body>

  <!-- tap on top starts-->
  <div class="tap-top"><i data-feather="chevrons-up"></i></div>
  <!-- tap on tap ends-->
  <!-- page-wrapper Start-->
  <div class="page-wrapper compact-wrapper" id="pageWrapper">
    <!-- Page Header Start-->
    <!-- Page Header Ends                              -->
    <!-- Page Body Start-->
    <div class="page-body-wrapper">
      <!-- Page Sidebar Start-->
      <div class="sidebar-wrapper">
        <div>
          <div class="logo-wrapper">
            <svg width="147" height="40" viewBox="0 0 147 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M106.642 20C106.642 8.96378 115.605 0 126.666 0C137.728 0 146.666 8.96378 146.666 20C146.666 31.0362 137.703 39.9999 126.666 39.9999C115.605 40.0249 106.642 31.0611 106.642 20Z" fill="#FFD000" />
              <path d="M63.0711 1.19849L54.4319 26.0424H54.2321L45.5929 1.19849H35.0062L49.4381 38.6766H59.0261L73.483 1.19849H63.0711ZM83.2458 24.9687L87.3657 12.784H87.5654L91.7102 24.9687H83.2458ZM92.7839 1.19849H82.322L67.915 38.6766H78.0773L80.5492 32.4344H94.3569L96.8538 38.6766H107.191L92.7839 1.19849ZM22.9713 20.9488C22.9713 25.8177 22.6217 31.136 16.3545 31.136C10.0874 31.136 9.73781 25.8177 9.73781 20.9488V1.22346H0V22.2971C0 27.1161 0.19975 31.8851 3.92009 35.5056C7.04119 38.5767 11.96 39.6753 16.3296 39.6753C20.6991 39.6753 25.6179 38.5767 28.764 35.5056C32.4843 31.8851 32.6841 27.1161 32.6841 22.2971V1.19849H22.9713V20.9488Z" fill="#004B78" />
            </svg>
          </div>
          <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
              <?php include 'sidebar.html'; ?>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
          </nav>
        </div>
      </div>
      <!-- Page Sidebar Ends-->
      <div class="page-body">
        <div class="container-fluid">
          <div class="page-title">
            <div class="row">
              <div class="col-12 col-sm-6">
                <h3>Leads</h3>
              </div>
              <div class="col-12 col-sm-6">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.php"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a></li>
                  <li class="breadcrumb-item active">Leads</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
              <!-- Zero Configuration  Starts-->
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="display dataTable no-footer" id="lead-table" style="display: none;">
                        <thead>
                          <tr>
                            <th style="text-align: center"><input type="checkbox" id="lead-select-all" /></th>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Nome social</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>CPF</th>
                            <th>Forma ingresso</th>
                            <th>Modalidade</th>
                            <th>Campus</th>
                            <th>Curso</th>
                            <th>Turno</th>
                            <th>Data</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($rows as $row) : ?>
			                      <tr>
                              <td style="text-align: center"><input type="checkbox" name="selected-rows" value="<?php echo $row->id; ?>" /></td>
                              <td><?php echo $row->id; ?></td>
                              <td><?php echo $row->name; ?></td>
                              <td><?php echo $row->socialname; ?></td>
                              <td><?php echo $row->email; ?></td>
                              <td><?php echo $row->phone; ?></td>
                              <td><?php echo $row->cpf; ?></td>
                              <td><?php echo $row->wayform; ?></td>
                              <td><?php echo $row->modality; ?></td>
                              <td><?php echo $row->campus; ?></td>
                              <td><?php echo $row->course; ?></td>
                              <td><?php echo $row->turn; ?></td>
                              <td data-sort="<?php echo $row->created_at ?>"><?php echo date('d/m/Y H:i', strtotime($row->created_at)); ?></td>
                            </tr>
			                    <?php endforeach; ?>
                        </tbody>
                      </table>
                      <div class="table-loading">Carregando....</div>
                    </div>
                  </div>
                  <div class="card-body btn-showcase">
                    <button class="btn btn-primary" type="button" id="lead-export-btn">Exportar</button>
                    <button class="btn btn-warning" type="button" id="lead-export-del">Deletar</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <!-- Container-fluid Ends-->
      </div>
      <!-- footer start-->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12 footer-copyright text-center">
              <p class="mb-0">Copyright <?php echo date("Y"); ?> © UVA Painel de Contole by Sirius Interativa  </p>
            </div>
          </div>
        </div>
      </footer>


      <div class="modal fade modal-bookmark" id="integradorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Editor</h5>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">                                                 </button>
            </div>
            <div class="modal-body">
              <form id="lyceum-form" novalidate="">
                <input type="hidden" id="lyceum-id" />
                <input type="hidden" id="lyceum-index" />
                <div class="form-row">
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-tipo">TIPO_INGRESSO_CODIGO</label>
                    <input class="form-control" id="lyceum-tipo_ingresso_codigo" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-label_tipo">TIPO_INGRESSO_DESCRICAO</label>
                    <input class="form-control" id="lyceum-tipo_ingresso_descricao" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-tipo_de_oportunidade">Modalidade</label>
                    <input class="form-control" id="lyceum-modalidade_codigo" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-curso">Nome modalidade</label>
                    <input class="form-control" id="lyceum-modalidade_descicao" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-modalidade">Campus/Polo</label>
                    <input class="form-control" id="lyceum-campus_codigo" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-label_modalidade">nome camús/polo</label>
                    <input class="form-control" id="lyceum-campus_descricao" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-campus">CURSO</label>
                    <input class="form-control" id="lyceum-curso_codigo" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-id_sistema">NOME_CURSO</label>
                    <input class="form-control" id="lyceum-curso_descricao" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-label_campus">TURNO</label>
                    <input class="form-control" id="lyceum-turno_codigo" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-label_campus">DESCRICAO_TURNO</label>
                    <input class="form-control" id="lyceum-turno_descricao" type="text" required="" autocomplete="off">
                  </div>
                  <div class="form-group col-md-12 m-b-20">
                    <label for="crm-label_campus">OFERTA</label>
                    <input class="form-control" id="lyceum-oferta" type="text" required="" autocomplete="off">
                  </div>
                </div>
                <input id="index_var" type="hidden" value="6">
                <button class="btn btn-secondary" id="send-editor-lyceum" type="button">Salvar</button>
                <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancelar</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade modal-bookmark" id="fileUploadModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Upload CSV</h5>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="lyceum-form-csv" action="lyceum-file.php" method="post" enctype="multipart/form-data">
                <p>Apenas CSV será aceito. Todos os dados atuais serão apagados. Apenas as 11 primeras colunas serão lidas, o nome da coluna é indiferente.</p>
                <p>Ordem das colunas:</p>
                <ol>
                  <li>Tipo Ingresso</li>
                  <li>Desc. Tipo Ingresso</li>
                  <li>Modalidade</li>
                  <li>Desc. Modalidade</li>
                  <li>Campus/Polo</li>
                  <li>Desc. Campus/Polo</li>
                  <li>Curso</li>
                  <li>Desc. Curso</li>
                  <li>Turno</li>
                  <li>Desc. Turno</li>
                  <li>Oferta</li>
                </ol>


                <input class="form-control" name="csv" type="file">
                <br />
                <br />
                <br />
                <button class="btn btn-secondary" type="submit">Salvar</button>
                <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancelar</button>
              </form>
            </div>
          </div>
        </div>
      </div>


    </div>
  </div>
  <?php include 'scripts.html'; ?>
</body>
</html>