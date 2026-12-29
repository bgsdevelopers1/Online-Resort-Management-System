<?php
require_once '../../config.php';
require_staff_auth(false);

$res = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $res = $conn->queryOne(
        'SELECT r.*, rr.name AS room_name, rr.type AS room_type, rr.price AS room_price
         FROM reservation_list r
         INNER JOIN room_list rr ON r.room_id = rr.id
         WHERE r.id = ? LIMIT 1',
        array((int) $_GET['id'])
    );
}
?>
<style>
  #uni_modal .modal-footer {
    display: none;
  }
</style>
<div class="container-fluid">
  <?php if (!$res): ?>
    <div class="alert alert-warning">Reservation not found.</div>
    <div class="text-right">
      <button class="btn btn-sm btn-flat btn-dark" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
  <?php else:
      $nights = 0;
      $ci = strtotime($res['check_in']);
      $co = strtotime($res['check_out']);
      if ($ci && $co && $co > $ci) {
          $nights = (int) round(($co - $ci) / 86400);
      }
      $estTotal = $nights * (float) $res['room_price'];
  ?>
    <fieldset class="border-bottom">
      <legend class="text-muted">Reservation Details</legend>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Reservation Code</dt>
            <dd class="pl-4"><?= esc($res['code']) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Status</dt>
            <dd class="pl-4">
              <?php
              switch ((int) $res['status']) {
                  case 0:
                      echo '<span class="rounded-pill badge badge-secondary px-3">Pending</span>';
                      break;
                  case 1:
                      echo '<span class="rounded-pill badge badge-primary px-3">Confirmed</span>';
                      break;
                  case 2:
                      echo '<span class="rounded-pill badge badge-danger px-3">Cancelled</span>';
                      break;
              }
              ?>
            </dd>
          </dl>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <dl>
            <dt class="text-muted">Check-in Date</dt>
            <dd class="pl-4"><?= esc(date('F d, Y', strtotime($res['check_in']))) ?></dd>
          </dl>
        </div>
        <div class="col-md-4">
          <dl>
            <dt class="text-muted">Check-out Date</dt>
            <dd class="pl-4"><?= esc(date('F d, Y', strtotime($res['check_out']))) ?></dd>
          </dl>
        </div>
        <div class="col-md-4">
          <dl>
            <dt class="text-muted">Est. Total (<?= $nights ?> night<?= $nights === 1 ? '' : 's' ?>)</dt>
            <dd class="pl-4 text-success"><b><?= number_format($estTotal, 2) ?></b></dd>
          </dl>
        </div>
      </div>
    </fieldset>

    <fieldset class="border-bottom">
      <legend class="text-muted">Room Details</legend>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Room Name</dt>
            <dd class="pl-4"><?= esc($res['room_name']) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Room Type</dt>
            <dd class="pl-4"><?= esc($res['room_type']) ?></dd>
          </dl>
        </div>
      </div>
    </fieldset>

    <fieldset class="border-bottom">
      <legend class="text-muted">Reservor Details</legend>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Full Name</dt>
            <dd class="pl-4"><?= esc(ucwords($res['fullname'])) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Email</dt>
            <dd class="pl-4"><?= esc($res['email']) ?></dd>
          </dl>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Contact #</dt>
            <dd class="pl-4"><?= esc($res['contact']) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-muted">Address</dt>
            <dd class="pl-4"><?= nl2br(esc($res['address'])) ?></dd>
          </dl>
        </div>
      </div>
    </fieldset>

    <div class="clearfix my-2"></div>
    <div class="text-right">
      <button class="btn btn-sm btn-flat btn-primary" type="button" id="update_status"><i class="fa fa-edit"></i> Update Status</button>
      <button class="btn btn-sm btn-flat btn-dark" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>

    <script>
      $(function () {
        $('#update_status').click(function () {
          uni_modal(
            'Update ' + <?= esc_js($res['code']) ?> + ' Reservation Status',
            'reservations/update_status.php?id=<?= (int) $res['id'] ?>&status=<?= (int) $res['status'] ?>'
          );
        });
      });
    </script>
  <?php endif; ?>
</div>
