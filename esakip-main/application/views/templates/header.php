<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ev-SAKIP | LAN</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="shortcut icon" href="<?php echo base_url() ?>assets/dist/img/s.png">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/summernote/summernote-bs4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/toastr/toastr.min.css">
  <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
</head>
<body class="hold-transition sidebar-mini sidebar-collapse layout-fixed layout-navbar-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="<?php echo base_url() ?>assets/dist/img/s.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      
      <li class="nav-item d-none d-sm-inline-block">
        <a class="nav-link"><?php echo $this->session->userdata('nm_user'); ?></a>
      </li>

      
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
     
       <li class="nav-item d-none d-sm-inline-block">
        <?php if ($this->session->userdata('id_role') != 1): ?>
        <?php foreach ($unit4 as $unt4) : ?>
        <a data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button" class="nav-link"><?php echo $unt4['nm_unit']; ?></a>
          <?php endforeach; ?>
          <?php endif; ?>
      </li>
      
      
      <li class="nav-item d-none d-sm-inline-block">
        <a data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button" class="nav-link"><?php echo $this->session->userdata('tahun'); ?></a>
      </li>


      <li class="nav-item dropdown">

        <a data-toggle="dropdown" href="#" aria-expanded="false" class="nav-link"><i class="fas fa-user" ></i> <?php echo $this->session->userdata('username'); ?></a>
         <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="left: inherit; right: 0px;">
          <!-- <a href="<?php echo base_url('profil/index'); ?>" class="dropdown-item"> -->
            <!-- Message Start -->
            <!-- <div class="media">
              
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Profil
                </h3>
              </div>
            </div> -->
            <!-- Message End -->
          <!-- </a> -->
          <!-- <div class="dropdown-divider"></div> -->
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <div class="media-body" data-toggle="modal" data-target="#EditData<?php echo $this->session->userdata('username'); ?>">
                <h3 class="dropdown-item-title">
                  Ganti Password
                </h3>
              </div>
            </div>
            <!-- Message End -->
          </a>
          
          
      </li>


       <li class="nav-item d-none d-sm-inline-block">
        <a class="nav-link" href="<?php echo base_url('auth2/logout'); ?>"  role="button">
           <i class="fas fa-sign-out-alt" title="Sign Out" ></i>
           </a>
      </li>
   
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->



  <!-- Modal Edit -->

<div class="modal fade" id="EditData<?php echo $this->session->userdata('username'); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ganti Password</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('home/update_pass'); ?>
       
           
          <input type="hidden" name="id_user" value="<?php echo $this->session->userdata('id_user'); ?>">

          <div class="row">
            <div class="form-group col-md-12">
            <h5><?php echo $this->session->userdata('username'); ?></h5>
            
                </div>
                <div class="form-group col-md-12">
                <label>Password</label>
                <div class="input-group">
                  <input required="required" type="password" name="password" id="passwordInput" class="form-control" value="">
                  <div class="input-group-append">
                    <button type="button" id="togglePasswordBtn" class="btn btn-outline-secondary">
                      <i id="eyeIcon" class="fa fa-eye-slash"></i>
                    </button>
                  </div>
                </div>
              </div>
      
           </div>
           
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>


<script type="text/javascript">
 // Ambil elemen-elemen yang diperlukan
const passwordInput = document.getElementById('passwordInput');
const togglePasswordBtn = document.getElementById('togglePasswordBtn');
const eyeIcon = document.getElementById('eyeIcon');

// Tambahkan event listener pada tombol "Show/Hide"
togglePasswordBtn.addEventListener('click', function() {
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    eyeIcon.classList.remove('fa-eye-slash');
    eyeIcon.classList.add('fa-eye');
  } else {
    passwordInput.type = 'password';
    eyeIcon.classList.remove('fa-eye');
    eyeIcon.classList.add('fa-eye-slash');
  }
});
</script>