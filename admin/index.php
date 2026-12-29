<?php
require_once '../config.php';

$pageMap = array(
    'home' => array('file' => 'home.php', 'adminOnly' => false),
    'reservations' => array('file' => 'reservations/index.php', 'adminOnly' => false),
    'inquiries' => array('file' => 'inquiries/index.php', 'adminOnly' => false),
    'activities' => array('file' => 'activities/index.php', 'adminOnly' => false),
    'activities/view_activity' => array('file' => 'activities/view_activity.php', 'adminOnly' => false),
    'reports' => array('file' => 'reports/index.php', 'adminOnly' => false),
    'user' => array('file' => 'user/index.php', 'adminOnly' => false),
    'rooms' => array('file' => 'rooms/index.php', 'adminOnly' => true),
    'rooms/view_room' => array('file' => 'rooms/view_room.php', 'adminOnly' => true),
    'user/list' => array('file' => 'user/list.php', 'adminOnly' => true),
    'user/manage_user' => array('file' => 'user/manage_user.php', 'adminOnly' => true),
    'system_info' => array('file' => 'system_info/index.php', 'adminOnly' => true),
);

$requestedPage = isset($_GET['page']) ? trim((string) $_GET['page'], " \t\n\r\0\x0B/") : 'home';
$page = array_key_exists($requestedPage, $pageMap) ? $requestedPage : '404';
$forbiddenAdminPage = ($page !== '404' && $pageMap[$page]['adminOnly'] && is_staff_logged_in() && !is_super_admin());
if ($page === '404') {
    http_response_code(404);
} elseif ($forbiddenAdminPage) {
    http_response_code(403);
}
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once 'inc/header.php'; ?>
<body class="sidebar-mini layout-fixed control-sidebar-slide-open layout-navbar-fixed sidebar-mini-md sidebar-mini-xs" style="height: auto;">
  <div class="wrapper">
    <?php require_once 'inc/topBarNav.php'; ?>
    <?php require_once 'inc/navigation.php'; ?>
    <?php if ($_settings->chk_flashdata('success')): ?>
      <script>
        alert_toast(<?= esc_js($_settings->flashdata('success')) ?>, 'success');
      </script>
    <?php endif; ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper pt-3" style="min-height: 567px;">
      <section class="content">
        <div class="container-fluid">
          <?php
          if ($page === '404') {
              include __DIR__ . '/404.html';
          } elseif ($forbiddenAdminPage) {
              echo '<div class="alert alert-danger m-3"><i class="fa fa-lock mr-2"></i>Access denied. Administrator role required.</div>';
          } else {
              include __DIR__ . '/' . $pageMap[$page]['file'];
          }
          ?>
        </div>
      </section>

      <div class="modal fade" id="confirm_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Confirmation</h5>
            </div>
            <div class="modal-body">
              <div id="delete_content"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary btn-flat" id="confirm" onclick="">Continue</button>
              <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade rounded-0" id="uni_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
          <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
              <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body rounded-0"></div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary btn-flat" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
              <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal">Cancel</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade rounded-0" id="uni_modal_right" role="dialog">
        <div class="modal-dialog modal-full-height modal-md rounded-0" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span class="fa fa-arrow-right"></span>
              </button>
            </div>
            <div class="modal-body"></div>
          </div>
        </div>
      </div>

      <div class="modal fade rounded-0" id="viewer_modal" role="dialog">
        <div class="modal-dialog modal-md rounded-0" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
            <img src="" alt="">
          </div>
        </div>
      </div>
    </div>
    <?php require_once 'inc/footer.php'; ?>
</body>
</html>
