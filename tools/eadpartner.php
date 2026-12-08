<?php
  include 'init.php';
  global $wpdb;

  $query = "SELECT * FROM " . $wpdb->prefix . 'uva_ead_partner';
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
      <?php if ( !current_user_can( 'integrador' ) ): ?>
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
      <?php endif;?>
      <!-- Page Sidebar Ends-->
      <div class="page-body">
        <div class="container-fluid">
          <div class="page-title">
            <div class="row">
              <div class="col-12 col-sm-6">
                <h3>Parceiros EAD</h3>
              </div>
              <?php if ( !current_user_can( 'integrador' ) ): ?>
                <div class="col-12 col-sm-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a></li>
                    <li class="breadcrumb-item active">Parceiros EAD</li>
                  </ol>
                </div>
              <?php endif;?>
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
                      <table class="display dataTable no-footer" id="eadpartner-table" style="display: none;">
                        <thead>
                          <tr>
                            <th style="text-align: center"><input type="checkbox" id="eadpartner-select-all" /></th>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Local de interesse</th>
                            <th>Possui Curso/Escola/Sala?</th>
                            <th>Endereço</th>
                            <th>Disponibilidade</th>
                            <th>Data</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($rows as $row) : ?>
			                <tr>
                              <td style="text-align: center"><input type="checkbox" name="selected-rows" value="<?php echo $row->id; ?>" /></td>
                              <td><?php echo $row->id; ?></td>
                              <td><?php echo $row->name; ?></td>
                              <td><?php echo $row->email; ?></td>
                              <td><?php echo $row->phone; ?></td>
                              <td><?php echo $row->place; ?></td>
                              <td><?php echo $row->place_detail_available == true ? "Sim" : "Não"; ?></td>
                              <td><?php echo $row->place_detail; ?></td>
                              <td><?php echo $row->partner_availability; ?></td>
                              <td data-sort="<?php echo $row->created_at ?>"><?php echo date('d/m/Y H:i', strtotime($row->created_at)); ?></td>
                            </tr>
			              <?php endforeach; ?>
                        </tbody>
                      </table>
                      <div class="table-loading">Carregando....</div>
                    </div>
                  </div>
                  <div class="card-body btn-showcase">
                    <button class="btn btn-primary" type="button" id="eadpartner-export-btn">Exportar</button>
                    <button class="btn btn-warning" type="button" id="eadpartner-export-del">Deletar</button>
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

    </div>
  </div>
  <?php include 'scripts.html'; ?>
</body>
</html>
