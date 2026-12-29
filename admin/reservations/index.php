<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">List of Reservations</h3>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <table class="table table-hover table-striped table-bordered">
        <colgroup>
          <col width="5%">
          <col width="12%">
          <col width="23%">
          <col width="15%">
          <col width="15%">
          <col width="15%">
          <col width="15%">
        </colgroup>
        <thead>
          <tr>
            <th>#</th>
            <th>Code</th>
            <th>Reservor</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $qry = $conn->query('SELECT * FROM reservation_list ORDER BY status ASC, date_created DESC');
          if ($qry):
              while ($row = $qry->fetch_assoc()):
          ?>
            <tr>
              <td class="text-center"><?= $i++ ?></td>
              <td><?= esc($row['code']) ?></td>
              <td><p class="truncate-1 m-0"><?= esc(ucwords($row['fullname'])) ?></p></td>
              <td><?= esc(date('Y-m-d', strtotime($row['check_in']))) ?></td>
              <td><?= esc(date('Y-m-d', strtotime($row['check_out']))) ?></td>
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
              <td align="center">
                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                  Action
                  <span class="sr-only">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu" role="menu">
                  <a class="dropdown-item view_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-window-restore text-gray"></span> View</a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
                </div>
              </td>
            </tr>
          <?php
              endwhile;
          endif;
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.view_data').click(function () {
      uni_modal('Reservation Details', 'reservations/view_details.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
    $('.delete_data').click(function () {
      _conf('Are you sure you want to delete this reservation?', 'delete_reservation', [$(this).attr('data-id')]);
    });
    $('.table td, .table th').addClass('py-1 px-2 align-middle');
    $('.table').dataTable({
      columnDefs: [{ orderable: false, targets: [6] }]
    });
  });

  function delete_reservation($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_reservation',
      method: 'POST',
      data: { id: $id },
      dataType: 'json',
      error: function () {
        alert_toast('An error occurred.', 'error');
        end_loader();
      },
      success: function (resp) {
        if (resp && resp.status === 'success') {
          location.reload();
        } else {
          alert_toast((resp && resp.msg) ? resp.msg : 'An error occurred.', 'error');
          end_loader();
        }
      }
    });
  }
</script>
