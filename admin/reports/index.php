<?php
$from = isset($_GET['from']) && is_valid_date((string) $_GET['from']) ? (string) $_GET['from'] : date('Y-m-d', strtotime('-7 days'));
$to = isset($_GET['to']) && is_valid_date((string) $_GET['to']) ? (string) $_GET['to'] : date('Y-m-d', strtotime('+30 days'));

$qry = $conn->query(
    'SELECT r.*, rr.name AS room_name, rr.type AS room_type
     FROM reservation_list r
     INNER JOIN room_list rr ON r.room_id = rr.id
     WHERE (r.check_in BETWEEN ? AND ?) OR (r.check_out BETWEEN ? AND ?)
     ORDER BY r.status ASC, r.date_created DESC',
    array($from, $to, $from, $to)
);
?>
<style>
  #show-print {
    display: none !important;
  }
</style>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">Reservations Report</h3>
  </div>
  <div class="card-body">
    <fieldset>
      <legend class="text-muted">Filter</legend>
      <form action="" id="filter-report">
        <div class="row align-items-end">
          <div class="form-group col-md-3">
            <small class="text-muted mx-2">Date From</small>
            <input type="date" name="from" value="<?= esc($from) ?>" class="form-control form-control-sm rounded-0" required>
          </div>
          <div class="form-group col-md-3">
            <small class="text-muted mx-2">Date To</small>
            <input type="date" name="to" value="<?= esc($to) ?>" class="form-control form-control-sm rounded-0" required>
          </div>
          <div class="form-group col-md-4">
            <button type="submit" class="btn btn-primary btn-flat btn-sm"><i class="fa fa-filter"></i> Filter</button>
            <button class="btn btn-success btn-flat btn-sm" type="button" id="print"><i class="fa fa-print"></i> Print</button>
          </div>
        </div>
      </form>
    </fieldset>
    <div class="container-fluid" id="outprint">
      <style>
        #logo {
          width: 5em;
          height: 5em;
          top: 0;
          left: 2.5em;
          object-fit: cover;
          object-position: center center;
        }
      </style>
      <div id="show-print">
        <div class="w-100 position-relative mb-3">
          <img src="<?= esc(validate_image($_settings->info('logo'))) ?>" id="logo" alt="Logo" class="img-circle position-absolute border">
          <h3 class="m-0 text-center"><?= esc($_settings->info('name')) ?></h3>
          <h4 class="text-center"><b>Reservation List</b></h4>
          <center>
            <small>
              <?php
              if ($from === $to) {
                  echo esc(date('F d, Y', strtotime($from)));
              } else {
                  echo esc(date('M d, Y', strtotime($from)) . ' - ' . date('M d, Y', strtotime($to)));
              }
              ?>
            </small>
          </center>
        </div>
      </div>
      <table class="table table-hover table-striped table-bordered">
        <colgroup>
          <col width="5%">
          <col width="12%">
          <col width="20%">
          <col width="24%">
          <col width="24%">
          <col width="15%">
        </colgroup>
        <thead>
          <tr>
            <th>#</th>
            <th>Code</th>
            <th>Reservor</th>
            <th>Reservation Details</th>
            <th>Room Info</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($qry && $qry->num_rows > 0):
              $i = 1;
              while ($row = $qry->fetch_assoc()):
          ?>
            <tr>
              <td class="text-center"><?= $i++ ?></td>
              <td class="px-2"><?= esc($row['code']) ?></td>
              <td class="px-2"><p class="truncate-1 m-0"><?= esc(ucwords($row['fullname'])) ?></p></td>
              <td class="px-0">
                <div class="border-bottom px-2"><span class="text-muted"><i class="fa fa-calendar"></i> In: </span><?= esc($row['check_in']) ?></div>
                <div class="px-2"><span class="text-muted"><i class="fa fa-calendar"></i> Out: </span><?= esc($row['check_out']) ?></div>
              </td>
              <td class="px-0">
                <div class="border-bottom px-2"><span class="text-muted">Room: </span><?= esc($row['room_name']) ?></div>
                <div class="px-2"><span class="text-muted">Type: </span><?= esc($row['room_type']) ?></div>
              </td>
              <td class="text-center">
                <?php
                switch ((int) $row['status']) {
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
              </td>
            </tr>
          <?php
              endwhile;
          else:
          ?>
            <tr>
              <th class="text-center" colspan="6">No Data</th>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('#filter-report').submit(function (e) {
      e.preventDefault();
      location.href = './?page=reports&' + $(this).serialize();
    });
    $('#print').click(function () {
      var _h = $('head').clone();
      var _p = $('#outprint').clone();
      _p.find('#show-print').attr('style', 'display:block !important;');
      var _el = $('<div>');
      _h.find('title').text('Reservation Report - Print View');
      _el.append(_h).append(_p);
      start_loader();
      var nw = window.open('', '_blank', 'width=1100,height=900,top=100,left=100');
      nw.document.write(_el.html());
      nw.document.close();
      setTimeout(function () {
        nw.print();
        setTimeout(function () {
          nw.close();
          end_loader();
        }, 300);
      }, 600);
    });
  });
</script>
