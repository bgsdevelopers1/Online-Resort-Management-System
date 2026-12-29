<style>
  .img-thumb-path {
    width: 100px;
    height: 80px;
    object-fit: scale-down;
    object-position: center center;
  }
</style>
<div class="card card-outline card-primary rounded-0 shadow">
  <div class="card-header">
    <h3 class="card-title">List of Rooms</h3>
    <div class="card-tools">
      <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Add New Room</a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <table class="table table-bordered table-hover table-striped">
        <colgroup>
          <col width="5%">
          <col width="18%">
          <col width="22%">
          <col width="15%">
          <col width="15%">
          <col width="12%">
          <col width="13%">
        </colgroup>
        <thead>
          <tr class="bg-gradient-primary text-light">
            <th>#</th>
            <th>Date Created</th>
            <th>Name</th>
            <th>Type</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $qry = $conn->query('SELECT * FROM room_list WHERE delete_flag = 0 ORDER BY name ASC');
          if ($qry):
              while ($row = $qry->fetch_assoc()):
          ?>
            <tr>
              <td class="text-center"><?= $i++ ?></td>
              <td><?= esc(date('Y-m-d H:i', strtotime($row['date_created']))) ?></td>
              <td><p class="m-0 truncate-1"><?= esc($row['name']) ?></p></td>
              <td><p class="m-0 truncate-1"><?= esc($row['type']) ?></p></td>
              <td class="text-right"><?= number_format((float) $row['price'], 2) ?>/day</td>
              <td class="text-center">
                <?php if ((int) $row['status'] === 1): ?>
                  <span class="rounded-pill badge badge-success px-3">Active</span>
                <?php else: ?>
                  <span class="rounded-pill badge badge-danger px-3">Inactive</span>
                <?php endif; ?>
              </td>
              <td align="center">
                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                  Action
                  <span class="sr-only">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu" role="menu">
                  <a class="dropdown-item" href="./?page=rooms/view_room&id=<?= (int) $row['id'] ?>"><span class="fa fa-eye text-dark"></span> View</a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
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
    $('#create_new').click(function () {
      uni_modal('Add New Room', 'rooms/manage_room.php', 'large');
    });
    $('.edit_data').click(function () {
      uni_modal('Update Room Details', 'rooms/manage_room.php?id=' + encodeURIComponent($(this).attr('data-id')), 'large');
    });
    $('.delete_data').click(function () {
      _conf('Are you sure you want to delete this room?', 'delete_room', [$(this).attr('data-id')]);
    });
    $('.table td, .table th').addClass('py-1 px-2 align-middle');
    $('.table').dataTable({
      columnDefs: [{ orderable: false, targets: 6 }]
    });
  });

  function delete_room($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_room',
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
