<?php
$meta = null;
if (isset($_GET['id']) && is_numeric($_GET['id']) && (int) $_GET['id'] > 0) {
    $meta = $conn->queryOne(
        'SELECT id, firstname, lastname, username, type, avatar FROM users WHERE id = ? LIMIT 1',
        array((int) $_GET['id'])
    );
}
?>
<div class="card card-outline card-primary">
  <div class="card-body">
    <div class="container-fluid">
      <div id="msg"></div>
      <form action="" id="manage-user">
        <input type="hidden" name="id" value="<?= $meta ? (int) $meta['id'] : '' ?>">
        <div class="form-group col-md-6">
          <label for="firstname">First Name</label>
          <input type="text" name="firstname" id="firstname" class="form-control" value="<?= $meta ? esc($meta['firstname']) : '' ?>" required>
        </div>
        <div class="form-group col-md-6">
          <label for="lastname">Last Name</label>
          <input type="text" name="lastname" id="lastname" class="form-control" value="<?= $meta ? esc($meta['lastname']) : '' ?>" required>
        </div>
        <div class="form-group col-md-6">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" class="form-control" value="<?= $meta ? esc($meta['username']) : '' ?>" required autocomplete="off">
        </div>
        <div class="form-group col-md-6">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" class="form-control" value="" autocomplete="new-password" <?= $meta ? '' : 'required' ?>>
          <?php if ($meta): ?>
            <small class="text-info"><i>Leave this blank if you don't want to change the password.</i></small>
          <?php endif; ?>
        </div>
        <div class="form-group col-md-6">
          <label for="type">User Type</label>
          <select name="type" id="type" class="custom-select" required>
            <option value="1" <?= $meta && (int) $meta['type'] === 1 ? 'selected' : '' ?>>Administrator</option>
            <option value="2" <?= !$meta || (int) $meta['type'] === 2 ? 'selected' : '' ?>>Staff</option>
          </select>
        </div>
        <div class="form-group col-md-6">
          <label for="avatarFile" class="control-label">Avatar</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="avatarFile" name="img" accept="image/png,image/jpeg,image/webp" onchange="displayImg(this,$(this))">
            <label class="custom-file-label" for="avatarFile">Choose file</label>
          </div>
        </div>
        <div class="form-group col-md-6 d-flex justify-content-center">
          <img src="<?= esc(validate_image($meta ? $meta['avatar'] : '')) ?>" alt="Avatar preview" id="cimg" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
  </div>
  <div class="card-footer">
    <button class="btn btn-sm btn-primary mr-2" form="manage-user" type="submit">Save</button>
    <a class="btn btn-sm btn-secondary" href="./?page=user/list">Cancel</a>
  </div>
</div>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    border-radius: 100%;
  }
</style>
<script>
  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('.custom-file-label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  $('#manage-user').submit(function (e) {
    e.preventDefault();
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Users.php?f=save',
      data: new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      method: 'POST',
      error: function () {
        $('#msg').html('<div class="alert alert-danger">An error occurred while saving user details.</div>');
        end_loader();
      },
      success: function (resp) {
        resp = String(resp).trim();
        if (resp === '1') {
          location.href = './?page=user/list';
        } else if (resp === '3') {
          $('#msg').html('<div class="alert alert-danger">Username already exists.</div>');
          $('html, body').animate({ scrollTop: 0 }, 'fast');
          end_loader();
        } else {
          $('#msg').html('<div class="alert alert-danger">Unable to save user details.</div>');
          $('html, body').animate({ scrollTop: 0 }, 'fast');
          end_loader();
        }
      }
    });
  });
</script>
