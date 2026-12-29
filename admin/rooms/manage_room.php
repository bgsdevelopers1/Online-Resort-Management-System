<?php
require_once '../../config.php';
require_admin_auth(false);

$room = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $room = $conn->queryOne('SELECT * FROM room_list WHERE id = ? LIMIT 1', array((int) $_GET['id']));
}
$selectedType = $room ? (string) $room['type'] : '';
?>
<style>
  img#cimg {
    height: 17vh;
    width: 25vw;
    object-fit: scale-down;
  }
</style>
<div class="container-fluid">
  <form action="" id="room-form">
    <input type="hidden" name="id" value="<?= $room ? (int) $room['id'] : '' ?>">
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="name" class="control-label">Name</label>
          <input type="text" name="name" id="name" class="form-control form-control-border" placeholder="Enter room name" value="<?= $room ? esc($room['name']) : '' ?>" required>
        </div>
        <div class="form-group">
          <label for="type" class="control-label">Type</label>
          <select name="type" id="type" class="form-control form-control-border" required>
            <option value="" <?= $selectedType === '' ? 'selected' : '' ?> disabled>Please Select Here</option>
            <?php foreach (array('Single', 'Double', 'Family', 'Suite', 'Deluxe') as $t): ?>
              <option value="<?= esc($t) ?>" <?= $selectedType === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label for="price" class="control-label">Price (per day)</label>
          <input type="number" step="0.01" min="0" name="price" id="price" class="form-control form-control-border text-right" value="<?= $room ? esc($room['price']) : '0' ?>" required>
        </div>
        <div class="form-group">
          <label for="status" class="control-label">Status</label>
          <select name="status" id="status" class="form-control form-control-border" required>
            <option value="1" <?= !$room || (int) $room['status'] === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= $room && (int) $room['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label for="description" class="control-label">Description</label>
      <textarea rows="3" name="description" id="description" class="form-control form-control-border summernote" required><?= $room ? esc(html_entity_decode((string) $room['description'], ENT_QUOTES, 'UTF-8')) : '' ?></textarea>
    </div>

    <div class="form-group col-md-6">
      <label for="roomFile" class="control-label">Image</label>
      <div class="custom-file">
        <input type="file" class="custom-file-input" id="roomFile" name="img" accept="image/png,image/jpeg,image/webp" onchange="displayImg(this,$(this))">
        <label class="custom-file-label" for="roomFile">Choose file</label>
      </div>
    </div>
    <div class="form-group col-md-6 d-flex justify-content-center">
      <img src="<?= esc(validate_image($room ? $room['image_path'] : '')) ?>" alt="Room preview" id="cimg" class="img-fluid img-thumbnail">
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
      $('#cimg').attr('src', <?= esc_js(validate_image($room ? $room['image_path'] : '')) ?>);
      _this.siblings('.custom-file-label').text('Choose file');
    }
  }
  $(function () {
    $('#uni_modal').off('shown.bs.modal.room').on('shown.bs.modal.room', function () {
      $('#description').summernote({
        placeholder: 'Write the room description here.',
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
    $('#uni_modal #room-form').submit(function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.pop-msg').remove();
      var el = $('<div>').addClass('pop-msg alert').hide();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_room',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function () {
          el.addClass('alert-danger').text('An error occurred while saving room.');
          _this.prepend(el);
          el.show('slow');
          end_loader();
        },
        success: function (resp) {
          if (resp && resp.status === 'success') {
            location.href = './?page=rooms/view_room&id=' + resp.id;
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
