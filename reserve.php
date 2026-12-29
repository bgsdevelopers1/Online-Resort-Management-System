<?php
$rid = isset($_GET['rid']) && is_numeric($_GET['rid']) ? (int) $_GET['rid'] : 0;
?>
<style>
  #uni_modal .modal-footer {
    display: none;
  }
</style>
<div class="container-fluid">
  <form action="" id="reserve-form">
    <input type="hidden" name="id" value="">
    <input type="hidden" name="room_id" value="<?= $rid ?>">
    <fieldset>
      <legend class="text-muted">Reservation Date</legend>
      <div class="row">
        <div class="col-md-6">
          <input type="date" name="check_in" id="check_in" min="<?= esc(date('Y-m-d')) ?>" class="form-control form-control-sm form-control-border" required>
          <small class="mx-2">Check-in Date</small>
        </div>
        <div class="col-md-6">
          <input type="date" name="check_out" id="check_out" class="form-control form-control-sm form-control-border" min="<?= esc(date('Y-m-d', strtotime('+1 day'))) ?>" required>
          <small class="mx-2">Check-out Date</small>
        </div>
      </div>
    </fieldset>
    <fieldset class="mt-3">
      <legend class="text-muted">Reservor Details</legend>
      <div class="row">
        <div class="col-md-8">
          <input type="text" name="fullname" class="form-control form-control-sm form-control-border" placeholder="John D Smith" required>
          <small class="mx-2">Full Name</small>
        </div>
      </div>
      <div class="row mt-2">
        <div class="col-md-6">
          <input type="text" name="contact" class="form-control form-control-sm form-control-border" placeholder="+91 9xxxxxxxxx" required>
          <small class="mx-2">Contact #</small>
        </div>
        <div class="col-md-6">
          <input type="email" name="email" class="form-control form-control-sm form-control-border" placeholder="jsmith@sample.com" required>
          <small class="mx-2">Email</small>
        </div>
      </div>
      <div class="row mt-2">
        <div class="col-md-12">
          <small class="mx-2">Address</small>
          <textarea rows="3" name="address" class="form-control form-control-sm" placeholder="House/Street, City, State, PIN" required></textarea>
        </div>
      </div>
    </fieldset>
    <hr>
    <div class="my-2 text-right">
      <button type="submit" class="btn btn-primary btn-flat btn-sm">Submit Reservation</button>
      <button class="btn btn-dark btn-flat btn-sm" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
  </form>
</div>

<script>
  $(function () {
    $('#check_in').on('change', function () {
      var ci = $(this).val();
      if (ci) {
        var d = new Date(ci + 'T00:00:00');
        d.setDate(d.getDate() + 1);
        var minOut = d.toISOString().split('T')[0];
        $('#check_out').attr('min', minOut);
        if ($('#check_out').val() && $('#check_out').val() <= ci) {
          $('#check_out').val(minOut);
        }
      }
    });

    $('#reserve-form').submit(function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.pop-msg').remove();
      var el = $('<div>').addClass('pop-msg alert').hide();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_reservation',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function () {
          el.addClass('alert-danger').text('An error occurred while submitting your reservation.');
          _this.prepend(el);
          el.show('slow');
          end_loader();
        },
        success: function (resp) {
          if (resp.status === 'success') {
            location.reload();
          } else {
            el.addClass('alert-danger').text(resp.msg || 'An error occurred due to an unknown reason.');
            _this.prepend(el);
            el.show('slow');
            end_loader();
          }
        }
      });
    });
  });
</script>
