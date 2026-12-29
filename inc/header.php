<head>
  <style>
    :root {
      --bg-img: url('<?= esc(validate_image($_settings->info('cover'))) ?>');
    }
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 99999;
      background: rgba(255, 255, 255, 0.72);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .loader-holder {
      display: inline-block;
      position: relative;
      width: 64px;
      height: 64px;
    }
    .loader-holder div {
      box-sizing: border-box;
      display: block;
      position: absolute;
      width: 48px;
      height: 48px;
      margin: 8px;
      border: 5px solid #007bff;
      border-radius: 50%;
      animation: orms-spin 1.1s cubic-bezier(0.5, 0, 0.5, 1) infinite;
      border-color: #007bff transparent transparent transparent;
    }
    .loader-holder div:nth-child(1) { animation-delay: -0.35s; }
    .loader-holder div:nth-child(2) { animation-delay: -0.25s; }
    .loader-holder div:nth-child(3) { animation-delay: -0.12s; }
    @keyframes orms-spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $_settings->info('title') != false ? esc($_settings->info('title')) . ' | ' : '' ?><?= esc($_settings->info('name')) ?></title>
  <link rel="icon" href="<?= esc(validate_image($_settings->info('logo'))) ?>" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/fontawesome-free/css/all.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/jqvmap/jqvmap.min.css">
  <!-- fullCalendar -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/fullcalendar/main.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>dist/css/adminlte.css">
  <link rel="stylesheet" href="<?= esc(base_url) ?>dist/css/custom.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/summernote/summernote-bs4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= esc(base_url) ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- jQuery -->
  <script src="<?= esc(base_url) ?>plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="<?= esc(base_url) ?>plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?= esc(base_url) ?>plugins/sweetalert2/sweetalert2.min.js"></script>
  <!-- Toastr -->
  <script src="<?= esc(base_url) ?>plugins/toastr/toastr.min.js"></script>
  <script>
    var _base_url_ = <?= esc_js(base_url) ?>;
  </script>
  <script src="<?= esc(base_url) ?>dist/js/script.js"></script>
  <style>
    #main-header {
      position: relative;
      background: rgb(0, 0, 0) !important;
      background: radial-gradient(circle, rgba(0, 0, 0, 0.485) 22%, rgba(0, 0, 0, 0.395) 49%, rgba(0, 212, 255, 0) 100%) !important;
    }
    #main-header:before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('<?= esc(validate_image($_settings->info('cover'))) ?>');
      background-repeat: no-repeat;
      background-size: cover;
      filter: drop-shadow(0px 7px 6px black);
      z-index: -1;
    }
  </style>
</head>
