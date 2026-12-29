<?php
require_once '../../config.php';
require_staff_auth(false);

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;
$status = isset($_GET['status']) && is_numeric($_GET['status']) ? (int) $_GET['status'] : 0;
?>
<div class="container-fluid">
  <form action="" id="update-form">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="form-group">
      <label class="text-muted small">Status</label>
      <select name="status" id="status" class="form-control form-control-sm form-control-border" required>
        <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Pending</option>
        <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Confirmed</option>
        <option value="2" <?= $status === 2 ? 'selected' : '' ?>>Cancelled</option>
      </select>
    </div>
  </form>
</div>
<script>
  $(function () {
    $('#update-form').submit(function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.pop-msg').remove();
      var el = $('<div>').addClass('pop-msg alert').hide();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=update_reservation_status',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function () {
          el.addClass('alert-danger').text('An error occurred while updating status.');
          _this.prepend(el);
          el.show('slow');
          end_loader();
        },
        success: function (resp) {
          if (resp && resp.status === 'success') {
            location.reload();
          } else {
            el.addClass('alert-danger').text((resp && resp.msg) ? resp.msg : 'An error occurred.');
            _this.prepend(el);
            el.show('slow');
            $('html, body, .modal').animate({ scrollTop: 0 }, 'fast');
            end_loader();
          }
        }
      });
    });
  });
</script>
