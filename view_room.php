<?php
$room = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $room = $conn->queryOne(
        'SELECT * FROM room_list WHERE id = ? AND delete_flag = 0 LIMIT 1',
        array((int) $_GET['id'])
    );
}
if (!$room) {
    echo '<div class="alert alert-warning my-5">Room not found. <a href="./?page=rooms" class="alert-link">Back to Rooms</a></div>';
    return;
}
?>
<style>
  #banner-img {
    object-fit: scale-down;
    object-position: center center;
  }
</style>
<div class="card card-outline card-primary rounded-0 shadow my-5">
  <div class="card-header">
    <h4 class="card-title"><b>Room Details</b></h4>
    <div class="card-tools">
      <?php if ((int) $room['status'] === 1): ?>
        <button class="btn btn-primary btn-sm btn-flat" type="button" id="reserve_room"><i class="fa fa-edit"></i> Reserve</button>
      <?php endif; ?>
      <a class="btn btn-light border btn-sm btn-flat" href="./?page=rooms"><i class="fa fa-angle-left"></i> Back to List</a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <div class="row justify-content-center mb-3">
        <div class="col-md-8 col-sm-12 text-center">
          <img src="<?= esc(validate_image($room['image_path'])) ?>" alt="Room Image" class="img-thumbnail bg-gradient-dark" id="banner-img">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Room Name</dt>
            <dd class="pl-4 fs-4 fw-bold"><?= esc($room['name']) ?></dd>
            <dt class="text-muted">Room Type</dt>
            <dd class="pl-4 fs-4 fw-bold"><?= esc($room['type']) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Price</dt>
            <dd class="pl-4 fs-4 fw-bold"><?= number_format((float) $room['price'], 2) ?> / day</dd>
            <dt class="text-muted">Status</dt>
            <dd class="pl-4 fs-4 fw-bold">
              <?php if ((int) $room['status'] === 1): ?>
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
          <div><?= sanitize_rich_html(html_entity_decode((string) $room['description'], ENT_QUOTES, 'UTF-8')) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  $(function () {
    $('#reserve_room').click(function () {
      uni_modal('Reservation for ' + <?= esc_js($room['name']) ?>, 'reserve.php?rid=<?= (int) $room['id'] ?>', 'mid-large');
    });
  });
</script>
