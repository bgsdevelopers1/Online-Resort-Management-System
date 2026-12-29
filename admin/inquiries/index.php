<div class="card card-outline card-info rounded-0">
  <div class="card-header">
    <h3 class="card-title">List of Inquiries</h3>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <table class="table table-hover table-striped">
        <colgroup>
          <col width="5%">
          <col width="20%">
          <col width="20%">
          <col width="30%">
          <col width="15%">
          <col width="10%">
        </colgroup>
        <thead>
          <tr>
            <th>#</th>
            <th>Inquirer</th>
            <th>Email</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $qry = $conn->query('SELECT * FROM message_list ORDER BY status ASC, date_created DESC');
          if ($qry):
              while ($row = $qry->fetch_assoc()):
          ?>
            <tr>
              <td class="text-center"><?= $i++ ?></td>
              <td><?= esc(ucwords($row['fullname'])) ?></td>
              <td><?= esc($row['email']) ?></td>
              <td class="truncate-1"><?= esc($row['message']) ?></td>
              <td class="text-center">
                <?php if ((int) $row['status'] === 1): ?>
                  <span class="badge badge-pill badge-success">Read</span>
                <?php else: ?>
                  <span class="badge badge-pill badge-primary">Unread</span>
                <?php endif; ?>
              </td>
              <td align="center">
                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                  Action
                  <span class="sr-only">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu" role="menu">
                  <a class="dropdown-item view_details" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-eye text-dark"></span> View</a>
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
    var reloadAfterClose = false;
    $('.delete_data').click(function () {
      _conf('Are you sure you want to delete this inquiry?', 'delete_message', [$(this).attr('data-id')]);
    });
    $('.view_details').click(function () {
      reloadAfterClose = true;
      uni_modal('Inquiry Details', 'inquiries/view_details.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
    $('#uni_modal').on('hidden.bs.modal', function () {
      if (reloadAfterClose) {
        location.reload();
      }
    });
    $('.table td, .table th').addClass('py-1 px-2 align-middle');
    $('.table').dataTable({
      columnDefs: [{ orderable: false, targets: [5] }]
    });
  });

  function delete_message($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_message',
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
