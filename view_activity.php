<?php
require_once __DIR__ . '/config.php';

$activity = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $activity = $conn->queryOne(
        'SELECT * FROM activity_list WHERE id = ? AND delete_flag = 0 LIMIT 1',
        array((int) $_GET['id'])
    );
}
?>
<style>
  #banner-img {
    width: 100%;
    object-fit: scale-down;
    object-position: center center;
  }
  #uni_modal .modal-footer {
    display: none;
  }
</style>
<div class="container-fluid">
  <?php if (!$activity): ?>
    <div class="alert alert-warning">Activity not found.</div>
  <?php else: ?>
    <div class="row justify-content-center mb-3">
      <div class="col-md-8 col-sm-12 text-center">
        <img src="<?= esc(validate_image($activity['image_path'])) ?>" alt="activity Image" class="img-thumbnail bg-gradient-dark" id="banner-img">
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <dl>
          <dt class="text-muted">Activity Name</dt>
          <dd class="pl-4 fs-4 fw-bold"><?= esc($activity['name']) ?></dd>
        </dl>
      </div>
      <div class="col-md-6">
        <dl>
          <dt class="text-muted">Status</dt>
          <dd class="pl-4 fs-4 fw-bold">
            <?php if ((int) $activity['status'] === 1): ?>
              <span class="px-4 badge badge-success rounded-pill">Active</span>
            <?php else: ?>
              <span class="px-4 badge badge-danger rounded-pill">Inactive</span>
            <?php endif; ?>
          </dd>
        </dl>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <small class="text-muted">Description</small>
        <div><?= sanitize_rich_html(html_entity_decode((string) $activity['description'], ENT_QUOTES, 'UTF-8')) ?></div>
      </div>
    </div>
  <?php endif; ?>
  <div class="text-right mt-3">
    <button class="btn btn-dark btn-sm btn-flat" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
  </div>
</div>
