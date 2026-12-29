<?php
require_once '../../config.php';
require_staff_auth(false);

$activity = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $activity = $conn->queryOne('SELECT * FROM activity_list WHERE id = ? LIMIT 1', array((int) $_GET['id']));
}
?>
<style>
  img#cimg {
    height: 17vh;
    width: 25vw;
    object-fit: scale-down;
  }
</style>
<div class="container-fluid">
  <form action="" id="activity-form">
    <input type="hidden" name="id" value="<?= $activity ? (int) $activity['id'] : '' ?>">
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="name" class="control-label">Name</label>
          <input type="text" name="name" id="name" class="form-control form-control-border" placeholder="Enter activity name" value="<?= $activity ? esc($activity['name']) : '' ?>" required>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label for="status" class="control-label">Status</label>
          <select name="status" id="status" class="form-control form-control-border" required>
            <option value="1" <?= !$activity || (int) $activity['status'] === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= $activity && (int) $activity['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label for="description" class="control-label">Description</label>
      <textarea rows="3" name="description" id="description" class="form-control form-control-border summernote" required><?= $activity ? esc(html_entity_decode((string) $activity['description'], ENT_QUOTES, 'UTF-8')) : '' ?></textarea>
    </div>
    <div class="form-group col-md-6">
      <label for="activityFile" class="control-label">Image</label>
      <div class="custom-file">
        <input type="file" class="custom-file-input" id="activityFile" name="img" accept="image/png,image/jpeg,image/webp" onchange="displayImg(this,$(this))">
        <label class="custom-file-label" for="activityFile">Choose file</label>
      </div>
    </div>
    <div class="form-group col-md-6 d-flex justify-content-center">
      <img src="<?= esc(validate_image($activity ? $activity['image_path'] : '')) ?>" alt="Activity preview" id="cimg" class="img-fluid img-thumbnail">
    </div>
  </form>
</div>
<script>
  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('.custom-file-label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      $('#cimg').attr('src', <?= esc_js(validate_image($activity ? $activity['image_path'] : '')) ?>);
      _this.siblings('.custom-file-label').text('Choose file');
    }
  }
  $(function () {
    $('#uni_modal').off('shown.bs.modal.activity').on('shown.bs.modal.activity', function () {
      $('#description').summernote({
        placeholder: 'Write the activity description here.',
        height: '40vh',
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'italic', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ol', 'ul', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link']],
          ['view', ['undo', 'redo', 'fullscreen', 'codeview']]
        ]
      });
    });

    $('#uni_modal #activity-form').submit(function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.pop-msg').remove();
      var el = $('<div>').addClass('pop-msg alert').hide();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_activity',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function () {
          el.addClass('alert-danger').text('An error occurred while saving.');
          _this.prepend(el);
          el.show('slow');
          end_loader();
        },
        success: function (resp) {
          if (resp && resp.status === 'success') {
            location.href = './?page=activities/view_activity&id=' + resp.id;
          } else {
            el.addClass('alert-danger').text((resp && resp.msg) ? resp.msg : 'An error occurred.');
            _this.prepend(el);
            el.show('slow');
            $('html,body,.modal').animate({ scrollTop: 0 }, 'fast');
            end_loader();
          }
        }
      });
    });
  });
</script>
