<?php require_once '../config.php'; ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once 'inc/header.php'; ?>
<body class="hold-transition">
  <style>
    html, body {
      height: 100% !important;
      width: 100% !important;
    }
    body {
      background-image: url('<?= esc(validate_image($_settings->info('cover'))) ?>');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center center;
    }
    .login-title {
      text-shadow: 2px 2px black;
    }
    #login {
      flex-direction: column !important;
      background: rgba(0, 0, 0, 0.25);
    }
    #logo-img {
      height: 140px;
      width: 140px;
      object-fit: scale-down;
      object-position: center center;
      border-radius: 100%;
    }
    #login .col-7, #login .col-5 {
      width: 100% !important;
      max-width: unset !important;
    }
  </style>
  <div class="min-vh-100 d-flex align-items-center justify-content-center w-100 py-4" id="login">
    <div class="w-100 text-center px-3 mb-4">
      <img src="<?= esc(validate_image($_settings->info('logo'))) ?>" alt="Resort Logo" id="logo-img">
      <h1 class="text-center py-3 login-title"><b><?= esc($_settings->info('name')) ?> - Admin</b></h1>
    </div>
    <div class="card col-11 col-sm-8 col-md-5 col-lg-3 card-outline card-primary rounded-0 shadow">
      <div class="card-header rounded-0">
        <h4 class="text-center mb-0"><b>Login</b></h4>
      </div>
      <div class="card-body rounded-0">
        <form id="login-frm" action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" autofocus name="username" placeholder="Username" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col-7">
              <a href="<?= esc(base_url) ?>">Go to Website</a>
            </div>
            <div class="col-5">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap 4 -->
  <script src="<?= esc(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= esc(base_url) ?>dist/js/adminlte.min.js"></script>
  <script>
    $(document).ready(function () {
      end_loader();
    });
  </script>
</body>
</html>
