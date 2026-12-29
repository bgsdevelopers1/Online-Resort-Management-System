<script>
  $(document).ready(function () {
    $('.list-group').each(function () {
      if (String($(this).html()).trim() === '') {
        $(this).html('');
      }
    });

    window.viewer_modal = function ($src) {
      $src = String($src || '');
      start_loader();
      var ext = $src.split('?')[0].split('.').pop().toLowerCase();
      var view = ext === 'mp4'
        ? $('<video controls autoplay></video>').attr('src', $src)
        : $('<img>').attr('src', $src);
      $('#viewer_modal .modal-content video, #viewer_modal .modal-content img').remove();
      $('#viewer_modal .modal-content').append(view);
      $('#viewer_modal').modal({
        show: true,
        backdrop: 'static',
        keyboard: false,
        focus: true
      });
      end_loader();
    };

    window.uni_modal = function ($title, $url, $size) {
      $size = $size || '';
      start_loader();
      $.ajax({
        url: $url,
        error: function () {
          end_loader();
          alert_toast('An error occurred while loading content.', 'error');
        },
        success: function (resp) {
          if (resp) {
            $('#uni_modal .modal-title').html($title);
            $('#uni_modal .modal-body').html(resp);
            var dialog = $('#uni_modal .modal-dialog');
            dialog.removeAttr('class').addClass('modal-dialog modal-dialog-centered');
            if ($size !== '') {
              dialog.addClass($size);
            } else {
              dialog.addClass('modal-md');
            }
            $('#uni_modal').modal({
              show: true,
              backdrop: 'static',
              keyboard: false,
              focus: true
            });
          }
          end_loader();
        }
      });
    };

    window._conf = function ($msg, $func, $params) {
      $params = $params || [];
      $('#confirm_modal #confirm').attr('onclick', $func + '(' + $params.join(',') + ')');
      $('#confirm_modal .modal-body').html($msg);
      $('#confirm_modal').modal('show');
    };
  });
</script>
<footer class="main-footer text-sm">
  <div class="container">
    <strong>Copyright &copy; <?= date('Y') ?> <?= esc($_settings->info('name')) ?>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b><?= esc($_settings->info('short_name')) ?></b> v2.0
    </div>
  </div>
</footer>
</div>
<!-- ./wrapper -->
<div id="libraries">
  <script>
    if (typeof $.widget === 'function' && $.ui && $.ui.button) {
      $.widget.bridge('uibutton', $.ui.button);
    }
  </script>
  <!-- Bootstrap 4 -->
  <script src="<?= esc(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Select2 -->
  <script src="<?= esc(base_url) ?>plugins/select2/js/select2.full.min.js"></script>
  <!-- daterangepicker -->
  <script src="<?= esc(base_url) ?>plugins/moment/moment.min.js"></script>
  <script src="<?= esc(base_url) ?>plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="<?= esc(base_url) ?>plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Summernote -->
  <script src="<?= esc(base_url) ?>plugins/summernote/summernote-bs4.min.js"></script>
  <script src="<?= esc(base_url) ?>plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= esc(base_url) ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= esc(base_url) ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?= esc(base_url) ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= esc(base_url) ?>dist/js/adminlte.js"></script>
</div>
<script>
  $(function () {
    $('.wrapper > .content-wrapper').css(
      'min-height',
      Math.max(300, $(window).height() - $('#top-Nav').outerHeight() - $('#login-nav').outerHeight() - $('footer.main-footer').outerHeight())
    );
  });
</script>
