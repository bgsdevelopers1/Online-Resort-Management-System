<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand bg-gradient-black">
  <!-- Brand Logo -->
  <a href="<?= esc(base_url) ?>admin/" class="brand-link bg-transparent text-sm border-info shadow-sm bg-primary">
    <img src="<?= esc(validate_image($_settings->info('logo'))) ?>" alt="Resort Logo" class="brand-image img-circle elevation-3 bg-black" style="width: 1.8rem; height: 1.8rem; max-height: unset; object-fit: scale-down; object-position: center center">
    <span class="brand-text font-weight-light"><?= esc($_settings->info('short_name')) ?></span>
  </a>
  <!-- Sidebar -->
  <div class="sidebar os-host os-theme-light os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-transition os-host-scrollbar-horizontal-hidden">
    <div class="os-padding">
      <div class="os-viewport os-viewport-native-scrollbars-invisible" style="overflow-y: scroll;">
        <div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
          <div class="clearfix"></div>
          <nav class="mt-4">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="./" class="nav-link nav-home">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= esc(base_url) ?>admin/?page=reservations" class="nav-link nav-reservations">
                  <i class="nav-icon fas fa-table"></i>
                  <p>Reservation List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= esc(base_url) ?>admin/?page=inquiries" class="nav-link nav-inquiries">
                  <i class="nav-icon fas fa-question-circle"></i>
                  <p>Inquiries</p>
                </a>
              </li>
              <li class="nav-header">Pages</li>
              <li class="nav-item">
                <a href="<?= esc(base_url) ?>admin/?page=activities" class="nav-link nav-activities">
                  <i class="nav-icon fas fa-swimmer"></i>
                  <p>Activity List</p>
                </a>
              </li>
              <li class="nav-header">Reports</li>
              <li class="nav-item">
                <a href="<?= esc(base_url) ?>admin/?page=reports" class="nav-link nav-reports">
                  <i class="nav-icon fas fa-file"></i>
                  <p>Reservation Report</p>
                </a>
              </li>
              <?php if (is_super_admin()): ?>
                <li class="nav-header">Maintenance</li>
                <li class="nav-item">
                  <a href="<?= esc(base_url) ?>admin/?page=rooms" class="nav-link nav-rooms">
                    <i class="nav-icon fas fa-bed"></i>
                    <p>Rooms List</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= esc(base_url) ?>admin/?page=user/list" class="nav-link nav-user_list">
                    <i class="nav-icon fas fa-users-cog"></i>
                    <p>User List</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= esc(base_url) ?>admin/?page=system_info" class="nav-link nav-system_info">
                    <i class="nav-icon fas fa-cogs"></i>
                    <p>Settings</p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</aside>
<script>
  $(document).ready(function () {
    var page = <?= esc_js(isset($_GET['page']) ? (string) $_GET['page'] : 'home') ?>;
    page = page.replace(/\//gi, '_');
    if ($('.nav-link.nav-' + page).length > 0) {
      $('.nav-link.nav-' + page).addClass('active');
    }
  });
</script>
